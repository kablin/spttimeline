<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('spt_navigator_actions', function (Blueprint $table) {
            $table->jsonb('spt_navigator_actions_json1b')->nullable();
            $table->jsonb('spt_navigator_actions_json2b')->nullable();
            $table->jsonb('spt_navigator_actions_json3b')->nullable();
            $table->json('spt_navigator_actions_json1')->nullable();
            $table->json('spt_navigator_actions_json2')->nullable();
            $table->json('spt_navigator_actions_json3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spt_navigator_actions', function (Blueprint $table) {
            $table->dropColumn('spt_navigator_actions_json1b');
            $table->dropColumn('spt_navigator_actions_json2b');
            $table->dropColumn('spt_navigator_actions_json3b');
            $table->dropColumn('spt_navigator_actions_json1');
            $table->dropColumn('spt_navigator_actions_json2');
            $table->dropColumn('spt_navigator_actions_json3');
        });
    }
};
