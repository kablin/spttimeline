<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptsprirpTable extends Migration
{
    public function up()
    {
        Schema::create('spt_spr_irp', function (Blueprint $table) {

		$table->id('spt_spr_irp_id');
		$table->string('spt_spr_irp_group_num',100)->nullable()->default('NULL');
        $table->integer('spt_spr_irp_rez_norm')->default('0');
        $table->integer('spt_spr_irp_rez_kveripo')->default('0');
        $table->string('spt_spr_irp_probability',100)->nullable()->default('NULL');
        $table->string('spt_spr_irp_txt',3000)->nullable()->default('NULL');
        $table->integer('spt_spr_irp_status')->default('1');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_spr_irp');
    }
}
