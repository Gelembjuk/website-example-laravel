<?php

/*
|--------------------------------------------------------------------------
| Site settings
|--------------------------------------------------------------------------
|
| Everything that makes this site "this site" and not the template lives
| here: its name, contact details and which modules are switched on. A
| switched-off module answers 404, disappears from the menus, the sitemap
| and the admin panel, but its code stays, so it can be switched back on.
|
*/

return [

    'tagline' => env('SITE_TAGLINE', 'A small site built with Laravel'),

    'description' => env('SITE_DESCRIPTION', 'Blog, shop and pages - a Laravel reference site.'),

    // Where contact-form messages and new-order notifications are sent.
    'admin_email' => env('SITE_ADMIN_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com')),

    'modules' => [
        'blog' => (bool) env('SITE_MODULE_BLOG', true),
        'shop' => (bool) env('SITE_MODULE_SHOP', true),
        'contact' => (bool) env('SITE_MODULE_CONTACT', true),
    ],

    // See docs/DEPLOY.md: only for hosting without SSH. Empty = the hook is off.
    'deploy_hook_token' => env('DEPLOY_HOOK_TOKEN'),

    'per_page' => [
        'posts' => 9,
        'products' => 12,
    ],

];
