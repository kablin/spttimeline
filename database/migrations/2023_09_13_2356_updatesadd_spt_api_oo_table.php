<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('spt_api_oo', function (Blueprint $table) {


            $table->Integer('spt_api_oo_s1')->default('0');

            $table->Integer('spt_api_oo_s2')->default('0');

            $table->Integer('spt_api_oo_s3')->default('0');


            $table->Integer('spt_api_oo_k1')->default('0');

            $table->Integer('spt_api_oo_k2')->default('0');

            $table->Integer('spt_api_oo_k3')->default('0');

            $table->Integer('spt_api_oo_k4')->default('0');

            $table->Integer('spt_api_oo_k5')->default('0');
            $table->Integer('spt_api_oo_ekis_id')->default('0');

        });
    }

    public function down()
    {
        Schema::table('spt_api_oo', function (Blueprint $table) {

            $table->dropColumn('spt_api_oo_s1');

            $table->dropColumn('spt_api_oo_s2');

            $table->dropColumn('spt_api_oo_s3');


            $table->dropColumn('spt_api_oo_k1');

            $table->dropColumn('spt_api_oo_k2');

            $table->dropColumn('spt_api_oo_k3');

            $table->dropColumn('spt_api_oo_k4');

            $table->dropColumn('spt_api_oo_k5');
            $table->dropColumn('spt_api_oo_ekis_id');


        });
    }

};
