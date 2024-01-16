<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptCheckStatusTable extends Migration
{
    public function up()
    {
        Schema::create('spt_check_status', function (Blueprint $table) {

		$table->id('spt_check_status_id');
		$table->string('spt_check_status',100);
		$table->string('spt_check_status_comment',100)->nullable()->default('NULL');
		$table->integer('spt_check_status_status')->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_check_status');
    }
}
