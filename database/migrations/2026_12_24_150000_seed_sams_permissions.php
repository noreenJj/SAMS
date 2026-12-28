<?php

use Database\Seeders\SamsPermissionSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new SamsPermissionSeeder())->run();
    }

    public function down(): void
    {
        // Permissions stay in place; rolling back names would break existing role assignments.
    }
};
