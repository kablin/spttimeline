<?php

namespace App\Models;


use App\Http\Controllers\DecodeController;
use Illuminate\Database\Eloquent\Model;
use SoftDeletes;

class spt_klass extends Model
{

  protected $table = 'spt_klass';
  protected $primaryKey = 'spt_klass_id';
   // protected $appends = ['progress'];



   // public function getProgressAttribute()
   // {
   //     return json_decode(KlassController::getKlassProgress($this->spt_klass_id))->percent;
   // }


}
