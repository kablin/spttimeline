<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSptNewsTable extends Migration
{
    public function up()
    {
        Schema::create('spt_news', function (Blueprint $table) {

				$table->string('spt_news_short',200)->nullable()->default('NULL');
		$table->string('spt_news_full',10000)->nullable()->default('NULL');
		$table->string('spt_news_link1',200)->nullable()->default('NULL');
		$table->string('spt_news_link2',200)->nullable()->default('NULL');
		$table->string('spt_news_link_f',200)->nullable()->default('NULL');
		$table->string('spt_news_link3',200)->nullable()->default('NULL');
		$table->tinyInteger('spt_news_status')->nullable()->default('1');
		$table->string('spt_news_file_name',500)->nullable()->default('NULL');
		$table->tinyInteger('spt_news_file')->nullable()->default('1');
		$table->tinyInteger('spt_news_pub')->nullable()->default('0');
		$table->date('spt_news_date')->nullable();
		$table->datetime('spt_news_date_create')->nullable();
            $table->timestamps();
            $table->softDeletes();
		$table->id('spt_news_id');

        });
    }

    public function down()
    {
        Schema::dropIfExists('spt_news');
    }
}
