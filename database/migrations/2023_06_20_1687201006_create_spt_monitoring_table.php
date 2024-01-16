<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptMonitoringTable extends Migration
{
    public function up()
    {
        Schema::create('spt_monitoring', function (Blueprint $table) {


		$table->string('spt_monitoring_oo',20)->nullable();
		$table->string('spt_monitoring_podl',20)->nullable();
		$table->string('spt_monitoring_otkaz',20)->nullable();
		$table->string('spt_monitoring_rndo',20)->nullable();
		$table->string('spt_monitoring_fr',20)->nullable();
		$table->string('spt_monitoring_fz',20)->nullable();
		$table->string('spt_monitoring_skz',20)->nullable();
		$table->string('spt_monitoring_complete',50)->nullable();
		$table->string('spt_monitoring_no_action',50)->nullable();
		$table->string('spt_monitoring_oo_np',50)->nullable();
		$table->string('spt_monitoring_oo_low',50)->nullable();
		$table->string('spt_monitoring_oo_ended',50)->nullable();
		$table->string('spt_monitoring_oo_pl_np',50)->nullable();
		$table->string('spt_monitoring_oo_pl_low',50)->nullable();
		$table->string('spt_monitoring_oo_pl_ended',50)->nullable();
		$table->string('spt_monitoring_oo_otkaz_low',50)->nullable();
		$table->string('spt_monitoring_oo_otkaz_hi',50)->nullable();
		$table->string('spt_monitoring_oo_rndo_low',50)->nullable();
        $table->string('spt_monitoring_oo_rndo_hi',50)->nullable();
		$table->date('spt_monitoring_date')->nullable();
        $table->longText('spt_monitoring_oo_j1')->nullable();
        $table->longText('spt_monitoring_oo_j2')->nullable();
        $table->longText('spt_monitoring_oo_j3')->nullable();
        $table->longText('spt_monitoring_oo_j4')->nullable();
            $table->timestamps();
            $table->softDeletes();
		
	
		$table->id('spt_monitoring_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_monitoring');
    }
}
