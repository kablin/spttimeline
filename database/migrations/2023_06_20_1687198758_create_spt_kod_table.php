<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptKodTable extends Migration
{
    public function up()
    {
        Schema::create('spt_kod', function (Blueprint $table) {

		$table->id('spt_kod_id');
		$table->string('spt_kod_kod',50);
		$table->integer('spt_kod_so')->default('0');
		$table->integer('spt_kod_active')->default('0');
		$table->integer('spt_kod_klass_id')->default('0');
		$table->integer('spt_kod_rez_id')->default('0');
		$table->integer('spt_kod_otkaz')->default('0');
		$table->integer('spt_kod_nouse')->default('0');
		$table->integer('spt_kod_no13')->default('0');
		$table->integer('spt_kod_nopos')->default('0');
		$table->integer('spt_kod_m_status')->nullable()->default('0');
		$table->integer('spt_kod_m_otkaz')->nullable()->default('0');
		$table->integer('spt_kod_t_otkaz')->nullable()->default('0');
		$table->date('spt_kod_m_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_kod');
    }
}
