<?php
/** @see public_html/admin/view/default/template/common/action_confirm.tpl */
include($tpl_common_dir . 'action_confirm.tpl'); ?>

<div id="content" class="panel panel-default">
    <div class="panel-heading col-xs-12">
        <div class="primary_content_actions pull-left">
            <h3 class="panel-title"><?php echo $text_combine_orders_title; ?></h3>
        </div>
    </div>

    <div class="panel-body panel-body-nopadding tab-content col-xs-12">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    <?php echo $text_combine_orders_help; ?>
                </div>
            </div>
        </div>

        <form id="combine_orders_form" method="post" action="<?php echo $this->html->getSecureURL('sale/order_combiner/process_combine'); ?>">
            <input type="hidden" name="target_order_id" value="<?php echo $order_id; ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title"><?php echo $text_order_details; ?></h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label class="control-label"><?php echo $text_order; ?> #<?php echo $order_info['order_id']; ?></label>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label"><?php echo $text_customer_info; ?></label>
                                <div class="form-control-static">
                                    <?php echo $order_info['firstname'] . ' ' . $order_info['lastname']; ?><br>
                                    <?php echo $order_info['email']; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label"><?php echo $text_shipping_address; ?></label>
                                <div class="form-control-static">
                                    <?php echo $order_info['shipping_firstname'] . ' ' . $order_info['shipping_lastname']; ?><br>
                                    <?php if ($order_info['shipping_company']) { ?>
                                        <?php echo $order_info['shipping_company']; ?><br>
                                    <?php } ?>
                                    <?php echo $order_info['shipping_address_1']; ?><br>
                                    <?php if ($order_info['shipping_address_2']) { ?>
                                        <?php echo $order_info['shipping_address_2']; ?><br>
                                    <?php } ?>
                                    <?php echo $order_info['shipping_city'] . ', ' . $order_info['shipping_zone'] . ' ' . $order_info['shipping_postcode']; ?><br>
                                    <?php echo $order_info['shipping_country']; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label"><?php echo $text_order_total; ?></label>
                                <div class="form-control-static">
                                    <strong><?php echo $this->currency->format($order_info['total'], $order_info['currency'], 1); ?></strong>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label"><?php echo $text_date_added; ?></label>
                                <div class="form-control-static">
                                    <?php echo $order_info['date_added']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title"><?php echo $text_combinable_orders; ?></h4>
                        </div>
                        <div class="panel-body">
                            <?php if (!empty($combinable_orders)) { ?>
                                <div class="form-group">
                                    <label class="control-label"><?php echo $text_select_orders_to_combine; ?></label>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="20">
                                                        <input type="checkbox" id="select_all_orders" title="<?php echo $text_select_all; ?>">
                                                    </th>
                                                    <th><?php echo $text_order; ?></th>
                                                    <th><?php echo $text_order_total; ?></th>
                                                    <th><?php echo $text_date_added; ?></th>
                                                    <th><?php echo $text_order_status; ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($combinable_orders as $order) { ?>
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="order_ids[]" value="<?php echo $order['order_id']; ?>" class="order-checkbox">
                                                        </td>
                                                        <td>
                                                            <a href="<?php echo $this->html->getSecureURL('sale/order/details', '&order_id=' . $order['order_id']); ?>" target="_blank">
                                                                #<?php echo $order['order_id']; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <strong><?php echo $this->currency->format($order['total'], $order_info['currency'], 1); ?></strong>
                                                        </td>
                                                        <td><?php echo $order['date_added']; ?></td>
                                                        <td>
                                                            <span class="label label-<?php echo $order['order_status_id'] == 1 ? 'warning' : ($order['order_status_id'] == 2 ? 'info' : 'default'); ?>">
                                                                <?php echo $order['order_status_id']; ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label"><?php echo $text_combine_into_order; ?></label>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="combine_option" value="existing" checked>
                                            <?php echo $text_combine_into_order . $order_id; ?>
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="combine_option" value="new">
                                            <?php echo $text_create_new_combined_order; ?>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" id="combine_orders_btn">
                                        <i class="fa fa-link"></i> <?php echo $text_combine_button; ?>
                                    </button>
                                    <a href="<?php echo $this->html->getSecureURL('sale/order/details', '&order_id=' . $order_id); ?>" class="btn btn-default">
                                        <i class="fa fa-times"></i> <?php echo $text_cancel; ?>
                                    </a>
                                </div>
                            <?php } else { ?>
                                <div class="alert alert-warning">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    <?php echo $text_no_combinable_orders; ?>
                                </div>
                                <div class="form-group">
                                    <a href="<?php echo $this->html->getSecureURL('sale/order/details', '&order_id=' . $order_id); ?>" class="btn btn-default">
                                        <i class="fa fa-arrow-left"></i> <?php echo $text_back; ?>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Handle select all checkbox
    $('#select_all_orders').change(function() {
        $('.order-checkbox').prop('checked', $(this).prop('checked'));
        updateCombineButton();
    });
    
    // Handle individual order checkboxes
    $('.order-checkbox').change(function() {
        updateCombineButton();
        
        // Update select all checkbox
        var totalCheckboxes = $('.order-checkbox').length;
        var checkedCheckboxes = $('.order-checkbox:checked').length;
        
        if (checkedCheckboxes === 0) {
            $('#select_all_orders').prop('indeterminate', false).prop('checked', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#select_all_orders').prop('indeterminate', false).prop('checked', true);
        } else {
            $('#select_all_orders').prop('indeterminate', true);
        }
    });
    
    // Handle combine option change
    $('input[name="combine_option"]').change(function() {
        if ($(this).val() === 'new') {
            $('input[name="target_order_id"]').val('0');
        } else {
            $('input[name="target_order_id"]').val('<?php echo $order_id; ?>');
        }
    });
    
    // Form submission
    $('#combine_orders_form').submit(function(e) {
        var selectedOrders = $('.order-checkbox:checked').length;
        
        if (selectedOrders < 1) {
            alert('<?php echo $error_select_orders; ?>');
            e.preventDefault();
            return false;
        }
        
        // Show confirmation dialog
        if (!confirm('<?php echo $text_combine_orders; ?>: <?php echo $text_combine_orders_help; ?>')) {
            e.preventDefault();
            return false;
        }
        
        // Disable submit button to prevent double submission
        $('#combine_orders_btn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <?php echo $text_wait; ?>');
    });
    
    function updateCombineButton() {
        var selectedOrders = $('.order-checkbox:checked').length;
        if (selectedOrders > 0) {
            $('#combine_orders_btn').prop('disabled', false);
        } else {
            $('#combine_orders_btn').prop('disabled', true);
        }
    }
    
    // Initialize button state
    updateCombineButton();
});
</script> 