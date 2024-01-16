<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('spt_spr_irp', function (Blueprint $table) {
            $table->string('spt_spr_irp_rez')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spt_spr_irp', function (Blueprint $table) {
            $table->dropColumn('spt_spr_irp_rez');
        });
    }
};
