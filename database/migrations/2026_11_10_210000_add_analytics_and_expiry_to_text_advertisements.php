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

        $add = [];
        if (! Schema::hasColumn($t, 'expired_at'))      $add[] = 'expired_at';
        if (! Schema::hasColumn($t, 'last_viewed_at'))  $add[] = 'last_viewed_at';
        if (! Schema::hasColumn($t, 'last_clicked_at')) $add[] = 'last_clicked_at';

        foreach ($add as $col) {
            Schema::table($t, function (Blueprint $b) use ($col) {
                if ($col === 'expired_at')      $b->timestamp('expired_at')->nullable()->index();
                if ($col === 'last_viewed_at')  $b->timestamp('last_viewed_at')->nullable();
                if ($col === 'last_clicked_at') $b->timestamp('last_clicked_at')->nullable();
            });
        }
    }

    public function down(): void {}
};