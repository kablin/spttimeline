<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMskOoTable extends Migration
{
    public function up()
    {
        Schema::create('msk_oo', function (Blueprint $table) {

		$table->id('msk_oo_id');
		$table->string('msk_oo_adres',1000)->nullable();
		$table->integer('msk_oo_director')->nullable();
		$table->tinyInteger('msk_oo_block')->default('1');
		$table->string('msk_oo_name')->nullable();
		$table->integer('id_msk_okrug')->nullable();
		$table->integer('id_mrsd_num')->nullable();
		$table->string('msk_oo_comment')->nullable();
		$table->string('msk_oo_phone',20)->nullable();
		$table->string('msk_oo_email',100)->nullable();
		$table->integer('ekis_id');
		$table->tinyInteger('msk_oo_res')->default('2');
		$table->tinyInteger('msk_oo_opor')->default('2');
		$table->tinyInteger('offer')->default('0');
		$table->tinyInteger('no_spt')->default('2');
		$table->tinyInteger('checkw')->default('0');
		$table->tinyInteger('pmo_acc')->default('0');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('msk_oo');
    }
}
