<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptProfFileTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_file', function (Blueprint $table) {

		$table->id('spt_prof_file_id');
		$table->integer('spt_prof_file_name')->default('0');
        $table->integer('spt_prof_file_year_id')->default('0');
        $table->integer('spt_prof_file_oo_id')->default('0');
        $table->integer('spt_prof_file_theme_id')->default('0');
		$table->string('spt_prof_file_adr',500)->nullable();
		$table->integer('spt_prof_file_status')->default('1');
        $table->integer('spt_prof_file_creator')->default('0');
        $table->integer('spt_prof_file_editor')->default('0');



            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_file');
    }
}
