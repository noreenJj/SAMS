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

        if (! Schema::hasColumn($t, 'payment_proof')) {
            Schema::table($t, fn(Blueprint $b) => $b->string('payment_proof')->nullable());
        }
        if (! Schema::hasColumn($t, 'payment_proof_uploaded_at')) {
            Schema::table($t, fn(Blueprint $b) => $b->timestamp('payment_proof_uploaded_at')->nullable());
        }
        if (! Schema::hasColumn($t, 'company_name')) {
            Schema::table($t, fn(Blueprint $b) => $b->string('company_name')->nullable());
        }
    }

    public function down(): void {}
};