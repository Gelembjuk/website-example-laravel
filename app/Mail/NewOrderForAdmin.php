<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderForAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('New order :number (:total)', ['number' => $this->order->number, 'total' => $this->order->money($this->order->total)]),
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.new-order-for-admin');
    }
}
