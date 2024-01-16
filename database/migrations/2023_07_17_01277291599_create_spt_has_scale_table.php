<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptHasScaleTable extends Migration
{
    public function up()
    {
        Schema::create('spt_has_scale', function (Blueprint $table) {

		$table->id('spt_has_scale_id');
		$table->integer('spt_has_scale_id_scale');
        $table->integer('spt_has_scale_test_type')->default('0');
       	$table->integer('spt_has_scale_status')->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_has_scale');
    }
}
