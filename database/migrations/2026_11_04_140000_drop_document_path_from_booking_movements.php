<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Documents are not uploaded: officers record the letter or decision reference, and the
 * paper stays in the registry.
 */
class DropDocumentPathFromBookingMovements extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booking_movements') || !Schema::hasColumn('booking_movements', 'document_path')) {
            return;
        }

        Schema::table('booking_movements', function (Blueprint $table) {
            $table->dropColumn('document_path');
        });
    }

    public function down()
    {
        Schema::table('booking_movements', function (Blueprint $table) {
            $table->string('document_path')->nullable()->after('reference');
        });
    }
}
