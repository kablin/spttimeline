<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Spt_check_question extends Model
{
  //  use HasFactory;

  protected $table = 'spt_check_question';
  protected $primaryKey = 'spt_check_question_id';

  public function check_q1r2($request)
  {
$checkq = Spt_check_question::where(['spt_check_question_status' => 1, 'spt_check_question_razdel' => 2, 'spt_check_question_npp' => 1, 'spt_check_question_u_year' => 8])
  ->first()
  ->Get();
return $checkq;
}
}
