<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $news = Category::create(['name' => 'News', 'description' => 'What is new on the site.']);
        $guides = Category::create(['name' => 'Guides', 'description' => 'How the parts of this site work.']);

        $posts = [
            [$news, 'Welcome to the new site', 30, <<<'MD'
            This site is built from a **Laravel reference template**: a blog, a shop, static pages,
            a contact form and an admin panel, made the way the Laravel community recommends today.

            Everything you see here - posts, products, pages - is demo content. Sign in to the admin
            panel at `/admin` (admin@example.com / password) and change it.

            ## What is inside

            - **Blog** with categories, drafts, scheduled posts and an RSS feed
            - **Shop** with a cart, checkout, bank transfer or card payments (Stripe), and order emails
            - **Pages** like About or Privacy, edited in the admin panel
            - **Contact form** with spam protection
            - **Accounts** with email verification, two-factor login and passkeys
            MD],
            [$guides, 'Writing posts in Markdown', 20, <<<'MD'
            Posts and pages are written in [Markdown](https://commonmark.org/help/), a simple way to
            format text:

            - `## Heading` makes a heading
            - `**bold**` makes **bold** text, `*italic*` makes *italic*
            - a line starting with `-` is a list item
            - `[text](https://example.com)` is a link

            > Raw HTML typed into a post is removed when the page is shown. That keeps the site safe
            > even if someone's admin account is used to paste a script.

            A post with no publish date is a **draft**. A post with a date in the future is
            **scheduled**: it appears by itself when the time comes.
            MD],
            [$guides, 'How the shop works', 12, <<<'MD'
            Add products in the admin panel under **Shop → Products**: a name, a price, the stock and a
            picture. A product that is not "on sale" is hidden from the shop.

            ## An order, step by step

            1. The customer fills the cart and goes to the checkout.
            2. The prices are taken from the database again and the stock is reserved - two customers
               can never buy the last item twice.
            3. The customer gets a confirmation email, and you get a "new order" email.
            4. With **bank transfer**, you mark the order as paid in the admin panel when the money
               arrives. With **card payment (Stripe)**, Stripe tells the site and the order is marked
               as paid by itself.
            5. You move the order through *Processing → Shipped → Completed*.
            MD],
            [$guides, 'Putting the site online', 5, <<<'MD'
            The site runs on ordinary PHP + MySQL hosting - the kind most hosting companies sell for
            a few euros a month. You do not need a server of your own.

            The repository has a step-by-step guide in `docs/DEPLOY.md`, and scripts in `deploy/`
            that build the site and upload it, by SSH or by FTP.

            One thing the hosting must have: a **cron job** that runs every minute. It sends the
            emails and does the daily clean-up.
            MD],
        ];

        foreach ($posts as [$category, $title, $daysAgo, $body]) {
            Post::create([
                'author_id' => $author->id,
                'category_id' => $category->id,
                'title' => $title,
                'body' => $body,
                'published_at' => now()->subDays($daysAgo),
            ]);
        }

        // Filler, so the list has pages to flip through.
        Post::factory(8)->for($author, 'author')->for($news)->create();

        Post::create([
            'author_id' => $author->id,
            'category_id' => $news->id,
            'title' => 'A draft nobody sees yet',
            'body' => 'Drafts are visible only to administrators.',
            'published_at' => null,
        ]);
    }
}
