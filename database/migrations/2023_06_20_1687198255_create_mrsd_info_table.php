<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrsdInfoTable extends Migration
{
    public function up()
    {
        Schema::create('mrsd_info', function (Blueprint $table) {


		$table->string('mrsd_num',50)->nullable()->default('NULL');
		$table->string('mrsd_adres',100)->nullable()->default('NULL');
		$table->string('mrsd_ruk',100)->nullable()->default('NULL');
		$table->string('mrsd_ruk_tel',50)->nullable()->default('NULL');
		$table->string('mrsd_ruk_email',100);
		$table->string('mrsd_ruk_doljn',1000);
		$table->integer('mrsd_inf_status')->default('1');
		$table->string('mrsd_inf_comment');
		$table->string('mrsd_inf_ekis_id');
		$table->integer('mrsd_inf_opora');
		$table->integer('mrsd_inf_resurs');
		$table->integer('mrsd_okrug')->nullable();
		$table->id('mrsd_id');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('mrsd_info');
    }
}
