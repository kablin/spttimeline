<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptNormaListTable extends Migration
{
    public function up()
    {
        Schema::create('spt_norma_list', function (Blueprint $table) {


		$table->string('spt_norma_list_comment',50)->nullable()->default('NULL');
		$table->date('spt_norma_list_date')->nullable();
		$table->string('spt_norma_list_date_start',50)->nullable()->default('NULL');
		$table->string('spt_norma_list_date_end',50)->nullable()->default('NULL');
		$table->integer('spt_norma_list_year')->nullable();
		$table->string('spt_norma_list_sex',20)->nullable()->default('NULL');
		$table->integer('spt_norma_list_type')->nullable();
		$table->string('spt_norma_list_klass',50)->nullable()->default('NULL');
		$table->string('spt_norma_list_kolvo',30)->nullable()->default('NULL');
		$table->integer('spt_norma_list_status')->nullable();
		$table->integer('spt_norma_list_user')->nullable();
		$table->string('spt_norma_list_ras',50)->nullable();
		$table->string('spt_norma_list_unic',50)->nullable();
		$table->integer('spt_norma_list_ras_type')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_norma_list_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_norma_list');
    }
}
