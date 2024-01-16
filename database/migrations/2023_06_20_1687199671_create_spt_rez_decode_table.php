<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptRezDecodeTable extends Migration
{
    public function up()
    {
        Schema::create('spt_rez_decode', function (Blueprint $table) {

		$table->integer('spt_rez_decode_rez_id')->nullable();
		$table->integer('spt_rez_decode_f1')->nullable();
		$table->integer('spt_rez_decode_f2')->nullable();
		$table->integer('spt_rez_decode_f3')->nullable();
		$table->integer('spt_rez_decode_f4')->nullable();
		$table->integer('spt_rez_decode_f5')->nullable();
		$table->integer('spt_rez_decode_f6')->nullable();
		$table->integer('spt_rez_decode_f7')->nullable();
		$table->integer('spt_rez_decode_f8')->nullable();
		$table->integer('spt_rez_decode_f9')->nullable();
		$table->integer('spt_rez_decode_f10')->nullable();
		$table->integer('spt_rez_decode_f11')->nullable();
		$table->integer('spt_rez_decode_f12')->nullable();
		$table->integer('spt_rez_decode_f13')->nullable();
		$table->integer('spt_rez_decode_f14')->nullable();
		$table->integer('spt_rez_decode_type')->nullable();
		$table->integer('spt_rez_decode_mrsd')->nullable();
		$table->integer('spt_rez_decode_status')->nullable();
		$table->integer('spt_rez_decode_fra')->nullable();
		$table->integer('spt_rez_decode_fza')->nullable()->default('0');
		$table->integer('spt_rez_decode_skz')->nullable()->default('0');
		$table->integer('spt_rez_decode_bs')->nullable()->default('0');
		$table->integer('spt_rez_decode_risk1')->nullable()->default('0');
		$table->integer('spt_rez_decode_vvv2')->nullable()->default('0');
		$table->integer('spt_rez_decode_vvv')->nullable()->default('0');
		$table->integer('spt_rez_decode_risk2')->nullable()->default('0');
		$table->integer('spt_rez_decode_rndo')->nullable();
		$table->integer('spt_rez_decode_offer')->nullable()->default('0');
		$table->integer('spt_rez_decode_year')->nullable()->default('0');
		$table->integer('spt_rez_decode_okrug')->nullable()->default('0');
		$table->integer('spt_rez_decode_oo')->nullable()->default('0');
		$table->integer('spt_rez_decode_oo_adres')->nullable()->default('0');
		$table->integer('spt_rez_decode_klass_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_rez_decode_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_rez_decode');
    }
}
