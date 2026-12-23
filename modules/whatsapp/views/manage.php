<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3 tw-mb-4">
                    <div>
                        <h4 class="tw-my-0 tw-font-semibold tw-text-lg tw-text-white">
                            <i class="fa-brands fa-whatsapp tw-mr-2" style="color:#25D366;"></i>
                            WhatsApp Messaging
                        </h4>
                        <p class="tw-text-sm tw-mb-0" style="color:#94a3b8;">
                            Send instant text, image, PDF documents or schedule WhatsApp messages
                        </p>
                    </div>
                    <div class="tw-flex tw-gap-2">
                        <a href="<?php echo admin_url('settings?group=whatsapp'); ?>" class="btn btn-default">
                            <i class="fa fa-cog tw-mr-1"></i> API Settings
                        </a>
                        <?php if (is_admin()) { ?>
                        <a href="<?php echo admin_url('whatsapp/clear_logs'); ?>" class="btn btn-danger _delete">
                            <i class="fa fa-trash tw-mr-1"></i> Clear Logs
                        </a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Quick Send / Schedule Card -->
            <div class="col-md-5">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-mt-0 tw-font-semibold tw-mb-4">
                            <i class="fa-regular fa-paper-plane tw-mr-1" style="color:#ffd700;"></i>
                            Send / Schedule Message
                        </h4>
                        <?php echo form_open(admin_url('whatsapp/send')); ?>

                        <div class="form-group">
                            <label for="phone" class="control-label">Recipient Phone (with country code)</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. 971501234567" required>
                        </div>

                        <div class="form-group">
                            <label for="message_type" class="control-label">Message Type</label>
                            <select name="message_type" id="message_type" class="form-control selectpicker" data-width="100%">
                                <option value="text">Text / OTP Message</option>
                                <option value="image">Image with Caption</option>
                                <option value="pdf">PDF Document</option>
                                <option value="schedule">Schedule Message</option>
                            </select>
                        </div>

                        <div class="form-group" id="wa-media-group" style="display:none;">
                            <label for="media_url" class="control-label" id="wa-media-label">Media URL (https://...)</label>
                            <input type="url" name="media_url" id="media_url" class="form-control" placeholder="https://example.com/file.pdf">
                        </div>

                        <div class="form-group" id="wa-caption-group" style="display:none;">
                            <label for="caption" class="control-label">Image Caption</label>
                            <input type="text" name="caption" id="caption" class="form-control" placeholder="Optional caption">
                        </div>

                        <div class="row" id="wa-schedule-group" style="display:none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="schedule_date" class="control-label">Date (Y-m-d)</label>
                                    <input type="date" name="schedule_date" id="schedule_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="schedule_time" class="control-label">Time (24H H:i:s)</label>
                                    <input type="time" step="1" name="schedule_time" id="schedule_time" class="form-control" value="<?php echo date('H:i:s'); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message" class="control-label">Message</label>
                            <textarea name="message" id="message" rows="4" class="form-control" placeholder="Type your WhatsApp message..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa-brands fa-whatsapp tw-mr-1"></i> Send WhatsApp Message
                        </button>

                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>

            <!-- Logs Table Card -->
            <div class="col-md-7">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tw-flex tw-items-center tw-justify-between tw-mb-4">
                            <h4 class="tw-my-0 tw-font-semibold">Recent Message Logs</h4>
                            <div class="tw-flex tw-gap-2">
                                <span class="label label-success">Sent: <?php echo (int) $total_sent; ?></span>
                                <span class="label label-danger">Failed: <?php echo (int) $total_failed; ?></span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="wa-logs-table" class="table dt-table table-hover" data-order-col="4" data-order-type="desc">
                                <thead>
                                    <tr>
                                        <th>Phone</th>
                                        <th>Type</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log) { ?>
                                    <tr>
                                        <td><?php echo e($log['phone']); ?></td>
                                        <td>
                                            <span class="label label-info"><?php echo e(strtoupper($log['media_type'])); ?></span>
                                            <?php if (!empty($log['rel_type'])) { ?>
                                                <small class="display-block text-muted"><?php echo e($log['rel_type']); ?></small>
                                            <?php } ?>
                                        </td>
                                        <td style="max-width:240px; white-space:normal;">
                                            <?php echo e(mb_strimwidth($log['message'], 0, 90, '...')); ?>
                                        </td>
                                        <td>
                                            <?php if ($log['status'] === 'sent') { ?>
                                                <span class="label label-success">Sent</span>
                                            <?php } else { ?>
                                                <span class="label label-danger" data-toggle="tooltip" title="<?php echo e($log['response']); ?>">Failed</span>
                                            <?php } ?>
                                        </td>
                                        <td data-order="<?php echo e($log['created_at']); ?>"><?php echo e(_dt($log['created_at'])); ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
$(function() {
    function toggleWaFields() {
        var type = $('#message_type').val();
        $('#wa-media-group').toggle(type === 'image' || type === 'pdf');
        $('#wa-caption-group').toggle(type === 'image');
        $('#wa-schedule-group').toggle(type === 'schedule');
        if (type === 'image') {
            $('#wa-media-label').text('Image URL (https://...)');
        } else if (type === 'pdf') {
            $('#wa-media-label').text('PDF Document URL (https://...)');
        }
    }
    $('#message_type').on('change', toggleWaFields);
    toggleWaFields();

    setTimeout(function() {
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#wa-logs-table')) {
            $('#wa-logs-table').DataTable().page.len(10).draw();
        }
    }, 100);
});
</script>
</body>
</html>
