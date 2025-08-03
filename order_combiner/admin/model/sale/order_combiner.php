<?php
/**
 * Order Combiner Model
 * 
 * Extends the core order model with combination functionality
 */

class ModelSaleOrderCombiner extends ModelSaleOrder
{
    /**
     * Get orders that can be combined (same customer, shipping address, and status)
     * @param int $customer_id
     * @param int $order_status_id
     * @param array $exclude_order_ids
     * @return array
     * @throws AException
     */
    public function getCombinableOrders($customer_id, $order_status_id = null, $exclude_order_ids = [])
    {
        $customer_id = (int)$customer_id;
        if (!$customer_id) {
            return [];
        }

        $status_condition = '';
        if ($order_status_id !== null) {
            $status_condition = " AND order_status_id = '" . (int)$order_status_id . "'";
        }

        $exclude_condition = '';
        if (!empty($exclude_order_ids)) {
            $exclude_condition = " AND order_id NOT IN (" . implode(',', array_map('intval', $exclude_order_ids)) . ")";
        }

        $query = $this->db->query(
            "SELECT order_id, firstname, lastname, email, 
                    shipping_firstname, shipping_lastname, shipping_company,
                    shipping_address_1, shipping_address_2, shipping_city,
                    shipping_postcode, shipping_zone, shipping_country,
                    total, date_added, order_status_id
            FROM `" . $this->db->table("orders") . "`
            WHERE customer_id = '" . $customer_id . "'" . $status_condition . $exclude_condition . "
            ORDER BY date_added DESC"
        );

        return $query->rows;
    }

