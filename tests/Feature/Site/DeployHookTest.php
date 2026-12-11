<?php

use Illuminate\Support\Facades\Artisan;

test('the deploy hook is off without a token', function () {
    $this->post(route('deploy.hook'))->assertNotFound();
});

test('the deploy hook is off with a short token', function () {
    config(['site.deploy_hook_token' => 'short']);

    $this->post(route('deploy.hook'), [], ['X-Deploy-Token' => 'short'])->assertNotFound();
});

test('the deploy hook refuses a wrong token', function () {
    config(['site.deploy_hook_token' => str_repeat('a', 40)]);

    $this->post(route('deploy.hook'), [], ['X-Deploy-Token' => str_repeat('b', 40)])->assertForbidden();
});

test('the deploy hook runs the after-deploy commands', function () {
    config(['site.deploy_hook_token' => str_repeat('a', 40)]);
    // Do not really cache config during the test run.
    Artisan::partialMock()->shouldReceive('call')->times(5)->andReturn(0);
    Artisan::shouldReceive('output')->andReturn('');

    $this->post(route('deploy.hook'), [], ['X-Deploy-Token' => str_repeat('a', 40)])
        ->assertOk()
        ->assertSee('migrate');
});
