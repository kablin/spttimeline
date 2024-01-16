<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptKlassTable extends Migration
{
    public function up()
    {
        Schema::create('spt_klass', function (Blueprint $table) {

		$table->id('spt_klass_id');
		$table->string('spt_klass_block',10)->default('0');
		$table->integer('spt_klass_u_year')->default('0');
		$table->string('spt_klass_num',20)->nullable();
		$table->string('spt_klass_liter',30)->nullable();
		$table->integer('spt_klass_kolvo')->default('0');
		$table->integer('spt_klass_status')->default('1');
		$table->string('spt_klass_comment',200)->default('0');
		$table->string('spt_klass_t_kp',10)->default('0');
		$table->date('spt_klass_date_create')->nullable();
		$table->date('spt_klass_date')->nullable();
		$table->date('spt_klass_m_date1')->nullable();
		$table->date('spt_klass_m_date2')->nullable();
		$table->date('spt_klass_t_date1')->nullable();
		$table->date('spt_klass_t_date2')->nullable();
		$table->integer('spt_klass_test_type')->default('0');
		$table->integer('spt_klass_oo_bd_id')->default('0');
		$table->string('spt_klass_unic',50)->default('0');
        $table->string('spt_klass_progress',50)->default('0');
        $table->integer('spt_klass_oo_bd_id_adr')->default('0');
		$table->string('spt_klass_oo_bd_id_adr_name',1000)->nullable()->default('0');
		$table->integer('spt_klass_rez_type')->default('0');
		$table->tinyInteger('spt_klass_statistic')->nullable()->default('0');
		$table->tinyInteger('spt_klass_m_statistic')->nullable()->default('0');
		$table->tinyInteger('spt_klass_m_pmo_acc')->nullable()->default('0');
		$table->tinyInteger('spt_klass_t_acc')->nullable()->default('0');
		$table->datetime('spt_klass_update')->nullable();
		$table->integer('spt_klass_pay')->nullable()->default('0');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_klass');
    }
}
