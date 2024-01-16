<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptNormaTable extends Migration
{
    public function up()
    {
        Schema::create('spt_norma', function (Blueprint $table) {


		$table->string('spt_norma_factor',50);
		$table->string('spt_norma_type',20);
		$table->string('spt_norma_min',20);
		$table->string('spt_norma_max',20);
		$table->integer('spt_norma_test_id')->unsigned()->default('0');
		$table->string('spt_norma_metod',30);
		$table->integer('spt_norma_listid')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_norma_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_norma');
    }
}
