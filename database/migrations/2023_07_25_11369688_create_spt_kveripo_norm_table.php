<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptkveriponormTable extends Migration
{
    public function up()
    {
        Schema::create('spt_kveripo_norm', function (Blueprint $table) {

        $table->id('spt_kveripo_norm_id');
        $table->float('spt_kveripo_norm_low')->nullable()->default(0);
        $table->float('spt_kveripo_norm_hi')->nullable()->default(0);
        $table->integer('spt_kveripo_norm_sex')->nullable()->default(0);
        $table->integer('spt_kveripo_norm_type')->nullable()->default(0);
        $table->string('spt_kveripo_norm_comment',250)->nullable();
		$table->integer('spt_kveripo_norm_status')->default(1);
            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_kveripo_norm');
    }
}
