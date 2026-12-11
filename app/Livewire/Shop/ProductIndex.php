<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * The catalogue: search, category filter and sorting, all kept in the URL
 * (#[Url]) so a filtered list can be bookmarked, shared and indexed.
 */
#[Layout('layouts::site')]
class ProductIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'category', 'sort'], true)) {
            $this->resetPage();
        }
    }

    /**
     * @return Collection<int, ProductCategory>
     */
    #[Computed(persist: true)]
    public function categories(): Collection
    {
        return ProductCategory::query()
            ->whereHas('products', fn ($query) => $query->active())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return LengthAwarePaginator<int, Product>
     */
    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::query()
            ->active()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('description', 'like', '%'.$this->search.'%')))
            ->when($this->category !== '', fn ($query) => $query->whereHas('category', fn ($query) => $query->where('slug', $this->category)))
            ->when($this->sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($this->sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($this->sort === 'name', fn ($query) => $query->orderBy('name'))
            ->latest('id')
            ->paginate(config('site.per_page.products'));
    }

    public function render(): View
    {
        return view('livewire.shop.product-index')->title(__('Shop'));
    }
}
