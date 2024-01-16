<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptApiOoTable extends Migration
{
    public function up()
    {
        Schema::create('spt_api_oo', function (Blueprint $table) {

		$table->id('spt_api_oo_id');
		$table->integer('spt_api_oo_year')->default('0');
		$table->string('spt_api_oo_name',500)->nullable();
		$table->integer('spt_api_oo_ekis_id')->nullable()->default('0');
		$table->integer('spt_api_oo_s1',50)->nullable()->default('0');
		$table->integer('spt_api_oo_s2',10)->nullable()->default('0');
		$table->integer('spt_api_oo_s3',10)->nullable()->default('0');
		$table->integer('spt_api_oo_k1',50)->nullable()->default('0');
		$table->integer('spt_api_oo_k2',50)->nullable()->default('0');
		$table->integer('spt_api_oo_k3',50)->nullable()->default('0');
		$table->integer('spt_api_oo_k4',50)->nullable()->default('0');
		$table->integer('spt_api_oo_k5',50)->nullable()->default('0');
		$table->integer('spt_api_oo_type',50)->nullable()->default('0');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_api_oo');
    }
}
