<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptCheckTable extends Migration
{
    public function up()
    {
        Schema::create('spt_check', function (Blueprint $table) {

		$table->id('spt_check_id');
		$table->integer('spt_check_user')->nullable();
		$table->integer('spt_check_u_year')->nullable();
		$table->datetime('spt_check_date')->nullable();
		$table->datetime('spt_check_date_10')->nullable();
		$table->datetime('spt_check_date_10_link')->nullable();
		$table->datetime('spt_check_date_rez')->nullable();
		$table->string('spt_check_10_link',500)->nullable()->default('NULL');
		$table->datetime('spt_check_date_10_gppc')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->integer('spt_check_oo')->nullable();
		$table->tinyInteger('spt_check_status')->nullable()->default('0');
		$table->integer('spt_check_question')->nullable();
		$table->integer('spt_check_razdel')->nullable()->default('1');
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_check');
    }
}
