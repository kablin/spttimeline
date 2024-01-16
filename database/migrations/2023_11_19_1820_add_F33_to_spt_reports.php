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
        Schema::table('spt_reports', function (Blueprint $table) {
            $table->string('F33')->nullable();
            $table->string('F34')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spt_reports', function (Blueprint $table) {
            $table->dropColumn('F33');
            $table->dropColumn('F34');

            
        });
    }
};
