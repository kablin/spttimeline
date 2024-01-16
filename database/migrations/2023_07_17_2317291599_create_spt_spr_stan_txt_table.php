<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptsprstantxtTable extends Migration
{
    public function up()
    {
        Schema::create('spt_spr_stan_txt', function (Blueprint $table) {
        $table->id('spt_spr_stan_txt_id');
		$table->integer('spt_spr_stan_txt_scale_id')->nullable();
        $table->string('spt_spr_stan_txt_scale_txt',200)->nullable();
        $table->string('spt_spr_stan_txt_rez_txt',4000)->nullable();
        $table->integer('spt_spr_stan_txt_faktor_id')->nullable();
		$table->integer('spt_spr_stan_txt_min')->nullable()->default('0');
        $table->integer('spt_spr_stan_txt_max')->nullable()->default('0');
        $table->integer('spt_spr_stan_txt_status')->default('1');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_spr_stan_txt');
    }
}
