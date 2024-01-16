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
        Schema::create('files', function (Blueprint $table) {
            $table->id('id');//increments
            $table->string('name');//->unique();
            $table->string('type');
            $table->string('extension');
            $table->integer('user_id');//->unsigned();
            $table->timestamps();
            $table->softDeletes();

            //$table->foreign('user_id')->references('spt_user_id')->on('spt_users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('files');
    }
};
