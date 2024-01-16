<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptReports500Table extends Migration
{
    public function up()
    {
        Schema::create('spt_reports_500', function (Blueprint $table) {

		$table->id('spt_reports_500_id');
                   $table->string('F1',2000)->nullable();
            $table->string('F2',2000)->nullable();
            $table->string('F3',2000)->nullable();
            $table->string('F4',2000)->nullable();
            $table->string('F5',2000)->nullable();
            $table->string('F6',2000)->nullable();
            $table->string('F7',2000)->nullable();
            $table->string('F8',2000)->nullable();
            $table->string('F9',2000)->nullable();
            $table->string('F10',2000)->nullable();
            $table->string('F11',2000)->nullable();
            $table->string('F12',2000)->nullable();
            $table->string('F13',2000)->nullable();
            $table->string('F14',2000)->nullable();
            $table->string('F15',2000)->nullable();
            $table->string('F16',2000)->nullable();
            $table->string('F17',2000)->nullable();
            $table->string('F18',2000)->nullable();
            $table->string('F19',2000)->nullable();
            $table->string('F20',2000)->nullable();
            $table->string('F21',2000)->nullable();
            $table->string('F22',2000)->nullable();
            $table->string('F23',2000)->nullable();
            $table->string('F24',2000)->nullable();
            $table->string('F25',2000)->nullable();
            $table->string('F26',2000)->nullable();
            $table->string('F27',2000)->nullable();
            $table->string('F28',2000)->nullable();
            $table->string('F29',2000)->nullable();
            $table->string('F30',2000)->nullable();
            $table->string('F31',2000)->nullable();
            $table->string('F32',2000)->nullable();
            $table->string('F33',2000)->nullable();
            $table->string('F34',2000)->nullable();
            $table->string('F35',2000)->nullable();
            $table->string('F36',2000)->nullable();
            $table->string('F37',2000)->nullable();
            $table->string('F38',2000)->nullable();
            $table->string('F39',2000)->nullable();
            $table->string('F40',2000)->nullable();
            $table->string('F41',2000)->nullable();
            $table->string('F42',2000)->nullable();
            $table->string('F43',2000)->nullable();
            $table->string('F44',2000)->nullable();
            $table->string('F45',2000)->nullable();
            $table->string('F46',2000)->nullable();
            $table->string('F47',2000)->nullable();
            $table->string('F48',2000)->nullable();
            $table->string('F49',2000)->nullable();
            $table->string('F50',2000)->nullable();
            $table->string('F51',2000)->nullable();
            $table->string('F52',2000)->nullable();
            $table->string('F53',2000)->nullable();
            $table->string('F54',2000)->nullable();
            $table->string('F55',2000)->nullable();
            $table->string('F56',2000)->nullable();
            $table->string('F57',2000)->nullable();
            $table->string('F58',2000)->nullable();
            $table->string('F59',2000)->nullable();
            $table->string('F60',2000)->nullable();
            $table->string('F61',2000)->nullable();
            $table->string('F62',2000)->nullable();
            $table->string('F63',2000)->nullable();
            $table->string('F64',2000)->nullable();
            $table->string('F65',2000)->nullable();
            $table->string('F66',2000)->nullable();
            $table->string('F67',2000)->nullable();
            $table->string('F68',2000)->nullable();
            $table->string('F69',2000)->nullable();
            $table->string('F70',2000)->nullable();
            $table->string('F71',2000)->nullable();
            $table->string('F72',2000)->nullable();
            $table->string('F73',2000)->nullable();
            $table->string('F74',2000)->nullable();
            $table->string('F75',2000)->nullable();
            $table->string('F76',2000)->nullable();
            $table->string('F77',2000)->nullable();
            $table->string('F78',2000)->nullable();
            $table->string('F79',2000)->nullable();
            $table->string('F80',2000)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_reports_500');
    }
}
