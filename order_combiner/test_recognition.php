<?php
/**
 * Extension Recognition Test
 * 
 * This script tests if AbanteCart can recognize the Order Combiner extension
 * by simulating the extension loading process.
 */

// Define constants
define('DIR_EXT', dirname(dirname(__DIR__)) . '/extensions/');
define('DIR_CORE', dirname(dirname(dirname(__DIR__))) . '/core/');

echo "Testing Order Combiner Extension Recognition\n";
echo "==========================================\n\n";

// Test 1: Check if extension directory exists
$ext_dir = DIR_EXT . 'order_combiner';
if (!is_dir($ext_dir)) {
    echo "❌ ERROR: Extension directory not found: $ext_dir\n";
    exit(1);
}
echo "✅ Extension directory exists: $ext_dir\n";

// Test 2: Check if config.xml exists
$config_file = $ext_dir . '/config.xml';
if (!is_file($config_file)) {
    echo "❌ ERROR: config.xml not found: $config_file\n";
    exit(1);
}
echo "✅ config.xml exists: $config_file\n";

// Test 3: Load and validate config.xml
$xml = @simplexml_load_file($config_file);
if ($xml === false) {
    echo "❌ ERROR: Invalid config.xml format\n";
    exit(1);
}
echo "✅ config.xml is valid XML\n";

// Test 4: Check if extension ID matches directory name
$ext_text_id = basename($ext_dir);
if ((string)$xml->id !== $ext_text_id) {
    echo "❌ ERROR: Extension ID mismatch. Directory: '$ext_text_id', Config ID: '" . (string)$xml->id . "'\n";
    exit(1);
}
echo "✅ Extension ID matches directory name: '$ext_text_id'\n";

// Test 5: Check required config elements
$required_elements = ['id', 'version', 'type', 'category', 'cartversions', 'priority'];
foreach ($required_elements as $element) {
    if (!isset($xml->$element)) {
        echo "❌ ERROR: Missing required element: $element\n";
        exit(1);
    }
}
echo "✅ All required config elements present\n";

// Test 6: Check if main.php exists
$main_file = $ext_dir . '/main.php';
if (!is_file($main_file)) {
    echo "❌ ERROR: main.php not found: $main_file\n";
    exit(1);
}
echo "✅ main.php exists: $main_file\n";

// Test 7: Check admin directory structure
$admin_dir = $ext_dir . '/admin';
if (!is_dir($admin_dir)) {
    echo "❌ ERROR: admin directory not found: $admin_dir\n";
    exit(1);
}
echo "✅ admin directory exists: $admin_dir\n";

// Test 8: Check required admin files
$required_admin_files = [
    'controller/pages/sale/order_combiner.php',
    'controller/responses/sale/order_combiner.php',
    'model/sale/order_combiner.php',
    'language/english/order_combiner/order_combiner.xml',
    'view/default/template/pages/sale/order_combine.tpl'
];

foreach ($required_admin_files as $file) {
    $file_path = $admin_dir . '/' . $file;
    if (!file_exists($file_path)) {
        echo "❌ ERROR: Required admin file not found: $file\n";
        exit(1);
    }
}
echo "✅ All required admin files exist\n";

// Test 9: Check preview image
$preview_file = $ext_dir . '/image/preview.png';
if (!is_file($preview_file)) {
    echo "❌ ERROR: preview.png not found: $preview_file\n";
    exit(1);
}
echo "✅ preview.png exists: $preview_file\n";

echo "\n🎉 SUCCESS: Order Combiner extension should be recognized by AbanteCart!\n";
echo "\nExtension Details:\n";
echo "- ID: " . (string)$xml->id . "\n";
echo "- Version: " . (string)$xml->version . "\n";
echo "- Type: " . (string)$xml->type . "\n";
echo "- Category: " . (string)$xml->category . "\n";
echo "- Priority: " . (string)$xml->priority . "\n";

echo "\nNext Steps:\n";
echo "1. Access your AbanteCart admin panel\n";
echo "2. Go to Extensions → Extensions\n";
echo "3. Look for 'Order Combiner' in the list\n";
echo "4. Install the extension if it appears\n";
echo "5. If not visible, try clearing the cache or restarting the web server\n"; 