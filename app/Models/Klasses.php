<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SoftDeletes;
class Klasses extends Model
{
   // use HasFactory;
  protected $table = 'spt_klass';
  protected $primaryKey = 'spt_klass_id';

  public static function latest()
  {
    dump($data);
  }

  public function scopeWithCheckDate10($query)
  {
    $query->addSelect(['spt_check_date_10' => Spt_check::select('spt_check_date_10')
      ->whereColumn('spt_check_oo', 'spt_klass.id')
    ->latest()
    ->take(1)
    ])->withCasts(['spt_check_date_10' => 'datetime']);

  }
}
