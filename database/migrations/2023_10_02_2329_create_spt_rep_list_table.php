<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptRepListTable extends Migration
{
    public function up()
    {
        Schema::create('spt_rep_list', function (Blueprint $table) {

		$table->id('spt_rep_list_id');
        $table->integer('spt_rep_list_type')->default('1');
		$table->string('spt_rep_list_name',100);
        $table->timestamp('spt_rep_list_date');
		$table->string('spt_rep_list_comment',100)->nullable();
		$table->integer('spt_rep_list_status')->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_rep_list');
    }
}
