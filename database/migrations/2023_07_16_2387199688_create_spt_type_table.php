<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptTypeTable extends Migration
{
    public function up()
    {
        Schema::create('spt_type', function (Blueprint $table) {

        $table->id('spt_type_id_type');
		$table->string('spt_type_type_name',150);
		$table->integer('spt_type_type_status')->default('1');
		$table->string('spt_type_type_comment',200)->nullable()->default('NULL');
		$table->string('spt_type_qnum',20);
            $table->timestamps();
            $table->softDeletes();



        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_type');
    }
}
