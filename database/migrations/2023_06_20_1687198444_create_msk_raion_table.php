<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMskRaionTable extends Migration
{
    public function up()
    {
        Schema::create('msk_raion', function (Blueprint $table) {

		$table->id('id_r');
		$table->integer('id_okrug');
		$table->string('raion_name',100);
		$table->string('comment')->nullable()->default('NULL');
		$table->tinyInteger('block_r')->nullable();
		$table->integer('mrsd_id_num')->nullable();
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('msk_raion');
    }
}
