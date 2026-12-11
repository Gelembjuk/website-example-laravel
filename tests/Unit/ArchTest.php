<?php

/*
| Architecture rules, checked on every test run. They keep the code base
| shaped the same way as it grows.
*/

arch()->preset()->php();

arch()->preset()->security()->ignoring([
    // Order numbers and generated passwords use Str::random(), which is cryptographically secure.
    'App\Models\Order',
]);

arch('no debugging calls are left in the code')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->not->toBeUsed();

arch('models are only Eloquent models')
    ->expect('App\Models')
    ->classes()
    ->toExtend('Illuminate\Database\Eloquent\Model');

arch('enums are backed or plain enums')
    ->expect('App\Enums')
    ->toBeEnums();

arch('controllers do not reach into the request superglobals')
    ->expect('App\Http\Controllers')
    ->not->toUse(['$_GET', '$_POST', '$_REQUEST']);

arch('actions are small classes with a handle method')
    ->expect('App\Actions')
    ->classes()
    ->toHaveMethod('handle')
    ->ignoring('App\Actions\Shop\CheckoutData')
    ->ignoring('App\Actions\Fortify');

arch('env() is only called in config files')
    ->expect('env')
    ->toOnlyBeUsedIn('config');
