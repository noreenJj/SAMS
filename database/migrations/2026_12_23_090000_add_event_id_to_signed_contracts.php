<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A contract belongs to one fair: each company signs again for every fair.
 * Contracts signed before this are filed under a fair of the year they were
 * signed in (the active one if it matches). Nothing is deleted.
 */
class AddEventIdToSignedContracts extends Migration
{
    public function up()
    {
        // contract_organisers first: signed_contracts tells us its fair below.
        foreach (['signed_contracts', 'contract_organisers'] as $name) {
            if (Schema::hasColumn($name, 'registration_id') && !Schema::hasColumn($name, 'event_id')) {
                Schema::table($name, function (Blueprint $table) use ($name) {
                    $table->char('event_id', 36)->nullable()->after('registration_id');
                    if ($name === 'contract_organisers') {
                        $table->dropUnique(['registration_id']);
                        $table->unique(['registration_id', 'event_id']);
                    } else {
                        $table->index(['registration_id', 'event_id']);
                    }
                });
            }
        }
        if (!Schema::hasColumn('signed_contracts', 'registration_id')) {
            return;
        }

        $events = DB::table('events')->orderByDesc('event_status')->orderByDesc('event_start_date')
            ->get(['event_id', 'event_start_date']);
        $contracts = DB::table('signed_contracts')->whereNull('event_id')
            ->groupBy('registration_id')->select('registration_id', DB::raw('MIN(created_at) as signed_at'))->get();
        foreach ($contracts as $contract) {
            $year = Carbon::parse($contract->signed_at)->year;
            $event = $events->first(fn ($e) => Carbon::parse($e->event_start_date)->year === $year) ?? $events->first();
            if (!$event) {
                continue;
            }
            foreach (['signed_contracts', 'contract_organisers'] as $name) {
                DB::table($name)->where('registration_id', $contract->registration_id)->whereNull('event_id')
                    ->update(['event_id' => $event->event_id]);
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('contract_organisers', 'event_id')) {
            Schema::table('contract_organisers', function (Blueprint $table) {
                $table->dropUnique(['registration_id', 'event_id']);
                $table->dropColumn('event_id');
                $table->unique('registration_id');
            });
        }
        if (Schema::hasColumn('signed_contracts', 'event_id')) {
            Schema::table('signed_contracts', function (Blueprint $table) {
                $table->dropIndex(['registration_id', 'event_id']);
                $table->dropColumn('event_id');
            });
        }
    }
}
