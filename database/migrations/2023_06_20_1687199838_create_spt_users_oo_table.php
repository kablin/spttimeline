<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptUsersOoTable extends Migration
{
    public function up()
    {
        Schema::create('spt_users_oo', function (Blueprint $table) {


		$table->integer('spt_users_oo_uid')->nullable()->default('0');
		$table->integer('spt_users_oo_ekis')->nullable()->default('0');
		$table->integer('spt_users_oo_status')->nullable()->default('0');
		$table->integer('spt_users_oo_bd_id')->nullable()->default('0');
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_users_oo_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_users_oo');
    }
}
