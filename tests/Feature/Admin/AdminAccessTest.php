<?php

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\ProductCategories\ProductCategoryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\MassAssignmentException;

test('guests are sent to the site login page', function () {
    $this->get('/admin')->assertRedirect(route('login'));
});

test('customers cannot open the admin panel', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

test('an admin with an unverified email cannot open the admin panel', function () {
    $this->actingAs(User::factory()->admin()->unverified()->create())->get('/admin')->assertForbidden();
});

test('administrators can open the dashboard', function () {
    $this->actingAs(admin())->get('/admin')->assertOk();
});

test('every admin list page renders', function (string $resource) {
    DatabaseSeeder::class; // demo data makes the pages render real rows
    $this->seed(DatabaseSeeder::class);

    $this->actingAs(User::query()->where('email', 'admin@example.com')->sole())
        ->get($resource::getUrl('index'))
        ->assertOk();
})->with([
    PageResource::class,
    PostResource::class,
    CategoryResource::class,
    ProductResource::class,
    ProductCategoryResource::class,
    OrderResource::class,
    ContactMessageResource::class,
    UserResource::class,
]);

test('every admin create page renders', function (string $resource) {
    $this->actingAs(admin())->get($resource::getUrl('create'))->assertOk();
})->with([
    PageResource::class,
    PostResource::class,
    ProductResource::class,
]);

test('is_admin cannot be mass assigned', function () {
    $user = User::factory()->create();

    $user->fill(['is_admin' => true]);
})->throws(MassAssignmentException::class);
