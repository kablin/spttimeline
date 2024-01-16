<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('spt_monitoring', function (Blueprint $table) {


            $table->JSON('spt_monitoring_oo_j1')->nullable();
            $table->JSON('spt_monitoring_oo_j2')->nullable();
            $table->JSON('spt_monitoring_oo_j3')->nullable();
            $table->JSON('spt_monitoring_oo_j4')->nullable();



        });
    }

    public function down()
    {
        Schema::table('spt_monitoring', function (Blueprint $table) {

            $table->dropColumn('spt_monitoring_oo_j1');
            $table->dropColumn('spt_monitoring_oo_j2');
            $table->dropColumn('spt_monitoring_oo_j3');
            $table->dropColumn('spt_monitoring_oo_j4');


        });
    }

};
