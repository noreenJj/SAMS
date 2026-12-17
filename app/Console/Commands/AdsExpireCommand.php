<?php

namespace App\Console\Commands;

use App\Mail\AdExpiredMail;
use App\Models\Advertisements\TextAdvertisement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdsExpireCommand extends Command
{
    protected $signature = 'ads:expire {--dry-run : Show what would be expired}';
    protected $description = 'Expire approved ads that have passed their ends_at date';

    public function handle(): int
    {
        $this->info('=== Ads Expire ===');
        $this->info('Started at: ' . now()->toDateTimeString());

        $query = TextAdvertisement::where('status', 1)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now());

        $count = $query->count();

        if ($this->option('dry-run')) {
            $this->warn("DRY RUN: $count ads would be expired.");
            return self::SUCCESS;
        }

        if ($count === 0) {
            $this->info('No ads to expire.');
            return self::SUCCESS;
        }

        $ads = $query->get();
        $expired = 0;
        $emailsSent = 0;

        foreach ($ads as $ad) {
            try {
                $ad->status = 0;
                $ad->expired_at = now();
                $ad->save();
                $expired++;

                if ($ad->contact_email) {
                    try {
                        Mail::to($ad->contact_email)->locale(config('app.locale', 'en'))->queue(new AdExpiredMail($ad));
                        $emailsSent++;
                    } catch (\Throwable $e) {
                        Log::warning('Failed to queue expiry email', [
                            'ad_id' => $ad->advertisement_id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                $this->line("  ✓ Expired: {$ad->advertisement_id} — {$ad->advertisement_title}");
            } catch (\Throwable $e) {
                $this->error("  ✗ Error on {$ad->advertisement_id}: {$e->getMessage()}");
                Log::error('Ad expiry error', [
                    'ad_id' => $ad->advertisement_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->line('');
        $this->info("Expired: $expired");
        $this->info("Emails queued: $emailsSent");
        $this->info('Finished at: ' . now()->toDateTimeString());

        return self::SUCCESS;
    }
}