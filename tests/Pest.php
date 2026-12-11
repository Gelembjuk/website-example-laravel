<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test case
|--------------------------------------------------------------------------
|
| Feature tests run against a fresh in-memory SQLite database each time
| (RefreshDatabase). Settings that tests depend on are fixed in phpunit.xml,
| so a developer's own .env cannot change the results.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function admin(): User
{
    return User::factory()->admin()->create();
}
