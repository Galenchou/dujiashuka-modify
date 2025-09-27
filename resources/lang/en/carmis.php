<?php

return [
    'labels' => [
        'Carmis' => 'Card Code',
        'carmis' => 'Card Code',
    ],
    'fields' => [
        'goods_id' => 'Product',
        'status' => 'Status',
        'carmi' => 'Card Code Content',
        'status_unsold' => 'Unsold',
        'status_sold' => 'Sold',
        'is_loop' => 'Loop Card Code',
        'yes'=>'Yes',
        'import_carmis' => 'Import Card Codes',
        'carmis_list' => 'Card Code List',
        'carmis_txt' => 'Card Code Text',
        'are_you_import_sure' => 'Are you sure to import card codes?',
        'remove_duplication' => 'Remove Duplicates',
    ],
    'options' => [
    ],
    'helps' => [
        'carmis_list' => 'One per line, separated by line breaks. Do not import card codes with excessive single text length as it may cause memory overflow. If card codes are too large, consider changing the product to manual processing'
    ],
    'rule_messages' => [
        'carmis_list_and_carmis_txt_can_not_be_empty' => 'Please fill in the card codes to import or select the card code file to upload',
        'import_carmis_success' => 'Card codes imported successfully!'
    ]
];
