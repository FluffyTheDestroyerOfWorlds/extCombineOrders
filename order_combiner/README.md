# Order Combiner Extension for AbanteCart

## Overview

The Order Combiner Extension allows administrators to combine multiple orders from the same customer with identical shipping addresses into a single order. This simplifies shipping processes and reduces costs by consolidating multiple shipments into one.

## Features

- **Smart Order Detection**: Automatically identifies orders that can be combined based on customer and shipping address matching
- **Flexible Combination Options**: Choose to combine into an existing order or create a new combined order
- **Comprehensive Order Management**: Handles products, options, totals, and order history during combination
- **User-Friendly Interface**: Intuitive admin interface with checkboxes and confirmation dialogs
- **Transaction Safety**: Uses database transactions to ensure data integrity
- **Order History Tracking**: Maintains complete audit trail of combination activities
- **Extension Architecture**: Properly structured as an AbanteCart extension

## Installation

### Method 1: Manual Installation

1. **Upload Files**: Copy the entire `order_combiner` folder to `public_html/extensions/`
2. **Install Extension**: Navigate to Admin > Extensions > Extensions
3. **Find Order Combiner**: Look for "Order Combiner" in the extensions list
4. **Install**: Click the install button
5. **Configure**: Go to Admin > System > Settings > Order Combiner to configure options

### Method 2: Command Line Installation

```bash
# Navigate to your AbanteCart installation
cd /path/to/abantecart

# Run the installation script
php public_html/extensions/order_combiner/install.php
```

## Extension Structure

```
public_html/extensions/order_combiner/
├── main.php                              # Main extension file
├── config.xml                            # Extension configuration
├── install.php                           # Installation script
├── README.md                             # This file
├── admin/
│   ├── controller/
│   │   └── pages/
│   │       └── sale/
│   │           └── order_combiner.php    # Extension controller
│   ├── model/
│   │   └── sale/
│   │       └── order_combiner.php        # Extension model
│   ├── language/
│   │   └── english/
│   │       └── order_combiner/
│   │           └── order_combiner.xml    # Language definitions
│   └── view/
│       └── default/
│           └── template/
│               └── pages/
│                   └── sale/
│                       └── order_combine.tpl  # Template file
```

## Usage

### Accessing the Order Combiner

1. Navigate to **Sales > Orders** in the admin panel
2. Open any order details page
3. Click the **"Combine Orders"** button (link icon) in the toolbar
4. The system will show you all combinable orders for that customer

### Combining Orders

1. **Select Orders**: Check the boxes next to orders you want to combine
2. **Choose Combination Method**:
   - **Combine into existing order**: Adds selected orders to the current order
   - **Create new combined order**: Creates a fresh order with all selected items
3. **Confirm**: Click "Combine Selected Orders" to proceed
4. **Review**: The system will redirect you to the combined order details

### Order Combination Rules

Orders can only be combined if they meet ALL of the following criteria:

- **Same Customer**: All orders must belong to the same customer
- **Identical Shipping Address**: All orders must have the same shipping address
- **Valid Status**: Orders should be in Pending (1) or Processing (2) status
- **Same Currency**: All orders must use the same currency
- **Same Store**: All orders must be from the same store

## Configuration

### Extension Settings

Navigate to **Admin > System > Settings > Order Combiner** to configure:

- **Status**: Enable/disable the extension
- **Auto Detect**: Automatically detect combinable orders
- **Max Orders**: Maximum number of orders that can be combined (default: 10)

### Settings in Database

The extension creates the following settings in the `ac_settings` table:

```sql
INSERT INTO ac_settings (store_id, `group`, `key`, `value`) VALUES 
(0, 'order_combiner', 'order_combiner_status', '1'),
(0, 'order_combiner', 'order_combiner_auto_detect', '1'),
(0, 'order_combiner', 'order_combiner_max_orders', '10');
```

## Technical Details

### Extension Architecture

The extension follows AbanteCart's extension architecture:

- **Main Extension Class**: `ExtensionOrderCombiner` in `main.php`
- **Controller**: `ControllerPagesSaleOrderCombiner` handles requests
- **Model**: `ModelSaleOrderCombiner` extends the core order model
- **Hooks**: Uses AbanteCart's hook system for integration
- **Routing**: Custom routes for extension functionality

### Key Methods

#### Extension Methods (`main.php`)

- `onControllerPagesSaleOrder_InitData()`: Initialize extension data
- `onControllerPagesSaleOrder_UpdateData()`: Add combine button data
- `onControllerPagesSaleOrder_UpdateData_After()`: Add button to template
- `install()`: Install extension settings
- `uninstall()`: Remove extension settings

#### Controller Methods (`admin/controller/pages/sale/order_combiner.php`)

