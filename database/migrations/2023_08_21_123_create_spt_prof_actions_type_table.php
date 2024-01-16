<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptprofactionstypeTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_actions_type', function (Blueprint $table) {

		$table->id('spt_prof_actions_type_id');
		$table->integer('spt_prof_actions_theme_id')->default('0');
        $table->string('spt_prof_actions_type_name',100)->nullable();
        $table->integer('spt_prof_actions_type_status')->default('1');


            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_actions_type');
    }
}
