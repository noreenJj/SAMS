
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('awardcategories')) {
            Schema::create('awardcategories', function (Blueprint $table) {
                $table->bigIncrements('award_category_id');
                $table->string('category_name')->unique();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            });
        } else {
            // Ensure the existing table uses an auto-increment integer ID.
            DB::statement("
                ALTER TABLE awardcategories
                MODIFY award_category_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT
            ");

            // Add unique constraint only if it does not already exist.
            $indexes = DB::select("SHOW INDEX FROM awardcategories");

            $hasUniqueIndex = collect($indexes)->contains(
                fn ($index) =>
                    $index->Key_name === 'unique_category_name'
                    || ($index->Column_name === 'category_name'
                        && $index->Non_unique == 0)
            );

            if (!$hasUniqueIndex) {
                Schema::table('awardcategories', function (Blueprint $table) {
                    $table->unique(
                        'category_name',
                        'unique_category_name'
                    );
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('awardcategories');
    }
};
