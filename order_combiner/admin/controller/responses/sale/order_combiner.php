<?php
/*
 *   $Id$
 *
 *   AbanteCart, Ideal OpenSource Ecommerce Solution
 *   http://www.AbanteCart.com
 *
 *   Copyright © 2011-2024 Belavier Commerce LLC
 *
 *   This source file is subject to Open Software License (OSL 3.0)
 *   License details is bundled with this package in the file LICENSE.txt.
 *   It is also available at this URL:
 *   <http://www.opensource.org/licenses/OSL-3.0>
 *
 *  UPGRADE NOTE:
 *    Do not edit or add to this file if you wish to upgrade AbanteCart to newer
 *    versions in the future. If you wish to customize AbanteCart for your
 *    needs please refer to http://www.AbanteCart.com for more information.
 */

if (!defined('DIR_CORE')) {
    header('Location: static_pages/');
}

class ControllerResponsesSaleOrderCombiner extends AController
{
    public function get_combinable_orders()
    {
        $this->loadLanguage('order_combiner/order_combiner');
        $this->loadModel('sale/order_combiner');

        $order_id = (int)$this->request->get['order_id'];
        
        if (!$order_id) {
            $this->response->setOutput(json_encode(['error' => 'Invalid order ID']));
            return;
        }

        try {
            $combinable_orders = $this->model_sale_order_combiner->getCombinableOrders($order_id);
            
            $this->response->setOutput(json_encode([
                'success' => true,
                'orders' => $combinable_orders
            ]));
        } catch (Exception $e) {
            $this->response->setOutput(json_encode([
                'error' => $e->getMessage()
            ]));
        }
    }
} 