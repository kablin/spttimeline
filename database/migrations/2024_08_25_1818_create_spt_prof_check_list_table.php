<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptProfCheckListTable extends Migration
{
    public function up()
    {
        Schema::create('spt_prof_check_list', function (Blueprint $table) {

        $table->id('spt_prof_check_list_id');
        $table->integer('spt_prof_check_list_oo_id')->nullable()->default(0);
        $table->integer('spt_prof_check_list_year_id')->nullable()->default(0);
        $table->integer('spt_prof_check_list_status')->nullable()->default(1);
        $table->json('spt_prof_check_list_json')->nullable()->default(1);
        $table->integer('spt_prof_check_list_sum')->nullable()->default(0);
        $table->integer('creator')->nullable()->default(0);
        $table->integer('editor')->nullable()->default(0);

        $table->timestamps();
        $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_prof_check_list');
    }
}
