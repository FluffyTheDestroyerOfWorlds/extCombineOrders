<?php
/**
 * Extension Verification Script
 * 
 * This script verifies that the Order Combiner extension is properly structured
 * and can be loaded by AbanteCart.
 */

// Define core directory
define('DIR_CORE', dirname(dirname(dirname(__DIR__))) . '/core/');

// Check if config.xml exists and is valid
$config_file = __DIR__ . '/config.xml';
if (!file_exists($config_file)) {
    echo "ERROR: config.xml not found\n";
    exit(1);
}

// Load and validate config.xml
$config = simplexml_load_file($config_file);
if ($config === false) {
    echo "ERROR: Invalid config.xml format\n";
    exit(1);
}

// Check required elements in config.xml
$required_config_elements = ['id', 'version', 'type', 'category', 'cartversions', 'priority'];
foreach ($required_config_elements as $element) {
    if (!isset($config->$element)) {
        echo "ERROR: Missing required element in config.xml: $element\n";
        exit(1);
    }
}

// Check if main.php exists
$main_file = __DIR__ . '/main.php';
if (!file_exists($main_file)) {
    echo "ERROR: main.php not found\n";
    exit(1);
}

// Check if install.php exists
$install_file = __DIR__ . '/install.php';
if (!file_exists($install_file)) {
    echo "ERROR: install.php not found\n";
    exit(1);
}

// Check if uninstall.php exists
$uninstall_file = __DIR__ . '/uninstall.php';
if (!file_exists($uninstall_file)) {
    echo "ERROR: uninstall.php not found\n";
    exit(1);
}

// Check admin directory structure
$admin_dir = __DIR__ . '/admin/';
if (!is_dir($admin_dir)) {
    echo "ERROR: admin directory not found\n";
    exit(1);
}

// Check required admin files
$required_admin_files = [
    'controller/pages/sale/order_combiner.php',
    'controller/responses/sale/order_combiner.php',
    'model/sale/order_combiner.php',
    'language/english/order_combiner/order_combiner.xml',
    'view/default/template/pages/sale/order_combine.tpl'
];

foreach ($required_admin_files as $file) {
    $file_path = $admin_dir . $file;
    if (!file_exists($file_path)) {
        echo "ERROR: Required admin file not found: $file\n";
        exit(1);
    }
}

// Check if preview image exists
$preview_file = __DIR__ . '/image/preview.png';
if (!file_exists($preview_file)) {
    echo "ERROR: preview.png not found\n";
    exit(1);
}

echo "SUCCESS: Order Combiner extension structure is valid!\n";
echo "Extension ID: " . $config->id . "\n";
echo "Version: " . $config->version . "\n";
echo "Type: " . $config->type . "\n";
echo "Category: " . $config->category . "\n";
echo "Priority: " . $config->priority . "\n";

echo "\nExtension files verified:\n";
echo "- config.xml ✓\n";
echo "- main.php ✓\n";
echo "- install.php ✓\n";
echo "- uninstall.php ✓\n";
echo "- admin/controller/pages/sale/order_combiner.php ✓\n";
echo "- admin/controller/responses/sale/order_combiner.php ✓\n";
echo "- admin/model/sale/order_combiner.php ✓\n";
echo "- admin/language/english/order_combiner/order_combiner.xml ✓\n";
echo "- admin/view/default/template/pages/sale/order_combine.tpl ✓\n";
echo "- image/preview.png ✓\n";

echo "\nThe extension should now be recognized by AbanteCart!\n"; 