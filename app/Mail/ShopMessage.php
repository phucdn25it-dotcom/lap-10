<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ShopMessage extends Mailable
{
    public function __construct(private string $heading, public string $bodyText) {}

    public function build(): self
    {
        return $this->subject($this->heading)->text('emails.shop-message');
    }
}
