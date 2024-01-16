<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptScaleTable extends Migration
{
    public function up()
    {
        Schema::create('spt_scale', function (Blueprint $table) {

		$table->id('spt_scale_id');
		$table->string('spt_scale_name',100);
        $table->string('spt_scale_name_full',200);
        $table->integer('spt_scale_faktor')->default('0');
       // $table->integer('spt_scale_test_type')->default('0');
      //  $table->integer('spt_scale_has_faktor')->default('1');
        $table->string('spt_scale_comment',100)->nullable()->default('NULL');
		$table->integer('spt_scale_status')->default('1');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_scale');
    }
}