    /**
     * Combine multiple orders into a single order
     * @param array $order_ids Array of order IDs to combine
     * @param int $target_order_id The order ID to combine into (if 0, creates new order)
     * @return int|false The combined order ID or false on failure
     * @throws AException
     */
    public function combineOrders($order_ids, $target_order_id = 0)
    {
        if (empty($order_ids) || count($order_ids) < 2) {
            return false;
        }

        $order_ids = array_map('intval', $order_ids);
        sort($order_ids);

        // Get the first order as the base order
        $base_order = $this->getOrder($order_ids[0]);
        if (!$base_order) {
            return false;
        }

        // Check if all orders have the same customer and shipping address
        foreach ($order_ids as $order_id) {
            $order = $this->getOrder($order_id);
            if (!$order) {
                continue;
            }

            // Check customer
            if ($order['customer_id'] != $base_order['customer_id']) {
                return false;
            }

            // Check shipping address
            $shipping_fields = [
                'shipping_firstname', 'shipping_lastname', 'shipping_company',
                'shipping_address_1', 'shipping_address_2', 'shipping_city',
                'shipping_postcode', 'shipping_zone', 'shipping_country'
            ];

            foreach ($shipping_fields as $field) {
                if ($order[$field] != $base_order[$field]) {
                    return false;
                }
            }
        }

        $this->db->startTransaction();

        try {
            if ($target_order_id == 0) {
                // Create new combined order
                $combined_order_data = $base_order;
                $combined_order_data['total'] = 0;
                $combined_order_data['comment'] = 'Combined order from orders: ' . implode(', ', $order_ids);
                
                // Remove order_id to create new order
                unset($combined_order_data['order_id']);
                
                $target_order_id = $this->addOrder($combined_order_data);
            }

            $total_value = 0;

            // Process each order
            foreach ($order_ids as $order_id) {
                $order = $this->getOrder($order_id);
                if (!$order) {
                    continue;
                }

                // Get order products
                $order_products = $this->getOrderProducts($order_id);
                foreach ($order_products as $product) {
                    // Add product to combined order
                    $this->db->query(
                        "INSERT INTO `" . $this->db->table("order_products") . "`
                        SET order_id = '" . (int)$target_order_id . "',
                            product_id = '" . (int)$product['product_id'] . "',
                            name = '" . $this->db->escape($product['name']) . "',
                            model = '" . $this->db->escape($product['model']) . "',
                            sku = '" . $this->db->escape($product['sku']) . "',
                            price = '" . (float)$product['price'] . "',
                            cost = '" . (float)$product['cost'] . "',
                            weight = '" . (float)$product['weight'] . "',
                            weight_iso_code = '" . $this->db->escape($product['weight_iso_code']) . "',
                            width = '" . (float)$product['width'] . "',
                            length = '" . (float)$product['length'] . "',
                            height = '" . (float)$product['height'] . "',
                            length_iso_code = '" . $this->db->escape($product['length_iso_code']) . "',
                            total = '" . (float)$product['total'] . "',
                            tax = '" . (float)$product['tax'] . "',
                            quantity = '" . (int)$product['quantity'] . "',
                            subtract = '" . (int)$product['subtract'] . "'"
                    );

                    // Get and add order options
                    $order_options = $this->getOrderOptions($order_id, $product['order_product_id']);
                    foreach ($order_options as $option) {
                        $this->db->query(
                            "INSERT INTO `" . $this->db->table("order_options") . "`
                            SET order_id = '" . (int)$target_order_id . "',
                                order_product_id = '" . (int)$this->db->getLastId() . "',
                                product_option_id = '" . (int)$option['product_option_id'] . "',
                                product_option_value_id = '" . (int)$option['product_option_value_id'] . "',
                                name = '" . $this->db->escape($option['name']) . "',
                                value = '" . $this->db->escape($option['value']) . "',
                                type = '" . $this->db->escape($option['type']) . "'"
                        );
                    }
                }

                // Get order totals
                $order_totals = $this->getOrderTotals($order_id);
                foreach ($order_totals as $total) {
                    // Skip subtotal and total as we'll recalculate
                    if (in_array($total['type'], ['subtotal', 'total'])) {
                        continue;
                    }
                    
                    $this->db->query(
                        "INSERT INTO `" . $this->db->table("order_totals") . "`
                        SET order_id = '" . (int)$target_order_id . "',
                            title = '" . $this->db->escape($total['title']) . "',
                            text = '" . $this->db->escape($total['text']) . "',
                            value = '" . (float)$total['value'] . "',
                            sort_order = '" . (int)$total['sort_order'] . "',
                            type = '" . $this->db->escape($total['type']) . "',
                            `key` = '" . $this->db->escape($total['key']) . "'"
                    );
                }

                $total_value += $order['total'];

                // Add order history entry
                $this->addOrderHistory($order_id, [
                    'order_status_id' => $order['order_status_id'],
                    'notify' => 0,
                    'comment' => 'Order combined into order #' . $target_order_id
                ]);

                // Mark original order as combined (you might want to create a new status for this)
                $this->db->query(
                    "UPDATE `" . $this->db->table("orders") . "`
                    SET order_status_id = '7', comment = CONCAT(IFNULL(comment,''), ' - Combined into order #" . (int)$target_order_id . "')
                    WHERE order_id = '" . (int)$order_id . "'"
                );
            }

            // Update combined order total
            $this->db->query(
                "UPDATE `" . $this->db->table("orders") . "`
                SET total = '" . (float)$total_value . "',
                    date_modified = NOW()
                WHERE order_id = '" . (int)$target_order_id . "'"
            );

            // Add order history for combined order
            $this->addOrderHistory($target_order_id, [
                'order_status_id' => $base_order['order_status_id'],
                'notify' => 0,
                'comment' => 'Order created by combining orders: ' . implode(', ', $order_ids)
            ]);

            $this->db->commit();
            return $target_order_id;

        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    /**
     * Get orders by customer with shipping address comparison
     * @param int $customer_id
     * @param array $shipping_address
     * @return array
     * @throws AException
     */
    public function getOrdersByCustomerAndShipping($customer_id, $shipping_address)
    {
        $customer_id = (int)$customer_id;
        if (!$customer_id) {
            return [];
        }

        $query = $this->db->query(
            "SELECT order_id, firstname, lastname, email, 
                    shipping_firstname, shipping_lastname, shipping_company,
                    shipping_address_1, shipping_address_2, shipping_city,
                    shipping_postcode, shipping_zone, shipping_country,
                    total, date_added, order_status_id
            FROM `" . $this->db->table("orders") . "`
            WHERE customer_id = '" . $customer_id . "'
                AND shipping_firstname = '" . $this->db->escape($shipping_address['shipping_firstname']) . "'
                AND shipping_lastname = '" . $this->db->escape($shipping_address['shipping_lastname']) . "'
                AND shipping_address_1 = '" . $this->db->escape($shipping_address['shipping_address_1']) . "'
                AND shipping_city = '" . $this->db->escape($shipping_address['shipping_city']) . "'
                AND shipping_postcode = '" . $this->db->escape($shipping_address['shipping_postcode']) . "'
                AND order_status_id IN (1, 2) /* Pending and Processing statuses */
            ORDER BY date_added DESC"
        );

        return $query->rows;
    }
} 