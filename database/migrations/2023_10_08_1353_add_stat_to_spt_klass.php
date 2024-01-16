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
        Schema::table('spt_klass', function (Blueprint $table) {
            $table->integer('spt_klass_podl')->nullable();
            $table->integer('spt_klass_otkaz')->nullable();
            $table->integer('spt_klass_no13')->nullable();
            $table->integer('spt_klass_nouse')->nullable();
            $table->integer('spt_klass_nopos')->nullable();
            $table->integer('spt_klass_kod_count')->nullable();
            $table->integer('spt_klass_pass')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('spt_klass', function (Blueprint $table) {
            $table->dropColumn('spt_klass_podl');
            $table->dropColumn('spt_klass_otkaz');
            $table->dropColumn('spt_klass_no13');
            $table->dropColumn('spt_klass_nouse');
            $table->dropColumn('spt_klass_nopos');
            $table->dropColumn('spt_klass_kod_count');
            $table->dropColumn('spt_klass_pass');
            
        });
    }
};
