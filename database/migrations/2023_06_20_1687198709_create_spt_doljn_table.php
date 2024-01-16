<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptDoljnTable extends Migration
{
    public function up()
    {
        Schema::create('spt_doljn', function (Blueprint $table) {

		$table->id('spt_doljn_id');
		$table->string('spt_doljn_name',100);
		$table->string('spt_doljn_comment',100)->nullable()->default('NULL');
		$table->integer('spt_doljn_status')->default('1');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_doljn');
    }
}
