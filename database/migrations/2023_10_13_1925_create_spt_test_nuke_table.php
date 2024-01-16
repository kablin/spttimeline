<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptTestNukeTable extends Migration
{
    public function up()
    {
        Schema::create('spt_test_nuke', function (Blueprint $table) {


		$table->JSON('spt_test_nuke_log')->nullable();
		$table->datetime('spt_test_nuke_time')->nullable();
		$table->text('spt_test_nuke_ip')->nullable();
		$table->string('spt_test_nuke_text_modify',10000)->nullable();
		$table->string('spt_test_nuke_text_sample',10000)->nullable();
		$table->string('spt_test_nuke_kod',150)->nullable();
        $table->integer('spt_test_nuke_klass')->nullable();
        $table->integer('spt_test_nuke_text_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_test_nuke_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_test_nuke');
    }
}
