<?php

use App\Livewire\ContactPage;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

test('a visitor can send a message', function () {
    Mail::fake();

    Livewire::test(ContactPage::class)
        ->set('form.name', 'Ada')
        ->set('form.email', 'ada@example.com')
        ->set('form.message', 'Do you ship to Ukraine?')
        ->call('send')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    expect(ContactMessage::sole())->email->toBe('ada@example.com');
    Mail::assertQueued(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('owner@example.com') && $mail->hasReplyTo('ada@example.com'));
});

test('the form is validated', function () {
    Livewire::test(ContactPage::class)
        ->set('form.email', 'nope')
        ->set('form.message', 'short')
        ->call('send')
        ->assertHasErrors(['form.name' => 'required', 'form.email' => 'email', 'form.message' => 'min']);
});

test('a bot that fills the honeypot is silently ignored', function () {
    Mail::fake();

    Livewire::test(ContactPage::class)
        ->set('form.name', 'Bot')
        ->set('form.email', 'bot@example.com')
        ->set('form.message', 'Buy cheap things now!!!')
        ->set('form.website', 'https://spam.example')
        ->call('send')
        ->assertSet('sent', true);

    expect(ContactMessage::count())->toBe(0);
    Mail::assertNothingQueued();
});

test('a visitor can send only a few messages an hour', function () {
    Mail::fake();

    foreach (range(1, 4) as $attempt) {
        $component = Livewire::test(ContactPage::class)
            ->set('form.name', 'Ada')
            ->set('form.email', 'ada@example.com')
            ->set('form.message', "Message number {$attempt}")
            ->call('send');
    }

    $component->assertHasErrors('form.message');
    expect(ContactMessage::count())->toBe(3);
});
