<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptCatTable extends Migration
{
    public function up()
    {
        Schema::create('spt_cat', function (Blueprint $table) {

		$table->id('spt_cat_id');
		$table->string('spt_cat_status',50)->nullable()->default('NULL');
		$table->string('spt_cat_q_type',11)->nullable()->default('NULL');
		$table->string('spt_cat_q_type_name',50)->nullable()->default('NULL');
		$table->string('spt_cat_rez_status',20)->nullable()->default('NULL');
		$table->string('spt_cat_a_name',25)->nullable()->default('NULL');
		$table->string('spt_cat_a_num',10)->nullable()->default('NULL');
		$table->string('spt_cat_metod',20)->nullable()->default('NULL');
		$table->string('spt_cat_factor',20)->nullable()->default('NULL');
		$table->string('spt_cat_test_method',50)->nullable()->default('NULL');
		$table->string('spt_cat_acc_status',50)->nullable()->default('NULL');
		$table->string('spt_cat_norma_status',50)->nullable()->default('NULL');
		$table->string('spt_cat_vozrast',50)->nullable()->default('NULL');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_cat');
    }
}
