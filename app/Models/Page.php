<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * A static page (About, Privacy, Terms...) edited in the admin panel and
 * served at /{slug}.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $body Markdown
 * @property string|null $meta_description
 * @property bool $is_published
 * @property bool $show_in_menu
 * @property bool $show_in_footer
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'slug', 'body', 'meta_description', 'is_published', 'show_in_menu', 'show_in_footer', 'sort_order'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasSlug;

    /**
     * Defaults matching the database, so a model that was just created has them too.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => false,
        'show_in_menu' => false,
        'show_in_footer' => false,
        'sort_order' => 0,
    ];

    public const string NAVIGATION_CACHE_KEY = 'pages.navigation';

    /**
     * Pages live at /{slug}, so a page may not take an address that another
     * part of the site already uses.
     *
     * @var list<string>
     */
    public const array RESERVED_SLUGS = [
        'admin', 'blog', 'shop', 'cart', 'checkout', 'contact', 'account', 'dashboard', 'settings',
        'login', 'logout', 'register', 'forgot-password', 'reset-password', 'two-factor-challenge',
        'user', 'email', 'sitemap', 'robots', 'up', 'storage', 'livewire', 'stripe', 'deploy',
    ];

    protected static function booted(): void
    {
        // The menus are cached; any change to a page rebuilds them.
        static::saved(fn () => Cache::forget(self::NAVIGATION_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::NAVIGATION_CACHE_KEY));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_menu' => 'boolean',
            'show_in_footer' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Published pages for the header and footer menus, cached until a page changes.
     *
     * The cache holds a plain array: Laravel does not unserialize objects from
     * the cache unless they are allowed in config/cache.php (`serializable_classes`).
     *
     * @return Collection<int, array{title: string, slug: string, menu: bool, footer: bool}>
     */
    public static function navigation(): Collection
    {
        return collect(Cache::rememberForever(self::NAVIGATION_CACHE_KEY, fn (): array => self::query()
            ->published()
            ->where(fn (Builder $query) => $query->where('show_in_menu', true)->orWhere('show_in_footer', true))
            ->orderBy('sort_order')
            ->get(['title', 'slug', 'show_in_menu', 'show_in_footer'])
            ->map(fn (self $page): array => [
                'title' => $page->title,
                'slug' => $page->slug,
                'menu' => $page->show_in_menu,
                'footer' => $page->show_in_footer,
            ])
            ->all()));
    }

    public function bodyHtml(): string
    {
        return Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }
}
