<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptWatersTable extends Migration
{
    public function up()
    {
        Schema::create('spt_waters', function (Blueprint $table) {

        $table->id('spt_waters_id');
        $table->integer('spt_waters_oo_id')->nullable()->default(0);
        $table->integer('spt_waters_year_id')->nullable()->default(0);
        $table->integer('spt_waters_status')->nullable()->default(1);
        $table->integer('spt_waters_adres')->nullable()->default(0);
        $table->string('spt_waters_adres_txt',200)->nullable();


        $table->timestamps();
        $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_waters');
    }
}
