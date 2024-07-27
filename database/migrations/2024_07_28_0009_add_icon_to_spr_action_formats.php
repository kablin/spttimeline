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
        Schema::table('spr_action_formats', function (Blueprint $table) {
            $table->string('spr_action_formats_icon',100)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spr_action_formats', function (Blueprint $table) {
            $table->dropColumn('spr_action_formats_icon');

        });
    }
};
