<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptRezultDecode1Table extends Migration
{
    public function up()
    {
        Schema::create('spt_rezult_decode1', function (Blueprint $table) {

        $table->id('spt_rezult_decode_id');
        $table->integer('spt_rezult_decode_rez_id')->nullable()->default(0);
            $table->integer('spt_rezult_decode_kod_id')->nullable()->default(0);
        $table->integer('spt_rezult_decode_s1')->nullable();
        $table->integer('spt_rezult_decode_s2')->nullable();
            $table->integer('spt_rezult_decode_s3')->nullable();
            $table->integer('spt_rezult_decode_s4')->nullable();
            $table->integer('spt_rezult_decode_s5')->nullable();
            $table->integer('spt_rezult_decode_s6')->nullable();
            $table->integer('spt_rezult_decode_s7')->nullable();
            $table->integer('spt_rezult_decode_s8')->nullable();
            $table->integer('spt_rezult_decode_s9')->nullable();
            $table->integer('spt_rezult_decode_s10')->nullable();
            $table->integer('spt_rezult_decode_s11')->nullable();
            $table->integer('spt_rezult_decode_s12')->nullable();
            $table->integer('spt_rezult_decode_s13')->nullable();
            $table->integer('spt_rezult_decode_s14')->nullable();
            $table->integer('spt_rezult_decode_s15')->nullable();
            $table->integer('spt_rezult_decode_s16')->nullable();
            $table->integer('spt_rezult_decode_s17')->nullable();
            $table->integer('spt_rezult_decode_st1')->nullable();
            $table->integer('spt_rezult_decode_st2')->nullable();
            $table->integer('spt_rezult_decode_st3')->nullable();
            $table->integer('spt_rezult_decode_st4')->nullable();
            $table->integer('spt_rezult_decode_st5')->nullable();
            $table->integer('spt_rezult_decode_st6')->nullable();
            $table->integer('spt_rezult_decode_st7')->nullable();
            $table->integer('spt_rezult_decode_st8')->nullable();
            $table->integer('spt_rezult_decode_st9')->nullable();
            $table->integer('spt_rezult_decode_st10')->nullable();
            $table->integer('spt_rezult_decode_st11')->nullable();
            $table->integer('spt_rezult_decode_st12')->nullable();
            $table->integer('spt_rezult_decode_st13')->nullable();
            $table->integer('spt_rezult_decode_st14')->nullable();
            $table->integer('spt_rezult_decode_st15')->nullable();
            $table->integer('spt_rezult_decode_st16')->nullable();
            $table->integer('spt_rezult_decode_st17')->nullable();
            $table->integer('spt_rezult_decode_fk1')->nullable();
            $table->integer('spt_rezult_decode_fk2')->nullable();
            $table->integer('spt_rezult_decode_fk3')->nullable();
            $table->integer('spt_rezult_decode_type')->nullable();
            $table->integer('spt_rezult_decode_sex')->nullable();
            $table->integer('spt_rezult_decode_status')->nullable()->default(0);;
            $table->integer('spt_rezult_decode_mrsd')->nullable();
            $table->integer('spt_rezult_decode_offer')->nullable()->default(0);
            $table->integer('spt_rezult_decode_year')->nullable()->default(0);
            $table->integer('spt_rezult_decode_okrug')->nullable()->default(0);
            $table->integer('spt_rezult_decode_oo')->nullable()->default(0);
            $table->integer('spt_rezult_decode_oo_adres')->nullable()->default(0);
            $table->integer('spt_rezult_decode_klass_id')->nullable();
            $table->integer('spt_rezult_decode_fr_sum')->nullable()->default(0);
            $table->float('spt_rezult_decode_fr_sum_k')->nullable()->default(0);
            $table->integer('spt_rezult_decode_fz_sum')->nullable()->default(0);
            $table->float('spt_rezult_decode_kveripo')->nullable()->default(0);
            $table->float('spt_rezult_decode_irp')->nullable()->default(0);
      		$table->integer('spt_rezult_decode_kveripo_id')->default(0);
            $table->integer('spt_rezult_decode_irp_id')->default(0);
            $table->integer('spt_rezult_decode_group')->default(0);
            $table->string('spt_rezult_decode_rez',50)->nullable();
            $table->string('spt_rezult_decode_kod',100)->nullable();
		$table->timestamp('spt_rezult_decode_updated')->nullable();
        $table->timestamp('spt_rezult_decode_created')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_rezult_decode1');
    }
}
