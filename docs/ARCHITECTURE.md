# How the code is organised, and why

## The request paths

```
Visitor ──> routes/web.php ──┬─> Controller ──> Blade view            pages that are only read
                             │     (Blog, Page, Product page, Sitemap)  (fast, cacheable, simple)
                             └─> Livewire component ──> Blade view   pages that react
                                   (Shop list, Cart, Checkout, Contact)

Admin ──> /admin (Filament) ──> Resources (app/Filament/Resources)    same models, same policies

Both sides ──> Actions (app/Actions) ──> Models ──> MySQL
                     │
                     └─> Events ──> queued Listeners ──> Mail         (sent by the scheduler's
                                                                       queue worker every minute)
```

## Folders

| Path | What is there |
|---|---|
| `app/Actions/Shop` | `PlaceOrder`, `MarkOrderPaid`: business operations with one `handle()` method, used by the site, the admin panel and Stripe's webhook alike |
| `app/Services/Cart` | The session cart. Stores only ids and quantities; prices always from the database |
| `app/Services/Payments` | `StripeCheckout`: Stripe's REST API through Laravel's HTTP client, plus webhook signature checking |
| `app/Http/Controllers` | Read-only public pages, the sitemap, robots.txt, the Stripe webhook, the deploy hook |
| `app/Livewire` | Interactive pages and widgets; `Forms/` holds their fields and validation rules |
| `app/Filament` | The admin panel: resources, dashboard widgets, shared form helpers |
| `app/Models` | Eloquent models; `Concerns/HasSlug` for URL slugs |
| `app/Enums` | Order status, payment status, payment method (with labels and colours for the admin) |
| `app/Policies` | Who may see what; used by the site and by Filament |
| `app/Mail`, `resources/views/mail` | Markdown emails |
| `config/site.php`, `config/shop.php` | Everything specific to this site: name, modules, shop rules |
| `resources/views/layouts/site.blade.php` | The public layout with SEO tags |
| `resources/views/components/site` | Header, footer, cards, price, page header... |
| `resources/views/layouts/app*` | The signed-in account area (from the Laravel starter kit) |
| `routes/web.php`, `routes/blog.php`, `routes/shop.php` | Public routes; the `{page}` catch-all is last |
| `routes/console.php` | The schedule: queue worker every minute, daily clean-ups |
| `deploy/` | Build and deploy scripts for shared hosting |
| `.ai/` | Instructions and skills for AI agents (Laravel Boost turns them into `CLAUDE.md`, `AGENTS.md`, `.claude/skills`; `app:sync-skills` keeps the skill folders real copies, not symlinks, so they survive a Windows checkout) |

## Modules and their files

Switch a module off with `SITE_MODULE_<NAME>=false`. To delete one completely, remove these
files, then the lines that mention it in the shared files, then run `composer test`.

**Blog**: `app/Models/{Post,Category}.php`, `app/Http/Controllers/Blog/`,
`app/Filament/Resources/{Posts,Categories}/`, `routes/blog.php`, `resources/views/blog/`,
`resources/views/components/site/post-card.blade.php`, the posts and categories migrations,
factories and `DemoBlogSeeder`, `tests/Feature/Blog/`. Shared mentions: `home.blade.php`,
`HomeController`, `SitemapController`, `StatsOverview`, `layouts/site.blade.php` (RSS link),
`components/site/header.blade.php`, `components/site/footer.blade.php`, `routes/web.php`,
`config/site.php`.

**Shop**: `app/Models/{Product,ProductCategory,Order,OrderItem}.php`, `app/Enums/`,
`app/Actions/Shop/`, `app/Services/`, `app/Events/`, `app/Listeners/`, `app/Mail/{Order*,NewOrder*,Payment*}.php`,
`app/Exceptions/OutOfStockException.php`, `app/Policies/OrderPolicy.php`,
`app/Http/Controllers/{Shop,Account}/`, `app/Livewire/Shop/`, `app/Livewire/Forms/CheckoutForm.php`,
`app/Filament/Resources/{Products,ProductCategories,Orders}/`, `app/Filament/Widgets/LatestOrders.php`,
`app/Filament/Support/MoneyInput.php`, `app/Support/Money.php`, `config/shop.php`, `routes/shop.php`,
`resources/views/{shop,account}/`, `resources/views/livewire/shop/`, `resources/views/mail/{order*,new-order*,payment*,partials}`,
`resources/views/components/site/{product-card,price,order-summary}.blade.php`, the product, order
migrations, factories, `DemoShopSeeder`, `tests/Feature/Shop/`, `tests/Feature/Admin/ManageOrdersTest.php`.
Shared mentions: `User::orders()`, `home.blade.php`, `HomeController`, `SitemapController`,
`StatsOverview`, header (cart icon), `layouts/app/sidebar.blade.php`, `dashboard.blade.php`,
`routes/web.php`, `bootstrap/app.php` (webhook CSRF exception), `config/services.php` (stripe).

**Contact form**: `app/Livewire/ContactPage.php`, `app/Livewire/Forms/ContactForm.php`,
`app/Models/ContactMessage.php`, `app/Mail/ContactMessageReceived.php`,
`app/Filament/Resources/ContactMessages/`, `resources/views/livewire/contact-page.blade.php`,
`resources/views/mail/contact-message-received.blade.php`, its migration and factory,
`tests/Feature/Site/ContactTest.php`. Shared mentions: header, footer, `routes/web.php`,
`SitemapController`, `StatsOverview`.

## Decisions worth knowing

- **Livewire, not React or Vue.** The pages are server-rendered HTML (good for search engines
  without a Node.js server), the admin panel is Livewire too, and the whole project is one
  language. Class components (not single-file ones), because PHPStan checks them and their file
  names travel safely over FTP.
- **Read-only pages are plain controllers.** Livewire only where the page reacts.
- **Money in integer cents.** Floats cannot hold 0.10 exactly.
- **Markdown, not a rich-text editor.** Stored as plain text, rendered with raw HTML stripped:
  safe even if an admin account is misused.
- **No Filament login page.** Admins sign in through the site's login, so two-factor login and
  passkeys protect the admin panel too.
- **Stripe without its SDK.** A few REST calls through Laravel's HTTP client: no extra package,
  easy to fake in tests. The webhook, not the redirect back, marks an order paid.
- **Queue through the scheduler.** Shared hosting cannot keep a worker running; cron starts one
  every minute that stops when the queue is empty.
- **Strict models in development.** Lazy loading, unknown attributes and mass-assigning
  non-fillable attributes throw outside production, so N+1 queries and typos show up at once.
- **PHP 8.4 as the floor**, pinned in `composer.json` (`config.platform.php`), so the lock file
  never pulls in a package that needs a newer PHP than common hosting offers.
