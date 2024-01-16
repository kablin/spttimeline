<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptactionsTable extends Migration
{
    public function up()
    {

            Schema::create('spt_actions', function (Blueprint $table) {

                $table->id('spt_actions_id');
                $table->integer('spt_actions_theme_id')->default('0');
                $table->integer('spt_actions_type_id')->default('0');
                $table->integer('spt_actions_week_id')->default('0');
                $table->integer('spt_actions_year_id')->default('0');
                $table->integer('spt_actions_file_exist')->default('0');
                $table->string('spt_actions_file_name',2000)->nullable();
                $table->string('spt_actions_name_full',3000)->nullable();
                $table->date('spt_actions_date1')->nullable();
                $table->date('spt_actions_date2')->nullable();
                $table->integer('spt_actions_status')->default('1');
                $table->string('spt_actions_link_1',2000)->nullable();
                $table->string('spt_actions_link_2',2000)->nullable();
                $table->string('spt_actions_link_3',2000)->nullable();
                $table->string('spt_actions_comment',300)->nullable();
                $table->integer('spt_actions_k1')->default('0');
                $table->integer('spt_actions_k2')->default('0');
                $table->integer('spt_actions_k3')->default('0');
                $table->integer('spt_actions_k4')->default('0');
                $table->integer('spt_actions_k5')->default('0');
                $table->integer('spt_actions_k6')->default('0');
                $table->integer('spt_actions_k7')->default('0');
                $table->integer('spt_actions_k8')->default('0');
                $table->integer('spt_actions_k9')->default('0');
                $table->integer('spt_actions_k10')->default('0');
                $table->integer('spt_actions_k11')->default('0');
                $table->integer('spt_actions_k12')->default('0');
                $table->integer('spt_actions_c1')->default('0');
                $table->integer('spt_actions_c2')->default('0');
                $table->integer('spt_actions_c3')->default('0');
                $table->integer('spt_actions_c4')->default('0');
                $table->integer('spt_actions_c5')->default('0');

                $table->timestamps();
                $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_actions');
    }
}
