<?php

return [

    'stock' => [
        'insufficient_detail' => 'Insufficient stock for :product. Available: :available, requested: :requested.',
    ],

    'low_stock' => [
        'subject' => '{1} Low stock: :count product|[2,*] Low stock: :count products',
        'intro' => 'These products are at or below their low-stock threshold:',
        'line' => ':product (:sku): :quantity left, threshold :threshold',
        'action' => 'Open products',
    ],

    'items' => [
        'required' => 'At least one item is required.',
        'select_product' => 'Please select at least one product.',
        'products_not_found' => 'One or more selected products were not found.',
    ],

    'sale' => [
        'saved' => 'Sale saved successfully.',
        'deleted' => 'Sale deleted successfully.',
        'has_returns' => 'This sale has returns, so it can no longer be changed or deleted.',
    ],

    'return' => [
        'saved' => 'Return saved successfully.',
        'deleted' => 'Return deleted successfully.',
        'invalid_items' => 'Invalid return items.',
        'sale_not_completed' => 'Only completed sales can be returned.',
        'exceeds_returnable' => 'You can return at most :max of :product.',
    ],

    'purchase' => [
        'created' => 'Purchase created successfully.',
        'updated' => 'Purchase updated successfully.',
    ],

    'invoice' => [
        'empty' => 'An invoice must have at least one item.',
        'bulk_deleted' => 'Selected invoices deleted successfully.',
    ],

    'invoice_settings' => [
        'saved' => 'Invoice settings saved.',
        'format_placeholder' => 'The format must include a zero-padding placeholder such as {000000}.',
    ],

    'product' => [
        'created' => 'Product created successfully.',
        'updated' => 'Product updated successfully.',
        'bulk_deleted' => 'Selected products deleted successfully.',
    ],

    'category' => [
        'created' => 'Category created successfully.',
        'updated' => 'Category updated successfully.',
        'bulk_deleted' => 'Selected categories deleted successfully.',
    ],

    'brand' => [
        'created' => 'Brand created successfully.',
        'updated' => 'Brand updated successfully.',
        'bulk_deleted' => 'Selected brands deleted successfully.',
    ],

    'unit' => [
        'created' => 'Unit created successfully.',
        'updated' => 'Unit updated successfully.',
        'bulk_deleted' => 'Selected units deleted successfully.',
    ],

    'customer' => [
        'created' => 'Customer created successfully.',
        'updated' => 'Customer updated successfully.',
        'deleted' => 'Customer deleted successfully.',
        'bulk_deleted' => 'Selected customers deleted successfully.',
    ],

    'supplier' => [
        'created' => 'Supplier created successfully.',
        'updated' => 'Supplier updated successfully.',
        'deleted' => 'Supplier deleted successfully.',
        'bulk_deleted' => 'Selected suppliers deleted successfully.',
    ],

    'currency' => [
        'created' => 'Currency added successfully.',
        'updated' => 'Currency updated successfully.',
        'deleted' => 'Currency deleted successfully.',
        'default_set' => 'Default currency updated.',
    ],

    'branding' => [
        'saved' => 'Company and branding settings saved.',
        'logo_removed' => 'Logo removed.',
    ],

    'user' => [
        'created' => 'User created successfully.',
        'updated' => 'User updated successfully.',
        'deleted' => 'User deleted successfully.',
        'bulk_deleted' => 'Selected users deleted successfully.',
    ],

    'role' => [
        'created' => 'Role created successfully.',
        'updated' => 'Role updated successfully.',
        'deleted' => 'Role deleted successfully.',
        'admin_protected' => 'The admin role cannot be deleted.',
    ],

];
