<?php
/**
 * Order Combiner Controller
 * 
 * Handles the order combination functionality for the extension
 */

class ControllerPagesSaleOrderCombiner extends AController
{
    public $error = [];

    public function __construct($registry, $instance_id, $controller, $parent_controller = '')
    {
        parent::__construct($registry, $instance_id, $controller, $parent_controller);
    }

    /**
     * Show order combination interface
     */
    public function combine()
    {
        $this->extensions->hk_InitData($this, __FUNCTION__);

        $order_id = $this->request->get['order_id'];
        
        if (!$this->user->canModify('sale/order')) {
            $this->session->data['error'] = $this->language->get('error_permission');
            redirect($this->html->getSecureURL('sale/order'));
        }

        if (!$order_id) {
            $this->session->data['error'] = $this->language->get('error_order_not_found');
            redirect($this->html->getSecureURL('sale/order'));
        }

        $this->loadModel('sale/order');
        $order_info = $this->model_sale_order->getOrder($order_id);
        
        if (!$order_info) {
            $this->session->data['error'] = $this->language->get('error_order_not_found');
            redirect($this->html->getSecureURL('sale/order'));
        }

        // Get combinable orders
        $combinable_orders = $this->model_sale_order->getCombinableOrders(
            $order_info['customer_id'], 
            null, 
            [$order_id]
        );

        $this->data['order_info'] = $order_info;
        $this->data['combinable_orders'] = $combinable_orders;
        $this->data['order_id'] = $order_id;

        $this->document->setTitle($this->language->get('text_combine_orders'));
        
        $this->document->initBreadcrumb([
            'href' => $this->html->getSecureURL('index/home'),
            'text' => $this->language->get('text_home'),
            'separator' => false
        ]);
        
        $this->document->addBreadcrumb([
            'href' => $this->html->getSecureURL('sale/order'),
            'text' => $this->language->get('heading_title'),
            'separator' => ' :: '
        ]);
        
        $this->document->addBreadcrumb([
            'href' => $this->html->getSecureURL('sale/order/details', '&order_id=' . $order_id),
            'text' => $this->language->get('text_order') . ' #' . $order_id,
            'separator' => ' :: '
        ]);
        
        $this->document->addBreadcrumb([
            'href' => $this->html->getSecureURL('sale/order_combiner/combine', '&order_id=' . $order_id),
            'text' => $this->language->get('text_combine_orders'),
            'separator' => ' :: ',
            'current' => true
        ]);

        $this->view->batchAssign($this->data);
        $this->processTemplate('pages/sale/order_combine.tpl');

        //update controller data
        $this->extensions->hk_UpdateData($this, __FUNCTION__);
    }

    /**
     * Process order combination
     */
    public function process_combine()
    {
        $this->extensions->hk_InitData($this, __FUNCTION__);

        if (!$this->user->canModify('sale/order')) {
            $this->session->data['error'] = $this->language->get('error_permission');
            redirect($this->html->getSecureURL('sale/order'));
        }

        $order_ids = $this->request->post['order_ids'] ?? [];
        $target_order_id = (int)($this->request->post['target_order_id'] ?? 0);

        if (empty($order_ids) || count($order_ids) < 2) {
            $this->session->data['error'] = $this->language->get('error_select_orders');
            redirect($this->html->getSecureURL('sale/order'));
        }

        $this->loadModel('sale/order');
        
        // Add the target order to the list if it's not already included
        if ($target_order_id > 0 && !in_array($target_order_id, $order_ids)) {
            $order_ids[] = $target_order_id;
        }

        $result = $this->model_sale_order->combineOrders($order_ids, $target_order_id);
        
        if ($result) {
            $this->session->data['success'] = sprintf(
                $this->language->get('text_orders_combined_success'),
                $result
            );
            redirect($this->html->getSecureURL('sale/order/details', '&order_id=' . $result));
        } else {
            $this->session->data['error'] = $this->language->get('error_combine_orders');
            redirect($this->html->getSecureURL('sale/order'));
        }

        //update controller data
        $this->extensions->hk_UpdateData($this, __FUNCTION__);
    }

    /**
     * Get combinable orders via AJAX
     */
    public function get_combinable_orders()
    {
        $this->extensions->hk_InitData($this, __FUNCTION__);

        $customer_id = (int)($this->request->get['customer_id'] ?? 0);
        $order_status_id = (int)($this->request->get['order_status_id'] ?? 0);
        $exclude_order_ids = $this->request->get['exclude_order_ids'] ?? [];

        if (!$customer_id) {
            $this->response->setOutput(json_encode(['error' => 'Invalid customer ID']));
            return;
        }

        $this->loadModel('sale/order');
        
        $orders = $this->model_sale_order->getCombinableOrders(
            $customer_id, 
            $order_status_id > 0 ? $order_status_id : null,
            $exclude_order_ids
        );

        $this->response->setOutput(json_encode(['orders' => $orders]));

        //update controller data
        $this->extensions->hk_UpdateData($this, __FUNCTION__);
    }
} 