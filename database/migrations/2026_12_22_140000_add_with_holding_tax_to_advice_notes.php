<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('advice_notes', 'with_holding_tax')) {
            Schema::table('advice_notes', function (Blueprint $table) {
                // Part of the invoice VAT withheld by the customer, in the invoice currency.
                $table->decimal('with_holding_tax', 15, 2)->default(0);
            });
        }

        Permission::findOrCreate('Apply Withholding Tax', 'web');
    }

    public function down(): void
    {
        if (Schema::hasColumn('advice_notes', 'with_holding_tax')) {
            Schema::table('advice_notes', function (Blueprint $table) {
                $table->dropColumn('with_holding_tax');
            });
        }

        Permission::where('name', 'Apply Withholding Tax')->where('guard_name', 'web')->delete();
    }
};
