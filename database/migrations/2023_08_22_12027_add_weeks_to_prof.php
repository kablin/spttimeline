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
        Schema::table('spt_prof_weeks', function (Blueprint $table) {
            $table->Integer('spt_prof_weeks_npp')->nullable()->default('0');
            $table->string('spt_prof_weeks_values',500)->nullable();
            $table->string('spt_prof_weeks_go',2000)->nullable();
            $table->string('spt_prof_weeks_for',2000)->nullable();
            $table->string('spt_prof_weeks_for_chn',2000)->nullable();
            $table->string('spt_prof_weeks_for_par',2000)->nullable();
            $table->string('spt_prof_weeks_for_ped',2000)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spt_prof_weeks', function (Blueprint $table) {
            $table->dropColumn('spt_prof_weeks_npp');
            $table->dropColumn('spt_prof_weeks_values');
            $table->dropColumn('spt_prof_weeks_go');
            $table->dropColumn('spt_prof_weeks_for');
            $table->dropColumn('spt_prof_weeks_for_chn');
            $table->dropColumn('spt_prof_weeks_for_par');
            $table->dropColumn('spt_prof_weeks_for_ped');
        });
    }
};
