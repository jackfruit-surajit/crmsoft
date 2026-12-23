<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<h4 class="tw-mt-0 tw-font-semibold">
    <i class="fa-brands fa-whatsapp tw-mr-1" style="color:#25D366;"></i>
    WhatsApp API Configuration
</h4>
<hr />

<?php render_yes_no_option('whatsapp_enabled', 'Enable WhatsApp Integration'); ?>
<hr />

<!-- <?php echo render_input('settings[whatsapp_api_url]', 'API Base URL', get_option('whatsapp_api_url') ?: 'https://wapi.dialtext.com/'); ?> -->
<?php echo render_input('settings[whatsapp_auth_key]', 'AUTH_KEY', get_option('whatsapp_auth_key')); ?>
<?php echo render_input('settings[whatsapp_instance_id]', 'Instance ID', get_option('whatsapp_instance_id')); ?>
<?php echo render_input('settings[whatsapp_default_country_code]', 'Default Country Code (digits only, e.g. 971 for UAE)', get_option('whatsapp_default_country_code') ?: '971'); ?>

<?php render_yes_no_option('whatsapp_qr_check', 'Use QR Scan Check Endpoint (IfQRScanSendMessage.php)', 'When enabled, messages are only sent if the WhatsApp QR session is scanned.'); ?>

<hr />
<h4 class="tw-font-semibold">Test WhatsApp Connection</h4>
<div class="form-group">
    <div class="input-group">
        <input type="text" id="wa_test_phone" class="form-control" placeholder="Enter phone with country code (e.g. 971501234567)" data-ays-ignore="true">
        <div class="input-group-btn">
            <button type="button" id="wa_test_btn" class="btn btn-info">Send Test Message</button>
        </div>
    </div>
    <div id="wa_test_result" class="mtop10"></div>
</div>

<hr />
<h4 class="tw-font-semibold">Automated CRM Notifications & Templates</h4>
<p class="text-muted">Available merge fields vary by event: <code>{company_name}</code>, <code>{client_name}</code>, <code>{invoice_number}</code>, <code>{estimate_number}</code>, <code>{total}</code>, <code>{amount}</code>, <code>{link}</code>, <code>{contract_subject}</code>, <code>{ticket_id}</code>, <code>{ticket_subject}</code>, <code>{lead_name}</code>.</p>

<?php render_yes_no_option('whatsapp_notify_invoice_sent', 'Auto-send WhatsApp when Invoice is Sent'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_invoice_sent]', 'Invoice Sent Template', get_option('whatsapp_tpl_invoice_sent'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_payment', 'Auto-send WhatsApp when Payment is Recorded'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_payment]', 'Payment Received Template', get_option('whatsapp_tpl_payment'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_estimate_sent', 'Auto-send WhatsApp when Estimate is Sent'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_estimate_sent]', 'Estimate Sent Template', get_option('whatsapp_tpl_estimate_sent'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_contract_added', 'Auto-send WhatsApp when Contract is Created'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_contract_added]', 'Contract Created Template', get_option('whatsapp_tpl_contract_added'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_ticket_created', 'Auto-send WhatsApp to Client when Support Ticket is Created'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_ticket_created]', 'Ticket Created Template (Client)', get_option('whatsapp_tpl_ticket_created'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_admin_ticket_created', 'Auto-send WhatsApp to Admin when User Creates a Ticket'); ?>
<?php echo render_input('settings[whatsapp_admin_phone]', 'Admin WhatsApp Phone(s) (comma-separated, leave blank to use active Admin staff phone)', get_option('whatsapp_admin_phone')); ?>
<?php echo render_textarea('settings[whatsapp_tpl_admin_ticket_created]', 'Admin Ticket Alert Template ({department}, {priority}, {admin_link})', get_option('whatsapp_tpl_admin_ticket_created'), ['rows' => 4]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_ticket_reply', 'Auto-send WhatsApp when Staff Replies to Ticket'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_ticket_reply]', 'Ticket Reply Template', get_option('whatsapp_tpl_ticket_reply'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_lead_created', 'Auto-send WhatsApp Welcome Message to New Leads'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_lead_created]', 'New Lead Welcome Template', get_option('whatsapp_tpl_lead_created'), ['rows' => 3]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_task_created_assignee', 'Auto-send WhatsApp to Task Assignees when Task is Created'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_task_created_assignee]', 'Task Created Template (Assignees: {staff_name}, {task_id}, {task_name}, {start_date}, {due_date}, {priority}, {task_link})', get_option('whatsapp_tpl_task_created_assignee'), ['rows' => 4]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_task_created_admin', 'Auto-send WhatsApp to Admin when Task is Created'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_task_created_admin]', 'Task Created Template (Admin: {task_id}, {task_name}, {assignees}, {start_date}, {due_date}, {priority}, {task_link})', get_option('whatsapp_tpl_task_created_admin'), ['rows' => 4]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_task_comment', 'Auto-send WhatsApp to Assignees & Admin when Task Comment is Added'); ?>
<?php echo render_textarea('settings[whatsapp_tpl_task_comment]', 'Task Comment Template ({task_id}, {task_name}, {comment_by}, {comment}, {task_link})', get_option('whatsapp_tpl_task_comment'), ['rows' => 4]); ?>
<hr />

<?php render_yes_no_option('whatsapp_notify_all_emails', 'Auto-sync ALL Other CRM Email Notifications to WhatsApp (Projects, Proposals, Credit Notes, Staff, Clients, Subscriptions, Reminders, etc.)'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('wa_test_btn');
    if (!btn) return;
    btn.addEventListener('click', function() {
        var phone = document.getElementById('wa_test_phone').value.trim();
        var resultBox = document.getElementById('wa_test_result');
        if (!phone) {
            resultBox.innerHTML = '<div class="alert alert-warning">Please enter a phone number first.</div>';
            return;
        }
        btn.disabled = true;
        btn.textContent = 'Sending...';
        $.post(admin_url + 'whatsapp/test_connection', { phone: phone })
            .done(function(res) {
                if (res && res.success) {
                    resultBox.innerHTML = '<div class="alert alert-success">Sent to ' + res.phone + '! Response: ' + $('<div>').text(res.response).html() + '</div>';
                } else {
                    resultBox.innerHTML = '<div class="alert alert-danger">Failed: ' + $('<div>').text(res ? res.response : 'Unknown error').html() + '</div>';
                }
            })
            .fail(function() {
                resultBox.innerHTML = '<div class="alert alert-danger">Request failed. Please save settings and try again.</div>';
            })
            .always(function() {
                btn.disabled = false;
                btn.textContent = 'Send Test Message';
            });
    });
});
</script>
