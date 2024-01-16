<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOnlineParsOoATable extends Migration
{
    public function up()
    {
        Schema::create('online_pars_oo_a', function (Blueprint $table) {


		$table->integer('eo_id')->nullable();
		$table->string('eo_name',1000)->nullable();
		$table->string('xa_short_name',1000)->nullable();
		$table->string('eo_organiz_legal_id',50)->nullable();
		$table->string('eo_organiz_legal',128)->nullable();
		$table->string('eo_type_new_id',50)->nullable();
		$table->string('eo_type_new_name',300)->nullable();
		$table->string('eo_class_id',50)->nullable();
		$table->string('eo_class_name',300)->nullable();
		$table->string('get_eo_primary_address',1000)->nullable();
		$table->string('xa_email',100)->nullable();
		$table->string('xa_director',100)->nullable();
		$table->string('chief_position',100)->nullable();
		$table->string('eo_subordination_id',50)->nullable();
		$table->string('eo_subordination_name',1000)->nullable();
		$table->char('eo_financing_id',50)->nullable();
		$table->string('eo_financing_name',200)->nullable();
		$table->string('eo_district_id',50)->nullable();
		$table->string('eo_district_name',200)->nullable();
		$table->string('eo_uprava_id',50)->nullable();
		$table->string('eo_uprava_name',100)->nullable();
		$table->string('xa_comments',1000)->nullable();
		$table->string('xa_is_active',50)->nullable();
		$table->string('is_main_building',50)->nullable();
		$table->string('mrsd_ou',100)->nullable();
		$table->string('mrsd',100)->nullable();
		$table->string('xa_phone1',100)->nullable();
		$table->string('xa_own_phone1',100)->nullable();
		$table->string('xa_phone2',100)->nullable();
		$table->string('xa_own_phone2',100)->nullable();
		$table->string('xa_phone3',100)->nullable();
		$table->string('xa_own_phone3',100)->nullable();
		$table->string('metro1_station_simple_name',100)->nullable();
		$table->tinyInteger('actual')->nullable();
		$table->string('event_final_target_eos',200)->nullable();
		$table->string('event_final_target_eos_name',300)->nullable();
		$table->string('event_final_linked_eo',100)->nullable();
		$table->string('event_final_linked_eo_name',300)->nullable();
		$table->datetime('updated')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('oo_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('online_pars_oo_a');
    }
}
