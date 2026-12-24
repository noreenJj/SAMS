<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A paid booking can be put on hold and its space released to another client without
 * deleting the row. Existing rows become ACTIVE, so nothing that reads the table changes.
 *
 * booking_movements has no foreign key on purpose: cancelling an invoice still deletes
 * unreleased booked_pavilions rows, and the history must survive that, not block it.
 */
class AddBookingStatusToBookedPavilions extends Migration
{
    public function up()
    {
        // Fresh installs create booked_pavilions with these fields on November 6.
        if (Schema::hasTable('booked_pavilions')) {
            if (!Schema::hasColumn('booked_pavilions', 'booking_status')) {
                Schema::table('booked_pavilions', function (Blueprint $table) {
                    $table->string('booking_status', 20)->default('ACTIVE');
                });
            }

            $columns = ['pavilionID', 'exhibition_year', 'booking_status'];
            $name = 'booked_pavilions_space_event_status';
            if (Schema::hasColumns('booked_pavilions', $columns) && !$this->hasBookingIndex($name)) {
                Schema::table('booked_pavilions', function (Blueprint $table) use ($columns, $name) {
                    $table->index($columns, $name);
                });
            }
        }

        if (!Schema::hasTable('booking_movements')) {
            Schema::create('booking_movements', function (Blueprint $table) {
                $table->uuid('movement_id')->primary();
                $table->string('booking_id');
                $table->string('action', 20);           // ON_HOLD, REINSTATED, RELEASED
                $table->string('from_status', 20);
                $table->string('to_status', 20);
                $table->string('reason_type', 30)->nullable();
                $table->text('reason');
                $table->string('reference')->nullable(); // letter or decision reference
                $table->string('document_path')->nullable();
                $table->string('done_by');
                $table->timestamp('created_at')->useCurrent();
                $table->index(['booking_id', 'created_at']);
                $table->index('reference');
            });
        }
    }

    private function hasBookingIndex(string $name): bool
    {
        $connection = Schema::getConnection();
        $table = $connection->getTablePrefix().'booked_pavilions';
        if ($connection->getDriverName() === 'sqlite') {
            return (bool) $connection->selectOne(
                'SELECT 1 FROM sqlite_master WHERE type = ? AND tbl_name = ? AND name = ?',
                ['index', $table, $name]
            );
        }

        return (bool) $connection->selectOne(
            'SELECT 1 FROM information_schema.statistics
             WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? LIMIT 1',
            [$table, $name]
        );
    }

    public function down()
    {
        Schema::dropIfExists('booking_movements');
        if (Schema::hasTable('booked_pavilions')) {
            Schema::table('booked_pavilions', function (Blueprint $table) {
                if ($this->hasBookingIndex('booked_pavilions_space_event_status')) {
                    $table->dropIndex('booked_pavilions_space_event_status');
                }
                if (Schema::hasColumn('booked_pavilions', 'booking_status')) {
                    $table->dropColumn('booking_status');
                }
            });
        }
    }
}
