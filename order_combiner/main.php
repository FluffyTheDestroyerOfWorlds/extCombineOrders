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

$controllers = [
    'admin' => [
        'pages/sale/order_combiner',
        'responses/sale/order_combiner',
    ],
];

$models = [
    'admin' => ['sale/order_combiner'],
];

$languages = [
    'admin' => [
        'order_combiner/order_combiner',
    ],
];

$templates = [
    'admin' => [
        'pages/sale/order_combine.tpl',
    ],
];

/**
 * Order Combiner Extension Class
 */
class ExtensionOrderCombiner extends Extension
{
    protected $registry;

    public function __construct($registry)
    {
        parent::__construct($registry);
        $this->registry = $registry;
    }

    /**
     * Initialize the extension
     */
    public function onControllerPagesSaleOrder_InitData()
    {
        $this->loadLanguage('order_combiner/order_combiner');
    }

    /**
     * Add the combine orders button to the order details page
     */
    public function onControllerPagesSaleOrder_UpdateData()
    {
        if ($this->baseObject_method == 'details') {
            $this->baseObject->data['text_combine_orders'] = $this->language->get('text_combine_orders');
            $this->baseObject->data['combine_orders_url'] = $this->html->getSecureURL(
                'sale/order_combiner/combine',
                '&order_id=' . $this->request->get['order_id']
            );
        }
    }

    /**
     * Add combine orders button to order details template
     */
    public function onControllerPagesSaleOrder_UpdateData_After()
    {
        if ($this->baseObject_method == 'details') {
            // Add the combine button to the template
            $this->baseObject->view->addHookVar(
                'order_details_top_button',
                '<div class="btn-group mr10 toolbar">
                    <a class="btn btn-white tooltips" href="' . $this->baseObject->data['combine_orders_url'] . '" 
                       data-toggle="tooltip" title="' . $this->baseObject->data['text_combine_orders'] . '" 
                       data-original-title="' . $this->baseObject->data['text_combine_orders'] . '">
                        <i class="fa fa-link"></i>
                    </a>
                </div>'
            );
        }
    }

    /**
     * Install the extension
     */
    public function install()
    {
        // Create extension settings
        $this->loadModel('setting/setting');
        $this->model_setting_setting->editSetting('order_combiner', [
            'order_combiner_status' => 1,
            'order_combiner_auto_detect' => 1,
            'order_combiner_max_orders' => 10
        ]);

        // Add language definitions
        $this->loadLanguage('order_combiner/order_combiner');
        
        return true;
    }

    /**
     * Uninstall the extension
     */
    public function uninstall()
    {
        // Remove extension settings
        $this->loadModel('setting/setting');
        $this->model_setting_setting->deleteSetting('order_combiner');
        
        return true;
    }

    /**
     * Get extension settings
     */
    public function getSettings()
    {
        $this->loadModel('setting/setting');
        return $this->model_setting_setting->getSetting('order_combiner');
    }

    /**
     * Check if extension is enabled
     */
    public function isEnabled()
    {
        $settings = $this->getSettings();
        return isset($settings['order_combiner_status']) && $settings['order_combiner_status'];
    }
} 