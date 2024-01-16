<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptNavigatorActionsTable extends Migration
{
    public function up()
    {

            Schema::create('spt_navigator_actions', function (Blueprint $table) {

                $table->id('spt_navigator_actions_id');
                $table->integer('spt_navigator_actions_theme_id')->default('0');
                $table->integer('spt_navigator_actions_oo_id')->default('0');
                $table->integer('spt_navigator_actions_week_id')->default('0');
                $table->integer('spt_navigator_actions_year_id')->default('0');
                //$table->json('spt_navigator_actions_structure_json')->nullable();
                //$table->json('spt_navigator_actions_events_json')->nullable();
                $table->json('spt_navigator_actions_json')->nullable();
                $table->integer('spt_navigator_actions_status')->nullable()->default(1);
                $table->integer('creator')->nullable()->default(0);
                $table->integer('editor')->nullable()->default(0);
                $table->timestamps();
                $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_navigator_actions');
    }
}
