<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptNormaDailyTable extends Migration
{
    public function up()
    {
        Schema::create('spt_norma_daily', function (Blueprint $table) {
            $table->id('spt_norma_daily_id');
            $table->float('spt_norma_daily_mid')->nullable()->default(0);
            $table->float('spt_norma_daily_min')->nullable()->default(0);
            $table->float('spt_norma_daily_max')->nullable()->default(0);
            $table->integer('spt_norma_daily_type_id')->default(0);
            $table->date('spt_norma_daily_date')->nullable();
            $table->string('spt_norma_daily_comment',200)->nullable()->default('NULL');
            $table->float('spt_norma_daily_n1')->nullable()->default(0);
            $table->float('spt_norma_daily_n2')->nullable()->default(0);
            $table->float('spt_norma_daily_n0')->nullable()->default(0);
            $table->float('spt_norma_daily_n100')->nullable()->default(0);
            $table->json('spt_norma_daily_json')->nullable();

            $table->timestamps();
            $table->softDeletes();


        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_norma_daily');
    }
}
