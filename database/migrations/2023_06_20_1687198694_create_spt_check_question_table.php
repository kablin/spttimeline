<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptCheckQuestionTable extends Migration
{
    public function up()
    {
        Schema::create('spt_check_question', function (Blueprint $table) {

		$table->id('spt_check_question_id');
		$table->tinyInteger('spt_check_question_status')->nullable()->default('1');
		$table->integer('spt_check_question_u_year')->nullable();
		$table->date('spt_check_question_control_date')->nullable();
		$table->tinyInteger('spt_check_question_npp')->nullable();
		$table->string('spt_check_question_n_rass',50)->nullable()->default('NULL');
		$table->date('spt_check_question_n_rass_date')->nullable();
		$table->tinyInteger('spt_check_question_type')->nullable();
		$table->tinyInteger('spt_check_question_razdel')->nullable()->default('0');
		$table->tinyInteger('spt_check_question_btn')->nullable();
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_check_question');
    }
}
