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
 /*   public function up()
    {
        Schema::table('spt_monitoring', function (Blueprint $table) {
            $table->string('spt_monitoring_n_min_pl',50)->nullable();
            $table->string('spt_monitoring_n_max_pl',50)->nullable();
            $table->string('spt_monitoring_n_min_p',50)->nullable();
            $table->string('spt_monitoring_n_max_p',50)->nullable();
            $table->string('spt_monitoring_n_min_o',50)->nullable();
            $table->string('spt_monitoring_n_max_o',50)->nullable();


        });
    }
*/
    /**
     * Reverse the migrations.
     *
     * @return void
     */
 /*
    public function down()
    {
        Schema::table('spt_monitoring', function (Blueprint $table) {
            $table->dropColumn('spt_monitoring_n_min_pl');
            $table->dropColumn('spt_monitoring_n_max_pl');
            $table->dropColumn('spt_monitoring_n_min_p');
            $table->dropColumn('spt_monitoring_n_max_p');
            $table->dropColumn('spt_monitoring_n_min_o');
            $table->dropColumn('spt_monitoring_n_max_o');

        });
    }
    */
};
