<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addCreated = !Schema::hasColumn('users', 'user_created_at');
        Schema::table('users', function (Blueprint $table) use ($addCreated) {
            if ($addCreated) {
                // Imported accounts have no known creation date.
                $table->timestamp('user_created_at')->nullable();
            }
            if (!Schema::hasColumn('users', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        $connection = Schema::getConnection();
        if ($addCreated && $connection->getDriverName() === 'mysql') {
            $connection->statement('ALTER TABLE users MODIFY COLUMN user_created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP');
        }
    }

    public function down(): void
    {
        // Either timestamp may predate this migration. Preserve existing data.
    }
};
