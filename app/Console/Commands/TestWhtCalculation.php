<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SAC\WhtCalculator;

class TestWhtCalculation extends Command
{
    protected $signature = 'test:wht {amount} {--client-type=} {--client-category=}';
    protected $description = 'Test WHT calculation';

    public function handle()
    {
        $amount = (float) $this->argument('amount');
        $clientType = $this->option('client-type');
        $clientCategory = $this->option('client-category');

        $calculator = new WhtCalculator();
        $result = $calculator->calculate($amount, $clientType, $clientCategory);

        $this->info('===== WHT CALCULATION =====');
        $this->line('Gross Amount: ' . number_format($amount, 2) . ' TZS');
        $this->line('Client Type: ' . ($clientType ?? 'N/A'));
        $this->line('Client Category: ' . ($clientCategory ?? 'N/A'));
        $this->line('');

        if ($result['wht_applicable']) {
            $this->info('WHT Applicable: YES');
            $this->line('WHT Rate: ' . number_format($result['wht_rate'], 2) . '%');
            $this->line('WHT Amount: ' . number_format($result['wht_amount'], 2) . ' TZS');
            $this->line('Net Payable: ' . number_format($result['net_payable'], 2) . ' TZS');
            $this->line('Rule: ' . $result['rule']->name);
        } else {
            $this->warn('WHT Applicable: NO');
            $this->line('Net Payable: ' . number_format($result['net_payable'], 2) . ' TZS');
        }

        return 0;
    }
}