<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptYearTable extends Migration
{
    public function up()
    {
        Schema::create('spt_year', function (Blueprint $table) {


		$table->string('spt_year_name',100)->nullable()->default('NULL');
		$table->string('spt_year_comment')->nullable()->default('NULL');
		$table->tinyInteger('spt_year_block')->default('2');
		$table->date('spt_year_start')->nullable();
		$table->date('spt_year_pstart')->nullable();
		$table->date('spt_year_end')->nullable();
		$table->date('spt_year_pend')->nullable();
		$table->tinyInteger('spt_year_now')->default('0');
		$table->tinyInteger('spt_year_rez')->default('0');
		$table->tinyInteger('spt_year_test')->default('0');
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_year_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_year');
    }
}
