<?php

//Sandbox
// defined('business') or define('business', 'sb-uefcv23946367@business.example.com');

//Live
// defined('PAYPAL_LIVE_BUSINESS_EMAIL') or define('PAYPAL_LIVE_BUSINESS_EMAIL', '');
// defined('PAYPAL_CURRENCY') or define('PAYPAL_CURRENCY', 'USD');

$SYSTEM_VERSION = "2.1.0";
return [
    'RESPONSE_CODE'         => [
        'LOGIN_SUCCESS'     => 100,
        'VALIDATION_ERROR'  => 102,
        'EXCEPTION_ERROR'   => 103,
        'SUCCESS'           => 200,
    ],
    'CACHE'            => [
        'LANGUAGE' => 'languages',
        'SETTINGS' => 'settings'
    ],
    'DEFAULT_SETTINGS' => [
        ['name' => 'currency_symbol',   'value' => '﷼', 'type' => 'string'],
        ['name' => 'force_update',      'value' => '0', 'type' => 'string'],
        ['name' => 'number_with_suffix','value' => '0', 'type' => 'string'],
        ['name' => 'maintenance_mode',  'value' => '0', 'type' => 'string'],

        ['name' => 'privacy_policy',    'value' => '', 'type' => 'string'],
        ['name' => 'terms_conditions',  'value' => '', 'type' => 'string'],
        ['name' => 'about_us',          'value' => '', 'type' => 'string'],

        ['name' => 'company_tel1',      'value' => '', 'type' => 'string'],
        ['name' => 'company_tel2',      'value' => '', 'type' => 'string'],
        ['name' => 'contact_us',        'value' => '', 'type' => 'string'],
        ['name' => 'company_email',     'value' => '', 'type' => 'string'],
        ['name' => 'system_version',    'value' => $SYSTEM_VERSION, 'type' => 'string'],
        ['name' => 'company_name',      'value' => '', 'type' => 'string'],
        
        ['name' => 'company_logo',      'value' => '', 'type' => 'file'],
        ['name' => 'favicon_icon',      'value' => '', 'type' => 'file'],
        ['name' => 'login_image',       'value' => '', 'type' => 'file'],
        
        ['name' => 'placeholder_image', 'value' => '', 'type' => 'file'],
        ['name' => 'header_logo',       'value' => '', 'type' => 'file'],
        ['name' => 'footer_logo',       'value' => '', 'type' => 'file'],
        
        ['name' => 'web_theme_color',   'value' => '#00b2ca', 'type' => 'string'],
        ['name' => 'company_address',   'value' => '', 'type' => 'string'],
        
        ['name' => 'default_latitude',      'value' => '25.00', 'type' => 'string'],
        ['name' => 'default_longitude',     'value' => '45.00', 'type' => 'string'],
        
        ['name' => 'pinterest_link',    'value' => '', 'type' => 'string'],
        ['name' => 'linkedin_link',     'value' => '', 'type' => 'string'],
        ['name' => 'facebook_link',     'value' => '', 'type' => 'string'],
        ['name' => 'x_link',            'value' => '', 'type' => 'string'],
        ['name' => 'instagram_link',    'value' => '', 'type' => 'string'],
        
        ['name' => 'firebase_project_id',   'value' => 'almuhia-app', 'type' => 'string'],
        ['name' => 'default_language',      'value' => 'ar', 'type' => 'string'],
        ['name' => 'ios_version',           'value' => '1.0.0', 'type' => 'string'],
        ['name' => 'android_version',       'value' => '1.0.0', 'type' => 'string'],
        ['name' => 'app_store_link',        'value' => '', 'type' => 'string'],
        ['name' => 'play_store_link',       'value' => '', 'type' => 'string'],
        ['name' => 'service_file',          'value' => 'settings/service_file.json', 'type' => 'file'],
        ['name' => 'file_manager',          'value' => 'public', 'type' => 'string'],

        ['name' => 'banner_ad_id_android',          'value' => '', 'type' => 'string'],
        ['name' => 'banner_ad_id_ios',              'value' => '', 'type' => 'string'],
        ['name' => 'banner_ad_status',              'value' => '', 'type' => 'string'],
        ['name' => 'interstitial_ad_id_ios',        'value' => '', 'type' => 'string'],
        ['name' => 'interstitial_ad_id_android',    'value' => '', 'type' => 'string'],
        ['name' => 'interstitial_ad_status',        'value' => '', 'type' => 'string'],        

        ['name' => 'place_api_key', 'value' => "", 'type' => 'string'],
        ['name' => 'google_map_iframe_link',
            'value' => '',
            'type' => 'string'
        ],
    ]
];
