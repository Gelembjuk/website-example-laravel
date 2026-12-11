<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::site')]
class ContactPage extends Component
{
    public ContactForm $form;

    public bool $sent = false;

    public function send(): void
    {
        $this->form->validate();

        $key = 'contact:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, maxAttempts: 3)) {
            $this->addError('form.message', __('Too many messages. Please try again in :minutes minutes.', [
                'minutes' => (int) ceil(RateLimiter::availableIn($key) / 60),
            ]));

            return;
        }

        RateLimiter::hit($key, decaySeconds: 3600);

        // A bot filled the hidden field: pretend it worked and store nothing.
        if ($this->form->website === '') {
            $message = ContactMessage::create([
                ...$this->form->only(['name', 'email', 'subject', 'message']),
                'ip_address' => request()->ip(),
            ]);

            Mail::to((string) config('site.admin_email'))->queue(new ContactMessageReceived($message));
        }

        $this->form->reset();
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.contact-page')->title(__('Contact'));
    }
}
