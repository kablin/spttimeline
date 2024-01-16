<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptArrivedTable extends Migration
{
    public function up()
    {
        Schema::create('spt_arrived', function (Blueprint $table) {

				$table->tinyInteger('spt_arrived_block')->default('0');
		$table->string('spt_arrived_name',150)->nullable()->default('NULL');
		$table->string('spt_arrived_kod',150)->nullable()->default('NULL');
		$table->integer('spt_arrived_vozrast_id')->nullable();
		$table->integer('spt_arrived_kod_id')->nullable();
		$table->string('spt_arrived_op_name_end',200)->nullable()->default('NULL');
		$table->string('spt_arrived_op_name_start',200)->nullable()->default('NULL');
		$table->integer('spt_arrived_oo_id')->nullable();
		$table->integer('spt_arrived_oo_ekis_id')->nullable();
		$table->string('spt_arrived_oo_name',500)->nullable()->default('NULL');
		$table->integer('spt_arrived_klass_id')->nullable();
		$table->integer('spt_arrived_oo_adres_id')->nullable();
		$table->string('spt_arrived_oo_adres',400)->nullable()->default('NULL');
		$table->integer('spt_arrived_group_type_end')->nullable();
		$table->string('spt_arrived_group_type_start',100)->nullable()->default('NULL');
		$table->string('spt_arrived_group_end',200)->nullable()->default('NULL');
		$table->string('spt_arrived_group_start',200)->nullable()->default('NULL');
		$table->string('spt_arrived_klass_end',50)->nullable()->default('NULL');
		$table->string('spt_arrived_course_start',200)->nullable()->default('NULL');
		$table->longtext('spt_arrived_comment')->nullable()->default('NULL');
		$table->longtext('spt_arrived_actions')->nullable()->default('NULL');
		$table->string('spt_arrived_pps',10)->nullable()->default('NULL');
		$table->string('spt_arrived_add_edu',100)->nullable()->default('NULL');
		$table->string('spt_arrived_plan_ir',100)->nullable()->default('NULL');
		$table->string('spt_arrived_correction',10)->nullable()->default('NULL');
		$table->longtext('spt_arrived_adapt_event_1')->nullable()->default('NULL');
		$table->longtext('spt_arrived_adapt_event_2')->nullable()->default('NULL');
		$table->longtext('spt_arrived_adapt_event_3')->nullable()->default('NULL');
		$table->longtext('spt_arrived_adapt_event_4')->nullable()->default('NULL');
		$table->longtext('spt_arrived_other_pps');
		$table->datetime('spt_arrived_date_create')->nullable();
		$table->datetime('spt_arrived_date_edited')->nullable();
		$table->string('spt_arrived_creator',50)->nullable()->default('NULL');
		$table->string('spt_arrived_editor',50)->nullable()->default('NULL');
		$table->integer('spt_arrived_u_year_start')->nullable();
		$table->integer('spt_arrived_u_year_end')->nullable();
		$table->string('spt_arrived_unic',50)->nullable()->default('NULL');
		$table->date('spt_arrived_control_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_arrived_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_arrived');
    }
}
