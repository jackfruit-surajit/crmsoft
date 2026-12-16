<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Whatsapp extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        if (!is_staff_member()) {
            access_denied('whatsapp');
        }
    }

    public function index()
    {
        $table = db_prefix() . 'whatsapp_logs';
        $data['logs'] = $this->db->table_exists($table)
            ? $this->db->order_by('id', 'DESC')->limit(100)->get($table)->result_array()
            : [];

        $data['total_sent'] = $this->db->table_exists($table)
            ? (int) $this->db->where('status', 'sent')->count_all_results($table)
            : 0;
        $data['total_failed'] = $this->db->table_exists($table)
            ? (int) $this->db->where('status', 'failed')->count_all_results($table)
            : 0;

        $data['title'] = 'WhatsApp Messaging (DialText)';
        $this->load->view('whatsapp/manage', $data);
    }

    public function send()
    {
        if (!$this->input->post()) {
            redirect(admin_url('whatsapp'));
        }

        $phone      = trim((string) $this->input->post('phone'));
        $type       = trim((string) $this->input->post('message_type'));
        $message    = trim((string) $this->input->post('message', false));
        $mediaUrl   = trim((string) $this->input->post('media_url'));
        $caption    = trim((string) $this->input->post('caption', false));
        $schedDate  = trim((string) $this->input->post('schedule_date'));
        $schedTime  = trim((string) $this->input->post('schedule_time'));

        $wa = whatsapp_client();

        if ($type === 'image') {
            $res = $wa->send_image($phone, $message, $mediaUrl, $caption, ['rel_type' => 'manual']);
        } elseif ($type === 'pdf') {
            $res = $wa->send_pdf($phone, $message, $mediaUrl, ['rel_type' => 'manual']);
        } elseif ($type === 'schedule') {
            if ($schedTime !== '' && strlen($schedTime) === 5) {
                $schedTime .= ':00';
            }
            $res = $wa->schedule_message($phone, $message, $schedDate, $schedTime, ['rel_type' => 'manual']);
        } else {
            $res = $wa->send_text($phone, $message, ['rel_type' => 'manual']);
        }

        if ($res['success']) {
            set_alert('success', 'WhatsApp message dispatched to ' . e($res['phone']) . '!');
        } else {
            set_alert('danger', 'WhatsApp send failed: ' . e($res['response']));
        }

        redirect(admin_url('whatsapp'));
    }

    public function test_connection()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $phone   = trim((string) $this->input->post('phone'));
        $message = trim((string) $this->input->post('message', false));
        if ($message === '') {
            $message = 'Test message from ' . get_option('companyname') . ' (DialText WhatsApp API Connected!)';
        }

        $wa  = whatsapp_client();
        $res = $wa->send_text($phone, $message, ['rel_type' => 'test']);

        header('Content-Type: application/json');
        echo json_encode($res);
        exit;
    }

    public function clear_logs()
    {
        if (!is_admin()) {
            access_denied('whatsapp');
        }
        $table = db_prefix() . 'whatsapp_logs';
        if ($this->db->table_exists($table)) {
            $this->db->truncate($table);
        }
        set_alert('success', 'WhatsApp logs cleared.');
        redirect(admin_url('whatsapp'));
    }
}
