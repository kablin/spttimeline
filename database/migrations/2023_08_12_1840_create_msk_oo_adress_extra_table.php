<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMskOoAdressExtraTable extends Migration
{
    public function up()
    {
        Schema::create('msk_oo_adress_extra', function (Blueprint $table) {

		$table->id('msk_oo_adress_extra_id');
		$table->string('msk_oo_adress_extra_name',200)->nullable()->default('NULL');
        $table->string('msk_oo_adress_extra_kod',50)->nullable()->default('NULL');
		$table->string('msk_oo_adress_extra_comment',100)->nullable()->default('NULL');
		$table->integer('msk_oo_adress_extra_status')->nullable()->default('0');
        $table->integer('msk_oo_adress_extra_oo')->nullable()->default('0');
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('msk_oo_adress_extra');
    }
}




