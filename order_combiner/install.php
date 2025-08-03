<?php
/**
 * Order Combiner Extension Installation Script
 * 
 * This script handles the installation of the Order Combiner extension
 */

// Prevent direct access
if (!defined('DIR_CORE')) {
    header('Location: static_pages/');
    exit;
}

class ModelExtensionOrderCombiner extends Model
{
    public function install($extension_id)
    {
        // Create extension settings
        $this->db->query(
            "INSERT INTO " . $this->db->table("settings") . " 
            (store_id, `group`, `key`, `value`) VALUES 
            (0, 'order_combiner', 'order_combiner_status', '1'),
            (0, 'order_combiner', 'order_combiner_auto_detect', '1'),
            (0, 'order_combiner', 'order_combiner_max_orders', '10')"
        );

        // Add extension to extensions table
        $this->db->query(
            "INSERT INTO " . $this->db->table("extensions") . " 
            (type, `key`, category, `version`, author, link, status, priority, date_added) VALUES 
            ('admin', 'order_combiner', 'sales', '1.0.0', 'AbanteCart Team', 'http://www.abantecart.com', 1, 10, NOW())"
        );

        return true;
    }

    public function uninstall($extension_id)
    {
        // Remove extension settings
        $this->db->query(
            "DELETE FROM " . $this->db->table("settings") . " 
            WHERE `group` = 'order_combiner'"
        );

        // Remove extension from extensions table
        $this->db->query(
            "DELETE FROM " . $this->db->table("extensions") . " 
            WHERE `key` = 'order_combiner'"
        );

        return true;
    }

    public function addOrderCombinerMethods()
    {
        // This method adds the combination methods to the core order model
        // Since we're creating an extension, we'll extend the model instead
        
        return true;
    }
}

// Installation process
$model = new ModelExtensionOrderCombiner($registry);

try {
    // Install the extension
    $extension_id = $model->install(0);
    
    if ($extension_id) {
        $output = "Order Combiner Extension installed successfully!\n";
        $output .= "Extension ID: " . $extension_id . "\n";
        $output .= "You can now use the 'Combine Orders' button in the admin panel.\n";
    } else {
        $output = "Failed to install Order Combiner Extension.\n";
    }
    
} catch (Exception $e) {
    $output = "Error installing Order Combiner Extension: " . $e->getMessage() . "\n";
}

echo $output;
?> 