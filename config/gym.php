<?php

return [
    'name' => env('GYM_NAME', 'Gym Management'),
    'currency' => env('GYM_CURRENCY', 'PKR'),
    'currency_symbol' => env('GYM_CURRENCY_SYMBOL', 'Rs'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Karachi'),
    'pagination' => (int) env('GYM_PAGINATION', 15),
    'invoice_prefix' => env('GYM_INVOICE_PREFIX', 'INV'),
    'member_prefix' => env('GYM_MEMBER_PREFIX', 'GYM'),
    'trainer_prefix' => env('GYM_TRAINER_PREFIX', 'TRN'),
    'tax_percentage' => (float) env('GYM_TAX_PERCENTAGE', 0),
];
