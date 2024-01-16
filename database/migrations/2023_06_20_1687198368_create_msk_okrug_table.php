<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMskOkrugTable extends Migration
{
    public function up()
    {
        Schema::create('msk_okrug', function (Blueprint $table) {

		$table->id('id_okrn');
		$table->string('okrug_name',100)->nullable()->default('NULL');
		$table->string('okrug_name_s',100)->nullable()->default('NULL');
		$table->tinyInteger('block_o')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->integer('ekis_okrug_id');


        });
    }

    public function down()
    {
        Schema::dropIfExists('msk_okrug');
    }
}
