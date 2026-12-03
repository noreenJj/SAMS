<?php

namespace App\Mail;

use App\Models\Advertisements\TextAdvertisement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdRejectedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public TextAdvertisement $ad) {}

    public function build()
    {
        return $this->view('emails.ads.rejected')
            ->subject(__('emails.ad_rejected.subject'));
    }
}