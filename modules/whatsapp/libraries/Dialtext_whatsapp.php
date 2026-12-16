<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dialtext_whatsapp
{
    protected $ci;
    protected $baseUrl = 'https://wapi.dialtext.com/';

    public function __construct()
    {
        $this->ci = &get_instance();
        $configuredUrl = trim((string) get_option('whatsapp_api_url'));
        if ($configuredUrl !== '') {
            $this->baseUrl = rtrim($configuredUrl, '/') . '/';
        }
    }

    /**
     * Check if WhatsApp integration is enabled and configured.
     */
    public function is_configured()
    {
        return get_option('whatsapp_enabled') == '1'
            && trim((string) get_option('whatsapp_auth_key')) !== ''
            && trim((string) get_option('whatsapp_instance_id')) !== '';
    }

    /**
     * Normalize phone number for DialText (digits only with country code).
     */
    public function format_phone($phone)
    {
        $raw = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($raw === '') {
            return '';
        }

        // Strip leading 00 if present
        if (strpos($raw, '00') === 0) {
            $raw = substr($raw, 2);
        }

        $defaultCc = preg_replace('/[^0-9]/', '', (string) get_option('whatsapp_default_country_code'));
        if ($defaultCc === '') {
            $defaultCc = '971';
        }

        // If starts with single 0 (local number like 0501234567), replace 0 with default country code
        if (strpos($raw, '0') === 0) {
            $raw = $defaultCc . ltrim($raw, '0');
        } elseif (strlen($raw) <= 9) {
            $raw = $defaultCc . $raw;
        }

        return $raw;
    }

    /**
     * Send plain text / OTP WhatsApp message.
     */
    public function send_text($phone, $message, $meta = [])
    {
        $useQrCheck = get_option('whatsapp_qr_check') == '1';
        $endpoint = $useQrCheck ? 'IfQRScanSendMessage.php' : 'sendMessage.php';

        $params = [
            'AUTH_KEY'    => trim((string) get_option('whatsapp_auth_key')),
            'instance_id' => trim((string) get_option('whatsapp_instance_id')),
            'message'     => $message,
            'phone'       => $this->format_phone($phone),
        ];

        if (!$useQrCheck) {
            $params['format'] = 'json';
        }

        return $this->dispatch($endpoint, $params, array_merge($meta, [
            'media_type' => 'text',
            'media_url'  => null,
        ]));
    }

    /**
     * Send Image with Caption.
     */
    public function send_image($phone, $message, $imageUrl, $caption = '', $meta = [])
    {
        $params = [
            'AUTH_KEY'    => trim((string) get_option('whatsapp_auth_key')),
            'instance_id' => trim((string) get_option('whatsapp_instance_id')),
            'message'     => $message !== '' ? $message : ($caption !== '' ? $caption : 'Image'),
            'img'         => $imageUrl,
            'phone'       => $this->format_phone($phone),
            'caption'     => $caption !== '' ? $caption : $message,
        ];

        return $this->dispatch('sendMessage.php', $params, array_merge($meta, [
            'media_type' => 'image',
            'media_url'  => $imageUrl,
        ]));
    }

    /**
     * Send PDF Document.
     */
    public function send_pdf($phone, $message, $pdfUrl, $meta = [])
    {
        $params = [
            'AUTH_KEY'    => trim((string) get_option('whatsapp_auth_key')),
            'instance_id' => trim((string) get_option('whatsapp_instance_id')),
            'message'     => $message !== '' ? $message : 'Document',
            'pdf'         => $pdfUrl,
            'phone'       => $this->format_phone($phone),
        ];

        return $this->dispatch('sendMessage.php', $params, array_merge($meta, [
            'media_type' => 'pdf',
            'media_url'  => $pdfUrl,
        ]));
    }

    /**
     * Schedule a WhatsApp Message (date: Y-m-d, time: H:i:s).
     */
    public function schedule_message($phone, $message, $date, $time, $meta = [])
    {
        $params = [
            'AUTH_KEY'    => trim((string) get_option('whatsapp_auth_key')),
            'instance_id' => trim((string) get_option('whatsapp_instance_id')),
            'message'     => $message,
            'phone'       => $this->format_phone($phone),
            'date'        => $date,
            'time'        => $time,
        ];

        return $this->dispatch('ScheduleMessage.php', $params, array_merge($meta, [
            'media_type' => 'scheduled',
            'media_url'  => $date . ' ' . $time,
        ]));
    }

    /**
     * Execute HTTP GET call to DialText WAPI and record in tblwhatsapp_logs.
     */
    protected function dispatch($endpoint, $params, $meta = [])
    {
        $phone = $params['phone'] ?? '';
        $message = $params['message'] ?? '';

        if (trim((string) $params['AUTH_KEY']) === '' || trim((string) $params['instance_id']) === '') {
            return $this->log_and_return($phone, $message, $endpoint, 'failed', 'WhatsApp AUTH_KEY or instance_id is not configured.', $meta);
        }

        if ($phone === '') {
            return $this->log_and_return($phone, $message, $endpoint, 'failed', 'Recipient phone number is empty.', $meta);
        }

        $url = $this->baseUrl . ltrim($endpoint, '/') . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlError !== '') {
            return $this->log_and_return($phone, $message, $endpoint, 'failed', 'cURL Error: ' . $curlError, $meta);
        }

        $status = ($httpCode >= 200 && $httpCode < 300) ? 'sent' : 'failed';
        $decoded = json_decode((string) $response, true);
        if (is_array($decoded)) {
            if (isset($decoded['status']) && in_array(strtolower((string) $decoded['status']), ['error', 'failed', 'false', '0'], true)) {
                $status = 'failed';
            } elseif (isset($decoded['error']) && !empty($decoded['error'])) {
                $status = 'failed';
            }
        } elseif (stripos((string) $response, 'not scanned') !== false || stripos((string) $response, 'invalid') !== false) {
            $status = 'failed';
        }

        return $this->log_and_return($phone, $message, $endpoint, $status, (string) $response, $meta);
    }

    protected function log_and_return($phone, $message, $endpoint, $status, $response, $meta = [])
    {
        if ($this->ci->db->table_exists(db_prefix() . 'whatsapp_logs')) {
            $this->ci->db->insert(db_prefix() . 'whatsapp_logs', [
                'phone'      => $phone,
                'message'    => $message,
                'media_type' => $meta['media_type'] ?? 'text',
                'media_url'  => $meta['media_url'] ?? null,
                'endpoint'   => $endpoint,
                'status'     => $status,
                'response'   => mb_substr((string) $response, 0, 2000),
                'rel_type'   => $meta['rel_type'] ?? null,
                'rel_id'     => isset($meta['rel_id']) ? (int) $meta['rel_id'] : null,
                'staff_id'   => function_exists('get_staff_user_id') && is_staff_logged_in() ? get_staff_user_id() : null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return [
            'success'  => $status === 'sent',
            'status'   => $status,
            'phone'    => $phone,
            'response' => $response,
        ];
    }
}
