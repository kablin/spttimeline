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
            $table->string('F31')->nullable();
            $table->string('F32')->nullable();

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
            $table->dropColumn('F31');
            $table->dropColumn('F32');

            
        });
    }
};
