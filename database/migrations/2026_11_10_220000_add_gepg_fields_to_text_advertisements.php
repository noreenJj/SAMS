<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('text_advertisements')) return;
        $t = 'text_advertisements';

        $cols = [
            'control_number'   => fn(Blueprint $b) => $b->string('control_number', 30)->nullable()->index(),
            'gepg_bill_id'     => fn(Blueprint $b) => $b->string('gepg_bill_id', 100)->nullable(),
            'gepg_status'      => fn(Blueprint $b) => $b->string('gepg_status', 30)->nullable(),
            'gepg_generated_at'=> fn(Blueprint $b) => $b->timestamp('gepg_generated_at')->nullable(),
            'gepg_paid_at'     => fn(Blueprint $b) => $b->timestamp('gepg_paid_at')->nullable(),
            'gepg_receipt'     => fn(Blueprint $b) => $b->string('gepg_receipt', 100)->nullable(),
            'gepg_payload'     => fn(Blueprint $b) => $b->json('gepg_payload')->nullable(),
        ];

        foreach ($cols as $name => $adder) {
            if (! Schema::hasColumn($t, $name)) {
                Schema::table($t, $adder);
            }
        }
    }

    public function down(): void {}
};