<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('text_advertisements')) {
            return;
        }

        $t = 'text_advertisements';
        $add = [];

        if (! Schema::hasColumn($t, 'company_id'))          $add[] = 'company_id';
        if (! Schema::hasColumn($t, 'user_id'))             $add[] = 'user_id';
        if (! Schema::hasColumn($t, 'package_type'))        $add[] = 'package_type';
        if (! Schema::hasColumn($t, 'amount_paid'))         $add[] = 'amount_paid';
        if (! Schema::hasColumn($t, 'payment_status'))      $add[] = 'payment_status';
        if (! Schema::hasColumn($t, 'payment_reference'))   $add[] = 'payment_reference';
        if (! Schema::hasColumn($t, 'paid_at'))             $add[] = 'paid_at';
        if (! Schema::hasColumn($t, 'approved_by'))         $add[] = 'approved_by';
        if (! Schema::hasColumn($t, 'approved_at'))         $add[] = 'approved_at';
        if (! Schema::hasColumn($t, 'rejection_reason'))    $add[] = 'rejection_reason';
        if (! Schema::hasColumn($t, 'starts_at'))           $add[] = 'starts_at';
        if (! Schema::hasColumn($t, 'ends_at'))             $add[] = 'ends_at';
        if (! Schema::hasColumn($t, 'views_count'))         $add[] = 'views_count';
        if (! Schema::hasColumn($t, 'clicks_count'))        $add[] = 'clicks_count';
        if (! Schema::hasColumn($t, 'category'))            $add[] = 'category';
        if (! Schema::hasColumn($t, 'region'))              $add[] = 'region';
        if (! Schema::hasColumn($t, 'contact_email'))       $add[] = 'contact_email';
        if (! Schema::hasColumn($t, 'contact_phone'))       $add[] = 'contact_phone';

        foreach ($add as $col) {
            Schema::table($t, function (Blueprint $table) use ($col) {
                switch ($col) {
                    case 'company_id':         $table->unsignedBigInteger('company_id')->nullable()->index(); break;
                    case 'user_id':            $table->unsignedBigInteger('user_id')->nullable()->index(); break;
                    case 'package_type':       $table->string('package_type', 20)->nullable(); break;
                    case 'amount_paid':        $table->decimal('amount_paid', 12, 2)->nullable()->default(0); break;
                    case 'payment_status':     $table->string('payment_status', 20)->default('pending'); break;
                    case 'payment_reference':  $table->string('payment_reference')->nullable(); break;
                    case 'paid_at':            $table->timestamp('paid_at')->nullable(); break;
                    case 'approved_by':        $table->unsignedBigInteger('approved_by')->nullable(); break;
                    case 'approved_at':        $table->timestamp('approved_at')->nullable(); break;
                    case 'rejection_reason':   $table->text('rejection_reason')->nullable(); break;
                    case 'starts_at':          $table->timestamp('starts_at')->nullable(); break;
                    case 'ends_at':            $table->timestamp('ends_at')->nullable(); break;
                    case 'views_count':        $table->unsignedInteger('views_count')->default(0); break;
                    case 'clicks_count':       $table->unsignedInteger('clicks_count')->default(0); break;
                    case 'category':           $table->string('category', 50)->nullable(); break;
                    case 'region':             $table->string('region', 50)->nullable(); break;
                    case 'contact_email':      $table->string('contact_email')->nullable(); break;
                    case 'contact_phone':      $table->string('contact_phone')->nullable(); break;
                }
            });
        }

        // Backfill: existing live ads -> mark as paid+approved so admin reports make sense
        DB::table($t)
            ->where('status', 1)
            ->where(function ($q) {
                $q->whereNull('payment_status')->orWhere('payment_status', 'pending');
            })
            ->update([
                'payment_status' => 'paid',
                'approved_at'    => now(),
                'paid_at'        => now(),
            ]);
    }

    public function down(): void
    {
        // Safe no-op (do not drop columns on rollback)
    }
};