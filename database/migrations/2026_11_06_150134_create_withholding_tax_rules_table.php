<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('withholding_tax_rules')) {
            Schema::create('withholding_tax_rules', function (Blueprint $table) {
                $table->uuid('rule_id')->primary();
                $table->string('name');
                $table->string('client_type')->nullable(); // LOCAL, FOREIGN, GOVERNMENT, etc.
                $table->string('client_category')->nullable(); // INDIVIDUAL, COMPANY, etc.
                $table->decimal('wht_rate', 5, 2)->default(0); // 0.00 to 100.00
                $table->string('wht_type')->default('PERCENTAGE'); // PERCENTAGE, FIXED
                $table->decimal('wht_fixed_amount', 15, 2)->default(0);
                $table->string('applies_to')->default('ALL'); // ALL, BOOTHS, PAVILIONS, SERVICES, etc.
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->uuid('created_by')->nullable()->index();
                $table->timestamp('effective_from')->useCurrent();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        // Add WHT columns to advice_notes
        if (Schema::hasTable('advice_notes')) {
            Schema::table('advice_notes', function (Blueprint $table) {
                if (!Schema::hasColumn('advice_notes', 'wht_rate')) {
                    $table->decimal('wht_rate', 5, 2)->nullable()->after('total_amount');
                    $table->decimal('wht_amount', 15, 2)->nullable()->after('wht_rate');
                    $table->decimal('net_payable', 15, 2)->nullable()->after('wht_amount');
                    $table->string('wht_certificate_path')->nullable()->after('net_payable');
                    $table->string('wht_status')->default('NOT_APPLICABLE')->after('wht_certificate_path');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('withholding_tax_rules')) {
            Schema::dropIfExists('withholding_tax_rules');
        }

        if (Schema::hasTable('advice_notes')) {
            Schema::table('advice_notes', function (Blueprint $table) {
                $columns = ['wht_rate', 'wht_amount', 'net_payable', 'wht_certificate_path', 'wht_status'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('advice_notes', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};