- `combine()`: Shows the order combination interface
- `process_combine()`: Processes the order combination
- `get_combinable_orders()`: AJAX endpoint for getting combinable orders

#### Model Methods (`admin/model/sale/order_combiner.php`)

- `getCombinableOrders()`: Finds orders that can be combined
- `combineOrders()`: Combines multiple orders into one
- `getOrdersByCustomerAndShipping()`: Gets orders by customer and shipping address

### Database Operations

The extension uses existing database tables:

- `ac_orders` - Main orders table
- `ac_order_products` - Order products
- `ac_order_options` - Product options
- `ac_order_totals` - Order totals
- `ac_order_history` - Order history
- `ac_settings` - Extension settings

### Hook Integration

The extension integrates with AbanteCart using hooks:

```php
// Add combine button to order details
$this->baseObject->view->addHookVar(
    'order_details_top_button',
    '<div class="btn-group mr10 toolbar">
        <a class="btn btn-white tooltips" href="' . $combine_url . '">
            <i class="fa fa-link"></i>
        </a>
    </div>'
);
```

## Benefits

### For Administrators

- **Reduced Shipping Costs**: Combine multiple small orders into single shipments
- **Simplified Order Management**: Fewer orders to process and track
- **Better Customer Service**: Single shipment reduces customer confusion
- **Inventory Management**: Easier to manage stock for combined orders

### For Customers

- **Reduced Shipping Costs**: Lower shipping fees for combined orders
- **Simplified Tracking**: Single tracking number for all items
- **Faster Delivery**: Consolidated shipments often arrive faster
- **Better Experience**: Less confusion with multiple packages

## Safety Features

### Data Integrity

- **Database Transactions**: All combination operations use transactions
- **Rollback Capability**: Failed operations are automatically rolled back
- **Order History**: Complete audit trail of all combination activities
- **Status Tracking**: Original orders are marked as canceled after combination

### Validation

- **Customer Validation**: Ensures all orders belong to the same customer
- **Address Validation**: Verifies identical shipping addresses
- **Status Validation**: Checks order status compatibility
- **Currency Validation**: Confirms same currency across orders

## Troubleshooting

### Common Issues

1. **Extension Not Appearing**
   - Check that files are uploaded to correct location
   - Verify extension is installed in admin panel
   - Check file permissions

2. **No Combinable Orders Found**
   - Check that orders belong to the same customer
   - Verify shipping addresses are identical
   - Ensure orders are in valid status (Pending/Processing)

3. **Combination Fails**
   - Check database permissions
   - Verify sufficient disk space
   - Review error logs for specific issues

4. **Missing Combine Button**
   - Check extension is enabled
   - Verify hook integration is working
   - Clear cache if necessary

### Error Messages

- `Error: Please select at least 2 orders to combine.`
- `Error: Failed to combine orders. Please try again.`
- `Error: Order not found.`
- `Error: Cannot combine orders from different customers.`
- `Error: Cannot combine orders with different shipping addresses.`

### Debugging

Enable debug mode in AbanteCart to see detailed error messages:

1. Go to **Admin > System > Settings > System**
2. Set **Debug Mode** to **Yes**
3. Check error logs in `public_html/system/logs/`

## Uninstallation

### Method 1: Admin Panel

1. Navigate to **Admin > Extensions > Extensions**
2. Find "Order Combiner" in the list
3. Click the **Uninstall** button

### Method 2: Manual Removal

```sql
-- Remove extension settings
DELETE FROM ac_settings WHERE `group` = 'order_combiner';

-- Remove extension from extensions table
DELETE FROM ac_extensions WHERE `key` = 'order_combiner';
```

## Development

### Adding New Features

1. **Extend the Model**: Add new methods to `ModelSaleOrderCombiner`
2. **Update Controller**: Add new actions to `ControllerPagesSaleOrderCombiner`
3. **Modify Templates**: Update `order_combine.tpl` for UI changes
4. **Add Language**: Update `order_combiner.xml` for new text

### Customization

The extension is designed to be easily customizable:

- **Settings**: Add new configuration options in `config.xml`
- **Validation**: Modify combination rules in `combineOrders()` method
- **UI**: Customize the template file for different layouts
- **Logic**: Extend the model for additional functionality

## Support

For technical support or feature requests:

1. Check the AbanteCart documentation
2. Review the error logs for specific issues
3. Contact the development team with detailed information

## License

This extension follows the same licensing terms as AbanteCart itself.

## Version History

- **v1.0.0**: Initial release with basic order combination functionality

## Contributing

To contribute to this extension:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

---

**Note**: Always test the order combination functionality in a development environment before using it in production. Backup your database before performing any order combinations. 