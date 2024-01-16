<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptQTable extends Migration
{
    public function up()
    {
        Schema::create('spt_q', function (Blueprint $table) {

        $table->id('spt_q_id');
		$table->integer('spt_q_type')->nullable();
		$table->string('spt_q_v_min',20)->nullable();
		$table->string('spt_q_v_max',20)->nullable();
		$table->integer('spt_q_status')->nullable()->default('1');
		$table->string('spt_q_id_txt',20)->nullable();
		$table->integer('spt_q_id_var')->nullable();
        $table->integer('spt_q_faktor')->nullable();
		$table->string('spt_q_order',11)->nullable()->default('20');
		$table->string('spt_q_text',400)->nullable();
        $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_q');
    }
}
