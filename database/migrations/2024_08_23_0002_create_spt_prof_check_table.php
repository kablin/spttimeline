<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptProfCheckTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_check', function (Blueprint $table) {

        $table->id('id');
        $table->integer('npp_id')->nullable()->default(0);
        $table->integer('section')->nullable()->default(0);
        $table->integer('status')->nullable()->default(1);
        $table->integer('checkbox_id')->nullable();
        $table->string('section_name',250)->nullable();
        $table->string('q_number',250)->nullable();
        $table->string('q_name',250)->nullable();
        $table->string('q_type',250)->nullable();
        $table->string('q_sel_type',250)->nullable();
        $table->string('q_check_type',250)->nullable();
        $table->string('numbername',250)->nullable();
        $table->string('date_field',250)->nullable();
        $table->string('date_add_id',250)->nullable();
        $table->string('txt_field',250)->nullable();
        $table->string('txt_add_id',250)->nullable();


            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_check');
    }
}
