<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class DemoPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About us',
                'slug' => 'about',
                'show_in_menu' => true,
                'show_in_footer' => true,
                'body' => <<<'MD'
                We are a small studio that makes things by hand and writes about how they are made.

                This page is a **static page**: it is written in the admin panel (Content → Pages) in Markdown,
                and it appears at its own address, here `/about`. Pages can be shown in the main menu,
                in the footer, both or neither.

                ## What you can put here

                - Who you are and what you do
                - Opening hours and where to find you
                - Anything that does not change often
                MD,
            ],
            [
                'title' => 'Delivery and returns',
                'slug' => 'delivery',
                'show_in_footer' => true,
                'body' => <<<'MD'
                ## Delivery

                Orders ship within two working days. Delivery costs a flat fee, and it is free above the
                amount shown in the cart.

                ## Returns

                You can return anything within 14 days of delivery. Write to us through the contact form
                with your order number.
                MD,
            ],
            [
                'title' => 'Privacy policy',
                'slug' => 'privacy',
                'show_in_footer' => true,
                'body' => <<<'MD'
                *Replace this text with your own privacy policy before the site goes live.*

                ## What we store

                - Your account: name, email and password (hashed).
                - Your orders: what you bought and where it was delivered.
                - Messages you send through the contact form. Read messages are deleted after a year.

                We use a session cookie to keep you signed in and to remember your cart. We do not use
                tracking or advertising cookies.
                MD,
            ],
            [
                'title' => 'Terms and conditions',
                'slug' => 'terms',
                'show_in_footer' => true,
                'body' => '*Replace this text with your own terms and conditions before the site goes live.*',
            ],
        ];

        foreach ($pages as $index => $page) {
            Page::create([
                'is_published' => true,
                'sort_order' => $index,
                'show_in_menu' => false,
                'show_in_footer' => false,
                'meta_description' => null,
                ...$page,
            ]);
        }
    }
}
