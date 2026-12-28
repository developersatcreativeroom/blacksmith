<?php

return [

// Controls the <meta name="robots"> tag site-wide: true = index, follow | false = noindex, nofollow
'site_index' => filter_var(env('SITE_INDEX', true), FILTER_VALIDATE_BOOLEAN),

'address'=>[
    'email'=>'info@blacksmithengineering.com.au',
    'secondary_email'=>'admin@blacksmithengineering.com.au',
    'phone'=>'+61 452 002 880',
    'contact1'=>'+61 452 002 880, +61 468 323 326',
    'contact2'=>'+61 452 002 880',
    'contact3'=>'+61 468 323 326',
    
    'add1'=>'Unit 7, 6–8 Ryelane St, Maddington WA 6109 ',
    'add2'=>'AUSTRALIA',
    'office-time'=> '9:00AM - 6:30PM',


],

 // this array is for sending emails
    'EMAIL' => [
        'from' => 'developersatcreativeroom@gmail.com',
        'contact' => 'info@blacksmith.local',
        // 'send' => ['contactmytechregion@gmail.com', 'support@thecanadafoods.com'],
        'send' => 'info@blacksmith.local',
    ],

'social-links'=>[
    'facebook'=>'#',
    'twitter'=>'',
    'linkedin'=>'',
    'contact'=>'tel:+61452002880',
    'address'=>'https://www.google.com/maps/search/?api=1&query=Unit+7%2C+6-8+Ryelane+St%2C+Maddington+WA+6109%2C+Australia',
    'email'=>'mailto:info@blacksmithengineering.com.au',
    'instagram'=>'#',
    'youtube'=>'#',
],




    'SITEMAP_PAGES' => [
        'home' => 'Home',
        'about' => 'About Us',
        'capabilities' => 'Capabilities',
        'products' => 'Our Products',
        'categories' => 'Categories',
        // 'gallery' => 'Gallery',
        // 'videos' => 'Videos',
        'blogs' => 'Blogs',
        'events' => 'Events',
        'careers' => 'Careers',
        'enquiries' => 'Enquiries',
        // 'catalogue-library' => 'Catalogue Library',
        // 'catalogues.view' => 'Catalogue Viewer',
        'sitemap' => 'Sitemap',
    ],

    'ADMIN_PAGE_RECORDS' => 15,
    'FRONT_PAGE_RECORDS' => 12,

    // Font Awesome icon per product category slug, used on product pages.
    'PRODUCT_ICONS' => [
        'transport-frames-and-skids' => 'fa-truck-moving',
        'industrial-storage-and-handling' => 'fa-pallet',
        'engineered-access-systems' => 'fa-hard-hat',
        'industrial-workbenches-and-tooling-trollies' => 'fa-toolbox',
        'lifting-and-material-handling' => 'fa-hand-holding-box',
    ],



];
