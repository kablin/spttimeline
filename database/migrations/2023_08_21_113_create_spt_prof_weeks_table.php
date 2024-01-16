<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptprofweeksTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_weeks', function (Blueprint $table) {

		$table->id('spt_prof_weeks_id');
		$table->integer('spt_prof_weeks_theme_id')->default('0');
        $table->integer('spt_prof_weeks_year_id')->default('0');
		$table->string('spt_prof_weeks_name_short',200)->nullable();
		$table->string('spt_prof_weeks_name_full',500)->nullable();
		$table->integer('spt_prof_weeks_status')->default('1');
		$table->string('spt_prof_weeks_comment',300)->nullable();
		$table->date('spt_prof_weeks_date1')->nullable();
        $table->date('spt_prof_weeks_date2')->nullable();
        $table->date('spt_prof_weeks_date_active1')->nullable();
        $table->date('spt_prof_weeks_date_active2')->nullable();

            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_weeks');
    }
}
