<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptRezultTable extends Migration
{
    public function up()
    {
        Schema::create('spt_rezult', function (Blueprint $table) {
        $table->id('spt_rezult_id');
        $table->string('spt_rezult_id_test',30);
        $table->integer('spt_rezult_kod_id')->nullable();
        $table->integer('spt_rezult_klass_id');
        $table->integer('spt_rezult_type');
		$table->integer('spt_rezult_status');
		$table->string('spt_rezult_client_id',100)->nullable();
		$table->date('spt_rezult_birthdate')->nullable();
		$table->date('spt_rezult_test_date')->nullable();
		$table->datetime('spt_rezult_time_begin')->nullable();
		$table->datetime('spt_rezult_time_end')->nullable();
		$table->integer('spt_rezult_staff_id')->nullable();
		$table->string('spt_rezult_method',11)->nullable()->default(1);
		$table->string('spt_rezult_unic',50)->nullable();
		$table->string('spt_rezult_vozrast',10)->nullable();
		$table->string('spt_rezult_sex',20)->nullable();
		$table->string('spt_rezult_klass',20);
        $table->json('spt_rezult_array_start')->nullable();
        $table->json('spt_rezult_array_finish')->nullable();
		$table->integer('spt_rezult_oo_id')->nullable()->default(0);
		$table->string('spt_rezult_f1',20)->nullable();
		$table->string('spt_rezult_f2',20)->nullable();
		$table->string('spt_rezult_f3',20)->nullable();
		$table->string('spt_rezult_f4',20)->nullable();
		$table->string('spt_rezult_f5',20)->nullable();
		$table->string('spt_rezult_f6',20)->nullable();
		$table->string('spt_rezult_f7',20)->nullable();
		$table->string('spt_rezult_f8',20)->nullable();
		$table->string('spt_rezult_f9',20)->nullable();
		$table->string('spt_rezult_f10',20)->nullable();
		$table->string('spt_rezult_f11',20)->nullable();
		$table->string('spt_rezult_f12',20)->nullable();
		$table->string('spt_rezult_f13',20)->nullable();
		$table->string('spt_rezult_f14',20)->nullable();
        $table->string('spt_rezult_f15',20)->nullable();
        $table->string('spt_rezult_f16',20)->nullable();
        $table->string('spt_rezult_f17',20)->nullable();
		$table->string('spt_rezult_fr_mid',20)->nullable();
		$table->string('spt_rezult_fz_mid',20)->nullable();
		$table->string('spt_rezult_vvv',20)->nullable();
		$table->string('spt_rezult_rndo',20)->nullable();
		$table->integer('spt_rezult_fz_min')->nullable();
		$table->integer('spt_rezult_fr_max')->nullable();
		$table->string('spt_rezult_mmvt',20)->nullable();
		$table->string('spt_rezult_kc',20)->nullable();
		$table->string('spt_rezult_sjo',20)->nullable();
		$table->string('spt_rezult_ns',20)->nullable();
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_rezult');
    }
}
