<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The Director General shown on page 5 of a DITF contract, copied from
 * board_signing when the exhibitor signs, so a later change of DG never
 * alters a contract that was already signed.
 */
class CreateContractOrganisersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('contract_organisers')) {
            Schema::create('contract_organisers', function (Blueprint $table) {
                $table->id();
                $table->string('registration_id', 100)->unique();
                $table->string('full_name');
                $table->string('position_title')->nullable();
                $table->string('board_signing_signature_id', 36);
                $table->string('signature_path');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('contract_organisers');
    }
}
