<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: DialText WhatsApp Integration
Description: Official DialText (wapi.dialtext.com) WhatsApp Messaging, Media/PDF, Scheduling & Automated CRM Notifications.
Version: 1.0.0
Requires at least: 2.9.3
*/

define('WHATSAPP_MODULE_NAME', 'whatsapp');

register_activation_hook(WHATSAPP_MODULE_NAME, 'whatsapp_module_activation_hook');

function whatsapp_module_activation_hook()
{
    $CI = &get_instance();

    $table = db_prefix() . 'whatsapp_logs';
    if (!$CI->db->table_exists($table)) {
        $CI->db->query("CREATE TABLE `{$table}` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `phone` VARCHAR(40) NOT NULL,
            `message` TEXT NOT NULL,
            `media_type` VARCHAR(20) NOT NULL DEFAULT 'text',
            `media_url` TEXT NULL,
            `endpoint` VARCHAR(100) NOT NULL DEFAULT 'sendMessage.php',
            `status` VARCHAR(20) NOT NULL DEFAULT 'sent',
            `response` TEXT NULL,
            `rel_type` VARCHAR(40) NULL,
            `rel_id` INT(11) NULL,
            `staff_id` INT(11) NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_rel` (`rel_type`, `rel_id`),
            KEY `idx_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    $defaults = [
        'whatsapp_enabled'              => '1',
        'whatsapp_api_url'              => 'https://wapi.dialtext.com/',
        'whatsapp_auth_key'             => 'BEETRXDUBAI',
        'whatsapp_instance_id'          => '465645',
        'whatsapp_default_country_code' => '971',
        'whatsapp_qr_check'             => '0',

        'whatsapp_notify_invoice_sent'    => '1',
        'whatsapp_tpl_invoice_sent'       => "Hello {client_name},\nYour invoice {invoice_number} for {total} has been issued.\nView & Pay here: {link}\nThank you,\n{company_name}",

        'whatsapp_notify_payment'         => '1',
        'whatsapp_tpl_payment'            => "Hello {client_name},\nWe have received your payment of {amount} for invoice {invoice_number}. Thank you for your business!\n- {company_name}",

        'whatsapp_notify_estimate_sent'   => '1',
        'whatsapp_tpl_estimate_sent'      => "Hello {client_name},\nYour estimate {estimate_number} for {total} is ready.\nReview it here: {link}\n- {company_name}",

        'whatsapp_notify_contract_added'  => '1',
        'whatsapp_tpl_contract_added'     => "Hello {client_name},\nA new contract ({contract_subject}) has been created for you.\nView here: {link}\n- {company_name}",

        'whatsapp_notify_ticket_created'  => '1',
        'whatsapp_tpl_ticket_created'     => "Hello {client_name},\nYour support ticket #{ticket_id} ({ticket_subject}) has been created. Our team will respond shortly.\nTrack here: {link}\n- {company_name}",

        'whatsapp_notify_admin_ticket_created' => '1',
        'whatsapp_admin_phone'                 => '',
        'whatsapp_tpl_admin_ticket_created'    => "New Support Ticket #{ticket_id}!\nClient: {client_name}\nSubject: {ticket_subject}\nDepartment: {department}\nPriority: {priority}\nView: {admin_link}",

        'whatsapp_notify_ticket_reply'    => '1',
        'whatsapp_tpl_ticket_reply'       => "Hello {client_name},\nOur support team has replied to your ticket #{ticket_id} ({ticket_subject}).\nView reply: {link}\n- {company_name}",

        'whatsapp_notify_lead_created'    => '1',
        'whatsapp_tpl_lead_created'       => "Hello {lead_name},\nThank you for contacting {company_name}! Our team has received your inquiry and will get in touch with you shortly.",
    ];

    foreach ($defaults as $name => $val) {
        add_option($name, $val);
    }
}

hooks()->add_action('admin_init', 'whatsapp_module_init');
hooks()->add_action('invoice_sent', 'whatsapp_hook_invoice_sent');
hooks()->add_action('after_payment_added', 'whatsapp_hook_payment_added');
hooks()->add_action('estimate_sent', 'whatsapp_hook_estimate_sent');
hooks()->add_action('after_contract_added', 'whatsapp_hook_contract_added');
hooks()->add_action('ticket_created', 'whatsapp_hook_ticket_created');
hooks()->add_action('after_ticket_reply_added', 'whatsapp_hook_ticket_reply');
hooks()->add_action('lead_created', 'whatsapp_hook_lead_created');

function whatsapp_module_init()
{
    $CI = &get_instance();

    if (is_staff_member()) {
        $CI->app_menu->add_sidebar_menu_item('whatsapp', [
            'name'     => 'WhatsApp',
            'href'     => admin_url('whatsapp'),
            'icon'     => 'fa-brands fa-whatsapp',
            'position' => 35,
        ]);
    }

    if (is_admin() || staff_can('view', 'settings')) {
        $CI->app_tabs->add_settings_tab('whatsapp', [
            'name'     => 'WhatsApp (DialText)',
            'view'     => 'whatsapp/settings',
            'position' => 65,
            'icon'     => 'fa-brands fa-whatsapp',
        ]);
    }
}

/**
 * Helper to load Dialtext_whatsapp library safely.
 */
function whatsapp_client()
{
    $CI = &get_instance();
    if (!class_exists('Dialtext_whatsapp', false)) {
        require_once __DIR__ . '/libraries/Dialtext_whatsapp.php';
    }
    return new Dialtext_whatsapp();
}

/**
 * Resolve primary contact phone & name for a client ID.
 */
function whatsapp_get_client_contact_info($clientId, $contactId = null)
{
    $CI = &get_instance();
    $CI->load->model('clients_model');

    $contact = null;
    if (!empty($contactId)) {
        $contact = $CI->clients_model->get_contact($contactId);
    }
    if (!$contact && !empty($clientId)) {
        $primaryId = get_primary_contact_user_id($clientId);
        if ($primaryId) {
            $contact = $CI->clients_model->get_contact($primaryId);
        }
    }

    $client = !empty($clientId) ? $CI->clients_model->get($clientId) : null;
    $phone = '';
    if ($contact && !empty($contact->phonenumber)) {
        $phone = $contact->phonenumber;
    } elseif ($client && !empty($client->phonenumber)) {
        $phone = $client->phonenumber;
    }

    $name = '';
    if ($contact) {
        $name = trim(($contact->firstname ?? '') . ' ' . ($contact->lastname ?? ''));
    }
    if ($name === '' && $client) {
        $name = $client->company ?? 'Customer';
    }

    return [
        'phone' => $phone,
        'name'  => $name !== '' ? $name : 'Customer',
    ];
}

function whatsapp_render_template($template, $vars)
{
    foreach ($vars as $k => $v) {
        $template = str_replace('{' . $k . '}', (string) $v, $template);
    }
    return $template;
}

function whatsapp_hook_invoice_sent($invoiceId)
{
    if (get_option('whatsapp_notify_invoice_sent') != '1') {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('invoices_model');
    $invoice = $CI->invoices_model->get($invoiceId);
    if (!$invoice) {
        return;
    }

    $info = whatsapp_get_client_contact_info($invoice->clientid);
    if ($info['phone'] === '') {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_invoice_sent'), [
        'client_name'    => $info['name'],
        'invoice_number' => format_invoice_number($invoice->id),
        'total'          => app_format_money($invoice->total, $invoice->currency_name),
        'link'           => site_url('invoice/' . $invoice->id . '/' . $invoice->hash),
        'company_name'   => get_option('companyname'),
    ]);

    $client->send_text($info['phone'], $msg, [
        'rel_type' => 'invoice',
        'rel_id'   => $invoice->id,
    ]);
}

function whatsapp_hook_payment_added($paymentId)
{
    if (get_option('whatsapp_notify_payment') != '1') {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('payments_model');
    $CI->load->model('invoices_model');
    $payment = $CI->payments_model->get($paymentId);
    if (!$payment) {
        return;
    }
    $invoice = $CI->invoices_model->get($payment->invoiceid);
    if (!$invoice) {
        return;
    }

    $info = whatsapp_get_client_contact_info($invoice->clientid);
    if ($info['phone'] === '') {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_payment'), [
        'client_name'    => $info['name'],
        'invoice_number' => format_invoice_number($invoice->id),
        'amount'         => app_format_money($payment->amount, $invoice->currency_name),
        'company_name'   => get_option('companyname'),
    ]);

    $client->send_text($info['phone'], $msg, [
        'rel_type' => 'payment',
        'rel_id'   => $paymentId,
    ]);
}

function whatsapp_hook_estimate_sent($estimateId)
{
    if (get_option('whatsapp_notify_estimate_sent') != '1') {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('estimates_model');
    $estimate = $CI->estimates_model->get($estimateId);
    if (!$estimate) {
        return;
    }

    $info = whatsapp_get_client_contact_info($estimate->clientid);
    if ($info['phone'] === '') {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_estimate_sent'), [
        'client_name'     => $info['name'],
        'estimate_number' => format_estimate_number($estimate->id),
        'total'           => app_format_money($estimate->total, $estimate->currency_name),
        'link'            => site_url('estimate/' . $estimate->id . '/' . $estimate->hash),
        'company_name'    => get_option('companyname'),
    ]);

    $client->send_text($info['phone'], $msg, [
        'rel_type' => 'estimate',
        'rel_id'   => $estimate->id,
    ]);
}

function whatsapp_hook_contract_added($contractId)
{
    if (get_option('whatsapp_notify_contract_added') != '1') {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('contracts_model');
    $contract = $CI->contracts_model->get($contractId);
    if (!$contract) {
        return;
    }

    $info = whatsapp_get_client_contact_info($contract->client);
    if ($info['phone'] === '') {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_contract_added'), [
        'client_name'      => $info['name'],
        'contract_subject' => $contract->subject,
        'link'             => site_url('contract/' . $contract->id . '/' . $contract->hash),
        'company_name'     => get_option('companyname'),
    ]);

    $client->send_text($info['phone'], $msg, [
        'rel_type' => 'contract',
        'rel_id'   => $contract->id,
    ]);
}

function whatsapp_get_admin_phones()
{
    $custom = trim((string) get_option('whatsapp_admin_phone'));
    if ($custom !== '') {
        $list = array_filter(array_map('trim', explode(',', $custom)));
        if (!empty($list)) {
            return array_values(array_unique($list));
        }
    }

    $CI = &get_instance();
    $rows = $CI->db->select('phonenumber')
        ->where('admin', 1)
        ->where('active', 1)
        ->where('phonenumber !=', '')
        ->where('phonenumber IS NOT NULL', null, false)
        ->get(db_prefix() . 'staff')
        ->result_array();

    $phones = [];
    foreach ($rows as $row) {
        $p = trim((string) ($row['phonenumber'] ?? ''));
        if ($p !== '') {
            $phones[] = $p;
        }
    }

    return array_values(array_unique($phones));
}

function whatsapp_hook_ticket_created($ticketId)
{
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('tickets_model');
    $ticket = $CI->tickets_model->get_ticket_by_id($ticketId);
    if (!$ticket) {
        return;
    }

    $info = whatsapp_get_client_contact_info($ticket->userid, $ticket->contactid);

    // 1. Notify Client
    if (get_option('whatsapp_notify_ticket_created') == '1' && $info['phone'] !== '') {
        $msg = whatsapp_render_template(get_option('whatsapp_tpl_ticket_created'), [
            'client_name'    => $info['name'],
            'ticket_id'      => $ticket->ticketid,
            'ticket_subject' => $ticket->subject,
            'link'           => site_url('clients/ticket/' . $ticket->ticketid),
            'company_name'   => get_option('companyname'),
        ]);

        $client->send_text($info['phone'], $msg, [
            'rel_type' => 'ticket',
            'rel_id'   => $ticket->ticketid,
        ]);
    }

    // 2. Notify Admin when a user/client creates a ticket
    if (get_option('whatsapp_notify_admin_ticket_created') == '1' && empty($ticket->admin)) {
        $adminPhones = whatsapp_get_admin_phones();
        if (!empty($adminPhones)) {
            $tpl = get_option('whatsapp_tpl_admin_ticket_created');
            if (trim((string) $tpl) === '') {
                $tpl = "New Support Ticket #{ticket_id}!\nClient: {client_name}\nSubject: {ticket_subject}\nDepartment: {department}\nPriority: {priority}\nView: {admin_link}";
            }

            $adminMsg = whatsapp_render_template($tpl, [
                'client_name'    => $info['name'],
                'ticket_id'      => $ticket->ticketid,
                'ticket_subject' => $ticket->subject,
                'department'     => $ticket->department_name ?? '-',
                'priority'       => function_exists('ticket_priority_translate') ? ticket_priority_translate($ticket->priority) : ($ticket->priority_name ?? $ticket->priority),
                'admin_link'     => admin_url('tickets/ticket/' . $ticket->ticketid),
                'company_name'   => get_option('companyname'),
            ]);

            foreach ($adminPhones as $adminPhone) {
                $client->send_text($adminPhone, $adminMsg, [
                    'rel_type' => 'admin_ticket',
                    'rel_id'   => $ticket->ticketid,
                ]);
            }
        }
    }
}

function whatsapp_hook_ticket_reply($payload)
{
    if (get_option('whatsapp_notify_ticket_reply') != '1') {
        return;
    }
    // Only notify client when staff/admin replies
    if (empty($payload['admin'])) {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $ticketId = $payload['id'] ?? 0;
    $CI = &get_instance();
    $CI->load->model('tickets_model');
    $ticket = $CI->tickets_model->get_ticket_by_id($ticketId);
    if (!$ticket) {
        return;
    }

    $info = whatsapp_get_client_contact_info($ticket->userid, $ticket->contactid);
    if ($info['phone'] === '') {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_ticket_reply'), [
        'client_name'    => $info['name'],
        'ticket_id'      => $ticket->ticketid,
        'ticket_subject' => $ticket->subject,
        'link'           => site_url('clients/ticket/' . $ticket->ticketid),
        'company_name'   => get_option('companyname'),
    ]);

    $client->send_text($info['phone'], $msg, [
        'rel_type' => 'ticket_reply',
        'rel_id'   => $ticket->ticketid,
    ]);
}

function whatsapp_hook_lead_created($leadId)
{
    if (get_option('whatsapp_notify_lead_created') != '1') {
        return;
    }
    $client = whatsapp_client();
    if (!$client->is_configured()) {
        return;
    }

    $CI = &get_instance();
    $CI->load->model('leads_model');
    $lead = $CI->leads_model->get($leadId);
    if (!$lead || empty($lead->phonenumber)) {
        return;
    }

    $msg = whatsapp_render_template(get_option('whatsapp_tpl_lead_created'), [
        'lead_name'    => $lead->name ?: 'there',
        'company_name' => get_option('companyname'),
    ]);

    $client->send_text($lead->phonenumber, $msg, [
        'rel_type' => 'lead',
        'rel_id'   => $leadId,
    ]);
}
