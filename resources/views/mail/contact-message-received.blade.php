<x-mail::message>
# {{ __('New message from the contact form') }}

**{{ __('From') }}:** {{ $contactMessage->name }} ({{ $contactMessage->email }})

**{{ __('Subject') }}:** {{ $contactMessage->subject ?: __('(no subject)') }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

{{ __('Reply to this email to answer :name.', ['name' => $contactMessage->name]) }}
</x-mail::message>
