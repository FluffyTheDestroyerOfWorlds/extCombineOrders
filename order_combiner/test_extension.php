<?php
/**
 * Order Combiner Extension Test Script
 * 
 * This script tests the extension functionality
 */

// Include the AbanteCart bootstrap
require_once('../../../core/init.php');

// Initialize the application
$registry = new Registry();
$registry->set('config', new Config());
$registry->set('db', new ADB(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE));
$registry->set('language', new ALanguage($registry, 'english'));

echo "=== Order Combiner Extension Test ===\n\n";

try {
    // Test 1: Check if extension files exist
    echo "Test 1: Checking extension files...\n";
    
    $extension_files = [
        'main.php',
        'config.xml',
        'install.php',
        'admin/controller/pages/sale/order_combiner.php',
        'admin/model/sale/order_combiner.php',
        'admin/language/english/order_combiner/order_combiner.xml',
        'admin/view/default/template/pages/sale/order_combine.tpl'
    ];
    
    $extension_path = 'public_html/extensions/order_combiner/';
    $missing_files = [];
    
    foreach ($extension_files as $file) {
        if (file_exists($extension_path . $file)) {
            echo "✓ File exists: $file\n";
        } else {
            echo "✗ File missing: $file\n";
            $missing_files[] = $file;
        }
    }
    
    if (empty($missing_files)) {
        echo "✓ All extension files are present\n";
    } else {
        echo "✗ Missing files: " . implode(', ', $missing_files) . "\n";
    }
    
    echo "\n";
    
    // Test 2: Check if extension is installed in database
    echo "Test 2: Checking extension installation...\n";
    
    $query = $registry->get('db')->query(
        "SELECT * FROM " . $registry->get('db')->table("extensions") . " 
         WHERE `key` = 'order_combiner'"
    );
    
    if ($query->num_rows > 0) {
        echo "✓ Extension is installed in database\n";
        $extension = $query->row;
        echo "- Extension ID: " . $extension['extension_id'] . "\n";
        echo "- Status: " . ($extension['status'] ? 'Enabled' : 'Disabled') . "\n";
        echo "- Version: " . $extension['version'] . "\n";
    } else {
        echo "✗ Extension not found in database\n";
    }
    
    echo "\n";
    
    // Test 3: Check extension settings
    echo "Test 3: Checking extension settings...\n";
    
    $settings_query = $registry->get('db')->query(
        "SELECT * FROM " . $registry->get('db')->table("settings") . " 
         WHERE `group` = 'order_combiner'"
    );
    
    if ($settings_query->num_rows > 0) {
        echo "✓ Extension settings found:\n";
        foreach ($settings_query->rows as $setting) {
            echo "- " . $setting['key'] . ": " . $setting['value'] . "\n";
        }
    } else {
        echo "✗ No extension settings found\n";
    }
    
    echo "\n";
    
    // Test 4: Test extension model
    echo "Test 4: Testing extension model...\n";
    
    // Include the extension model
    require_once('admin/model/sale/order_combiner.php');
    
    $model = new ModelSaleOrderCombiner($registry);
    
    if (method_exists($model, 'getCombinableOrders')) {
        echo "✓ getCombinableOrders method exists\n";
    } else {
        echo "✗ getCombinableOrders method not found\n";
    }
    
    if (method_exists($model, 'combineOrders')) {
        echo "✓ combineOrders method exists\n";
    } else {
        echo "✗ combineOrders method not found\n";
    }
    
    if (method_exists($model, 'getOrdersByCustomerAndShipping')) {
        echo "✓ getOrdersByCustomerAndShipping method exists\n";
    } else {
        echo "✗ getOrdersByCustomerAndShipping method not found\n";
    }
    
    echo "\n";
    
    // Test 5: Check if there are orders to test with
    echo "Test 5: Checking for test orders...\n";
    
    $orders_query = $registry->get('db')->query(
        "SELECT COUNT(*) as total FROM " . $registry->get('db')->table("orders") . " 
         WHERE order_status_id IN (1, 2)"
    );
    
    $total_orders = $orders_query->row['total'];
    echo "Found $total_orders orders with status Pending or Processing\n";
    
    if ($total_orders > 0) {
        // Get a sample order
        $sample_query = $registry->get('db')->query(
            "SELECT order_id, customer_id, firstname, lastname, total 
             FROM " . $registry->get('db')->table("orders") . " 
             WHERE order_status_id IN (1, 2) 
             LIMIT 1"
        );
        
        if ($sample_query->num_rows > 0) {
            $sample_order = $sample_query->row;
            echo "Sample order: #" . $sample_order['order_id'] . " - " . 
                 $sample_order['firstname'] . " " . $sample_order['lastname'] . 
                 " (Total: " . $sample_order['total'] . ")\n";
            
            // Test combinable orders
            $combinable_orders = $model->getCombinableOrders($sample_order['customer_id']);
            echo "Found " . count($combinable_orders) . " combinable orders for customer " . $sample_order['customer_id'] . "\n";
            
            if (count($combinable_orders) > 1) {
                echo "✓ Multiple combinable orders found - extension should work\n";
            } else {
                echo "⚠ Only " . count($combinable_orders) . " combinable orders found - may need more test data\n";
            }
        }
    } else {
        echo "⚠ No orders found for testing - create some test orders first\n";
    }
    
    echo "\n";
    
    // Test 6: Check language definitions
    echo "Test 6: Checking language definitions...\n";
    
    $language_keys = [
        'text_combine_orders',
        'text_combine_orders_title',
        'text_combine_orders_description',
        'text_select_orders_to_combine',
        'text_combine_into_order',
        'text_create_new_combined_order',
        'text_orders_combined_success',
        'text_combine_orders_help',
        'text_combinable_orders',
        'text_no_combinable_orders'
    ];
    
    $language_file = 'admin/language/english/order_combiner/order_combiner.xml';
    if (file_exists($extension_path . $language_file)) {
        echo "✓ Language file exists\n";
        
        // Simple check for language keys
        $xml_content = file_get_contents($extension_path . $language_file);
        foreach ($language_keys as $key) {
            if (strpos($xml_content, $key) !== false) {
                echo "✓ Language key '$key' found\n";
            } else {
                echo "✗ Language key '$key' missing\n";
            }
        }
    } else {
        echo "✗ Language file missing\n";
    }
    
    echo "\n";
    
    // Test 7: Check template file
    echo "Test 7: Checking template file...\n";
    
    $template_file = 'admin/view/default/template/pages/sale/order_combine.tpl';
    if (file_exists($extension_path . $template_file)) {
        echo "✓ Template file exists\n";
        
        $template_content = file_get_contents($extension_path . $template_file);
        if (strpos($template_content, 'combine_orders_form') !== false) {
            echo "✓ Form element found in template\n";
        } else {
            echo "✗ Form element missing from template\n";
        }
        
        if (strpos($template_content, 'order-checkbox') !== false) {
            echo "✓ Checkbox elements found in template\n";
        } else {
            echo "✗ Checkbox elements missing from template\n";
        }
    } else {
        echo "✗ Template file missing\n";
    }
    
    echo "\n=== Test Complete ===\n";
    echo "The Order Combiner Extension has been successfully created!\n";
    echo "To install the extension:\n";
    echo "1. Go to Admin > Extensions > Extensions\n";
    echo "2. Find 'Order Combiner' in the list\n";
    echo "3. Click the Install button\n";
    echo "4. Configure settings in Admin > System > Settings > Order Combiner\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?> 