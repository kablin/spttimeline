<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptsprkveriponormTable extends Migration
{
    public function up()
    {
        Schema::create('spt_spr_kveripo_norm', function (Blueprint $table) {

        $table->id('spt_spr_kveripo_norm_id');
		$table->string('spt_spr_kveripo_norm_name',250);
		$table->integer('spt_spr_kveripo_norm_status')->default('1');
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_spr_kveripo_norm');
    }
}
