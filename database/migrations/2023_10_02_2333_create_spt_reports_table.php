<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptReportsTable extends Migration
{
    public function up()
    {
        Schema::create('spt_reports', function (Blueprint $table) {

		$table->id('spt_reports_id');
        $table->integer('spt_reports_type')->default('1');
        $table->integer('spt_rep_list_id')->default('1');

            $table->string('F1',100)->nullable();
            $table->string('F2',100)->nullable();
            $table->string('F3',100)->nullable();
            $table->string('F4',100)->nullable();
            $table->string('F5',1100)->nullable();
            $table->string('F6',1100)->nullable();
            $table->string('F7',1100)->nullable();
            $table->string('F8',1100)->nullable();
            $table->string('F9',100)->nullable();
            $table->string('F10',100)->nullable();
            $table->string('F11',100)->nullable();
            $table->string('F12',100)->nullable();
            $table->string('F13',100)->nullable();
            $table->string('F14',100)->nullable();
            $table->string('F15',100)->nullable();
            $table->string('F16',100)->nullable();
            $table->string('F17',100)->nullable();
            $table->string('F18',100)->nullable();
            $table->string('F19',100)->nullable();
            $table->string('F20',100)->nullable();
            $table->string('F21',100)->nullable();
            $table->string('F22',100)->nullable();
            $table->string('F23',100)->nullable();
            $table->string('F24',100)->nullable();
            $table->string('F25',100)->nullable();
            $table->string('F26',100)->nullable();
            $table->string('F27',100)->nullable();
            $table->string('F28',100)->nullable();
            $table->string('F29',100)->nullable();
            $table->string('F30',100)->nullable();
        //$table->string('spt_rep_list_name',100);
        //$table->timestamp('spt_rep_list_date');
		//$table->string('spt_rep_list_comment',100)->nullable();
		//$table->integer('spt_rep_list_status')->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_reports');
    }
}
