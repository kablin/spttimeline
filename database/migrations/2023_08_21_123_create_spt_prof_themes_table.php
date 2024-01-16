<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptprofthemesTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_themes', function (Blueprint $table) {

		$table->id('spt_prof_themes_id');
		$table->integer('spt_prof_themes_name')->default('0');
        $table->integer('spt_prof_themes_year_id')->default('0');
		$table->string('spt_prof_themes_name_full',500)->nullable();
		$table->integer('spt_prof_themes_status')->default('1');
		$table->string('spt_prof_themes_comment',300)->nullable();


            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_themes');
    }
}
