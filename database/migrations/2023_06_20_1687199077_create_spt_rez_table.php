<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptRezTable extends Migration
{
    public function up()
    {
        Schema::create('spt_rez', function (Blueprint $table) {


		$table->integer('spt_rez_type');
		$table->integer('spt_rez_status');
		$table->string('spt_rez_client_id',100)->nullable()->default('NULL');
		$table->date('spt_rez_birthdate')->nullable();
		$table->date('spt_rez_test_date')->nullable();
		$table->datetime('spt_rez_time_begin')->nullable();
		$table->datetime('spt_rez_time_end')->nullable();
		$table->string('spt_rez_staff_id',11)->nullable()->default('NULL');
		$table->string('spt_rez_method',11)->nullable()->default('1');
		$table->string('spt_rez_unic',50)->nullable()->default('NULL');
		$table->string('spt_rez_vozrast',10)->nullable()->default('NULL');
		$table->string('spt_rez_sex',20)->nullable()->default('NULL');
		$table->string('spt_rez_klass',20);
		$table->integer('spt_rez_oo_id')->nullable()->default('0');
		$table->string('spt_rez_id_test',30);
		$table->integer('spt_rez_klass_id');
		$table->integer('spt_rez_kod_id')->nullable();
		$table->string('spt_rez_f1',20)->nullable()->default('NULL');
		$table->string('spt_rez_f2',20)->nullable()->default('NULL');
		$table->string('spt_rez_f3',20)->nullable()->default('NULL');
		$table->string('spt_rez_f4',20)->nullable()->default('NULL');
		$table->string('spt_rez_f5',20)->nullable()->default('NULL');
		$table->string('spt_rez_f6',20)->nullable()->default('NULL');
		$table->string('spt_rez_f7',20)->nullable()->default('NULL');
		$table->string('spt_rez_f8',20)->nullable()->default('NULL');
		$table->string('spt_rez_f9',20)->nullable()->default('NULL');
		$table->string('spt_rez_f10',20)->nullable()->default('NULL');
		$table->string('spt_rez_f11',20)->nullable()->default('NULL');
		$table->string('spt_rez_f12',20)->nullable()->default('NULL');
		$table->string('spt_rez_f13',20)->nullable()->default('NULL');
		$table->string('spt_rez_f14',20)->nullable()->default('NULL');
		$table->string('spt_rez_fr_mid',20)->nullable()->default('NULL');
		$table->string('spt_rez_fz_mid',20)->nullable()->default('NULL');
		$table->string('spt_rez_vvv',20)->nullable()->default('NULL');
		$table->string('spt_rez_rndo',20)->nullable()->default('NULL');
		$table->integer('spt_rez_fz_min')->nullable();
		$table->integer('spt_rez_fr_max')->nullable();
		$table->string('spt_rez_mmvt',20)->nullable()->default('NULL');
		$table->string('spt_rez_kc',20)->nullable()->default('NULL');
		$table->string('spt_rez_sjo',20)->nullable()->default('NULL');
		$table->string('spt_rez_ns',20)->nullable()->default('NULL');
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_rez_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_rez');
    }
}
