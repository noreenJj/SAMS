<?php

namespace App\Mail;

use App\Models\Advertisements\TextAdvertisement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentVerifiedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public TextAdvertisement $ad) {}

    public function build()
    {
        return $this->view('emails.ads.payment-verified')
            ->subject(__('emails.payment_verified.subject'));
    }
}