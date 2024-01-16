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
            $table->string('spt_prof_weeks_link1_name',50)->nullable();
            $table->string('spt_prof_weeks_link2_name',50)->nullable();
            $table->string('spt_prof_weeks_link3_name',50)->nullable();
            $table->string('spt_prof_weeks_link1',500)->nullable();
            $table->string('spt_prof_weeks_link2',500)->nullable();
            $table->string('spt_prof_weeks_link3',500)->nullable();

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
            $table->dropColumn('spt_prof_weeks_link1_name');
            $table->dropColumn('spt_prof_weeks_link2_name');
            $table->dropColumn('spt_prof_weeks_link3_name');
            $table->dropColumn('spt_prof_weeks_link1');
            $table->dropColumn('spt_prof_weeks_link2');
            $table->dropColumn('spt_prof_weeks_link3');

        });
    }
};
