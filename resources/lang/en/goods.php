<?php

return [
    'labels' => [
        'Goods' => 'Product',
        'goods' => 'Product',
    ],
    'fields' => [
        'actual_price' => 'Actual Price',
        'group_id' => 'Category',
        'api_hook' => 'Callback Event',
        'buy_prompt' => 'Purchase Prompt',
        'description' => 'Product Description',
        'gd_name' => 'Product Name',
        'gd_description' => 'Product Description',
        'gd_keywords' => 'Product Keywords',
        'in_stock' => 'Stock',
        'ord' => 'Sort Weight',
        'other_ipu_cnf' => 'Other Input Configuration',
        'picture' => 'Product Image',
        'retail_price' => 'Retail Price',
        'sales_volume' => 'Sales Volume',
        'type' => 'Product Type',
        'buy_limit_num' => 'Limit Maximum Purchase Quantity',
        'wholesale_price_cnf' => 'Wholesale Price Configuration',
        'automatic_delivery' => 'Automatic Delivery',
        'manual_processing' => 'Manual Processing',
        'is_open' => 'On Sale',
        'coupon_id' => 'Available Coupons'
    ],
    'options' => [
    ],
    'helps' => [
        'retail_price' => 'Optional, mainly for display',
        'picture' => 'Optional, will use default image',
        'in_stock' => 'When product type is "Manual Processing", manually filled stock quantity will take effect. For "Automatic Delivery" products, the system will automatically recognize stock quantity',
        'buy_limit_num' => 'Prevent malicious stock brushing, 0 means no limit on maximum purchase quantity per order',
        'other_ipu_cnf' => 'Format: [unique identifier (English)=input field name=required], e.g., qq_account=QQ Account=true means a [QQ Account] input field will be added to the product detail page, customers can input [QQ Account], true means required, false means optional. (One per line)',
        'wholesale_price_cnf' => 'e.g., 5=3 means when customers buy 5 or more, each item costs 3 yuan. One per line',

    ]
];
