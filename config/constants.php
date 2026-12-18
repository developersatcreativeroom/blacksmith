<?php

return [

// Controls the <meta name="robots"> tag site-wide: true = index, follow | false = noindex, nofollow
'site_index' => filter_var(env('SITE_INDEX', true), FILTER_VALIDATE_BOOLEAN),

'address'=>[
    'email'=>'info@blacksmith.local',
    'phone'=>'0091-181-2601510',
    'contact1'=>'+91-98155-24499, +91-98785-99020',
    'contact2'=>'+91 98785-99020',
    'contact3'=>'+91-98155-24499',
    
    'add1'=>'7A, Bulandpur Road, Gadaipur, Jalandhar, Punjab 144012 ',
    'add2'=>'PUNJAB INDIA',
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
    'contact'=>'tel:+919878599020',
    'address'=>'https://maps.app.goo.gl/qNZLvPTJ4TM33uNu6',
    'email'=>'mailto:info@blacksmith.local',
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
