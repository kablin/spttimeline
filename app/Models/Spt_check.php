<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spt_check extends Model
{
  protected $table = 'spt_check';
  protected $primaryKey = 'spt_check_id';

  //public $timestamps = false;
 // const CREATED_AT = 'creation_date';
 // const UPDATED_AT = 'last_update';
   // use HasFactory;

  public function check_water($request)
  {
    $oo = $request->id;

     // dump($request);
      //    $catc        = mysqli_query($link, "SELECT * FROM spt_check LEFT JOIN spt_year ON spt_check.spt_check_u_year = spt_year.spt_year_id where spt_check_status='1' and spt_check_oo = '".$gdata['msk_oo_id']."'  and  spt_check_question = '12' and spt_check_date_10 is not null ".$filtra." limit 1");

      $wateroo = Spt_check::select('spt_check_date_10','spt_check_10_link','spt_check_date_10_link','spt_check_date_rez','spt_check_date_10_gppc')
          ->where(['spt_check_status' => 1, 'spt_check_oo' => $oo, 'spt_check_question' => 12, 'spt_year_id' => 8])
          ->join('spt_year', 'spt_check.spt_check_u_year', '=', 'spt_year.spt_year_id')
          //->where('spt_check_date_10', '!=', Null)
        -> first()
          ->Get();
      return $wateroo; //->spt_check_date_10;

  }

  public function scopeWithWaters($query)
  {

    $query->addSelect(['spt_check_date_10' => Spt_check::select('spt_check_date_10') //'spt_check_date_10_gppc'
  ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
    ->latest()
    ->take(1)
    ])->withCasts(['spt_check_date_10' => 'datetime']);
  }

}




