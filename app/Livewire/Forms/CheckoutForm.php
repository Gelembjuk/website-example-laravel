<?php

namespace App\Livewire\Forms;

use App\Actions\Shop\CheckoutData;
use App\Enums\PaymentMethod;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * A Livewire Form object: the checkout fields and their rules in one place,
 * kept out of the component.
 */
class CheckoutForm extends Form
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    public string $postcode = '';

    public string $country = '';

    public string $notes = '';

    public string $paymentMethod = '';

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'postcode' => ['required', 'string', 'max:20'],
            'country' => ['required', Rule::in(config('shop.shipping.countries'))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'paymentMethod' => ['required', Rule::in(array_map(fn (PaymentMethod $method): string => $method->value, PaymentMethod::available()))],
        ];
    }

    public function fillFromUser(?User $user): void
    {
        $this->name = $user->name ?? '';
        $this->email = $user->email ?? '';

        $countries = (array) config('shop.shipping.countries');
        $this->country = (string) ($countries[0] ?? '');

        $methods = PaymentMethod::available();
        $this->paymentMethod = isset($methods[0]) ? $methods[0]->value : '';
    }

    public function toData(): CheckoutData
    {
        $this->validate();

        return new CheckoutData(
            name: trim($this->name),
            email: trim($this->email),
            phone: filled($this->phone) ? trim($this->phone) : null,
            address: trim($this->address),
            city: trim($this->city),
            postcode: trim($this->postcode),
            country: $this->country,
            notes: filled($this->notes) ? trim($this->notes) : null,
            paymentMethod: PaymentMethod::from($this->paymentMethod),
        );
    }
}
