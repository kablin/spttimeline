<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptStanTable extends Migration
{
    public function up()
    {
        Schema::create('spt_stan', function (Blueprint $table) {

		$table->id('spt_stan_id');
		$table->string('spt_stan_name',100);
		$table->string('spt_stan_comment',100)->nullable();
		$table->integer('spt_stan_status')->default(1);
        $table->integer('spt_stan_scale')->nullable();
        $table->integer('spt_stan_test_type')->nullable();
        $table->integer('spt_stan_sex')->nullable();
        $table->float('spt_stan_low')->nullable();
        $table->float('spt_stan_hi')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_stan');
    }
}
