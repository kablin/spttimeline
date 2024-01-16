<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use App\Models\msk_oo;
use App\Models\mrsd_info;
use App\Models\msk_okrug;
use App\Models\spt_api_oo;
use App\Models\spt_rezult_decode;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class getSptReportSchoolItogXlsx implements FromCollection, WithHeadings
{

/*}
class getSptReportItogXlsx implements FromQuery, WithHeadings
{
  */
    use Exportable;

    public function collection()
    {
     //   $rep = new Collection;


//формируем массив

        $id_i = 1;
        $user_oo = 0;
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $user_oo = get_user_oo($userId);
        }
        $rep = new Collection;

//формируем массив

        $id_i = 1;
      //  $currentPage = $request->get('currentPage');
      //  $perPage = $request->get('perPage');
      //  $ooFilter = $request->input('ooFilter');
      //  $testFilter = $request->input('testFilter');
     //   $q = $request->input('q');


//шапка
        $data = spt_klass::SELECT( 'mrsd_num','okrug_name', 'msk_oo_name','spt_type_type_name','msk_oo_id',
            'ekis_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'), 'spt_year_id', 'spt_year_name',
            'spt_api_oo_s1 as ss1','spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
            ->LEFTJOIN( 'spt_type',  'spt_klass.spt_klass_rez_type','spt_type.spt_type_id_type')
            ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->WHERE ('spt_year_id', '=', get_year_now())
            ->WHERE ('spt_api_oo_year', '=', get_year_now())
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_oo_bd_id','=',$user_oo)
            ->where('spt_klass_block','=','0');
     //   if ($ooFilter)   $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
     //   if ($testFilter)   $data = $data->where('spt_klass_rez_type', $testFilter);
     //   if (!is_null($q)) $data = $data->where('spt_klass_oo_bd_id_adr_name', 'ILIKE', "%{$q}%");
        $data = $data->groupby('msk_oo_id', 'ekis_id','mrsd_num','okrug_name', 'msk_oo_name','spt_type_type_name', 'spt_year_id', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
            'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5')
            ->first();
        //->orderby('msk_oo_name')->get();
        if ($data){
            //foreach($datar as $data) {

            $F6 = $data->ss1 + $data->ss2 +$data->ss3 +$data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
        /*
         if($testFilter == 1){
                $F6 = $data->ss1 ;
            } ;
            if($testFilter == 2){
                $F6 = $data->ss2 + $data->ss3 ;
            } ;
            if($testFilter == 3){
                $F6 = $data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
            } ;
            */
            $data_nouse = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '1')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
         //   if ($testFilter)   $data_nouse= $data_nouse->where('spt_klass_rez_type', $testFilter);
            $data_nouse= $data_nouse->get()->count();
            $data_no13 = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '1')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
          //  if ($testFilter)   $data_no13= $data_no13->where('spt_klass_rez_type', $testFilter);
            $data_no13= $data_no13->get()->count();
            $data_nopos = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '1')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
       //     if ($testFilter)   $data_nopos= $data_nopos->where('spt_klass_rez_type', $testFilter);
            $data_nopos= $data_nopos->get()->count();
            $data_otkaz = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '1')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
        //    if ($testFilter)   $data_otkaz= $data_otkaz->where('spt_klass_rez_type', $testFilter);
            $data_otkaz= $data_otkaz->get()->count();
            $F9 =  $data_nopos  +  $data_no13 ;
            $F10 =100*$F9/ $data->sum_pupil;
            $F7 = $data->sum_pupil -$data_nouse;
            if ($F6==0){$F8=0;} else {$F8 = 100*$F7/$F6;}

            $F11 = $F7 -$F9; //подлежит
            //if ($F11==0){$F8=0;} else {$F8 = 100*$F7/$F11;}
            if ($F7 == 0) {$F12 = 0;} else {$F12 = 100 * $F11 / $F7; }
            $F13 =  $data_otkaz;//отказ
            if ($F11 == 0) { $F14 = 0; } else { $F14 = 100 * $data_otkaz / $F11; }

            $data_prin = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_klass', 'spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->distinct()
                ->get()->count();

            $F15 = $data_prin;//приняли участие

            if ($F11 == 0) {
                $F16 = 0;
            } else {
                $F16 = 100 * $data_prin / $F11;
            }


            $F17 = $F11 - $F13- $F15;//не отработано
            if ($F11 == 0) {
                $F18 = 0;
            } else {
                $F18 = 100 * $F17 / $F11;
            }

            $data_dec_1 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id',)
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1'])
                ->distinct()
                ->get()->count();

            $data_dec_2 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8'])
                ->distinct()
                ->get()->count();
            $data_dec_3 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '9')
                ->distinct()
                ->get()->count();
            $data_dec_4 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '10')
                ->distinct()
                ->get()->count();
            $data_f33 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->whereColumn('spt_rezult_decode_fr_sum',  '!=', 'spt_rezult_decode_fr_sum_k')
                ->distinct()
                ->get()->count();
            $F19 = 0;//вероятность рискового поведения
            $F20 = 0;
            $F21 = $data_dec_1 + $data_dec_2 + $data_dec_3 + $data_dec_4;//ВПР
            $F22 = 0;
            $F23 = $data_dec_1;//Низкая
            if ($F21 == 0) {
                $F24 = 0;
            } else {
                $F24 = 100 * $F23 / $F21;
            }

            $F25 = $data_dec_2;//средняя
            if ($F21 == 0) {
                $F26 = 0;
            } else {
                $F26 = 100 * $F25 / $F21;
            }
            $F27 = $data_dec_3;//высокая

            if ($F21 == 0) {
                $F28 = 0;
            } else {
                $F28 = 100 * $F27 / $F21;
            }
            $F29 = $data_dec_4;//высочайшая
            if ($F21 == 0) {
                $F30 = 0;
            } else {
                $F30 = 100 * $F29 / $F21;
            }
            $F33 = $data_f33;//высочайшая
            if ($F11 == 0) {
                $F34 = 0;
            } else {
                $F34 = 100 * $F33 / $F11;
            }

            $F8 = round($F8, 0);
            $F10 = round($F10, 0);
            $F12 = round($F12, 0);
            $F14 = round($F14, 0);
            $F16 = round($F16, 0);
            $F18 = round($F18, 0);
            $F20 = round($F20, 0);
            $F22 = round($F22, 0);
            $F24 = round($F24, 0);
            $F26 = round($F26, 0);
            $F28 = round($F28, 0);
            $F30 = round($F30, 0);
            $F34 = round($F34, 0);
            /*
                $data_prin = spt_rezult::SELECT('spt_rezult_id')
                            ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_rezult.spt_rezult_kod_id')
                            ->leftjoin( 'spt_klass','spt_klass.spt_klass_id','spt_rezult.spt_rezult_klass_id')
                            ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                            ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                            ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                            ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                            ->WHERE ('spt_year_id', '=', get_year_now())
                            ->WHERE ('spt_kod_otkaz', '=', '0')
                            ->WHERE ('spt_kod_nouse', '=', '0')
                            ->WHERE ('spt_kod_nopos', '=', '0')
                            ->WHERE ('spt_kod_no13', '=', '0')
                            ->WHERE ('spt_klass_block','=','0')
                            ->WHERE ('spt_kod_active','=','0')
                            ->WHERE ('spt_rezult_status','=','2');
                        if ($testFilter)   $data_prin= $data_prin->where('spt_klass_rez_type', $testFilter);
                        $data_prin= $data_prin->get()->count();
                        $F15 = $data_prin;//приняли участие
                        $F16 = $data_prin/$F11;
                        $F17 = $F11-$F13;//не отработано
                        $F18 = $F17/$F11;
                        $F19 = 0;//вероятность рискового поведения
                        $F20 = 0;
                        $F21 = 0;//ВПР
                        $F22 = 0;
                        $F23 = 0;//Низкая
                        $F24 = 0;
                        $F25 = 0;//средняя
                        $F26 = 0;
                        $F27 = 0;//высокая
                        $F28 = 0;
                        $F29 = 0;//высочайшая
                        $F30 = 0;*/

            //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data->spt_year_name,
                'F3' =>  $id_i,
                'F4' => $data->okrug_name,
                'F5' => $data->msk_oo_name,
                'F51' => "",
                'F52' => "",
                'F53' => "",
                'F6' => $F6,
                'F7' => $F7,
                'F8' => round($F8, 0),
                'F9' => $F9,
                'F10' => round($F10,0),
                'F11' => $F11,
                'F12' => round($F12,0),
                'F13' => $F13,
                'F14' => round($F14,0),
                'F15' => $F15,
                'F16' => round($F16,0),
                'F17' => $F17,
                'F18' => round($F18,0),
                /*'F19' => $F19,
                'F20' => round($F20,0),
                'F21' => $F21,
                'F22' => round($F22,0),*/
                'F23' => $F23,
                'F24' => round($F24,0),
                'F25' => $F25,
                'F26' => round($F26,0),
                'F27' => $F27,
                'F28' => round($F28,0),
                'F29' => $F29,
                'F30' => round($F30,0),
                'F33' => $F33,
                'F34' => round($F34,0)
            ]);

            $id_i = $id_i + 1;

        }else {
            $data['ERROR'] = 'не получены параметры1';

        }


//--тело


        $datar = spt_klass::SELECT( 'mrsd_num', 'okrug_name', 'msk_oo_name','spt_klass_oo_bd_id_adr','spt_klass_oo_bd_id_adr_name', 'msk_oo_id',
            'ekis_id','spt_klass_id', 'spt_klass_num','spt_klass_liter','spt_type_type_name','spt_klass_kolvo as sum_pupil', 'spt_year_id', 'spt_year_name')
            ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
            ->LEFTJOIN( 'spt_type',  'spt_klass.spt_klass_rez_type','spt_type.spt_type_id_type')
            ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->WHERE ('spt_year_id', '=', get_year_now())
            ->WHERE ('spt_api_oo_year', '=', get_year_now())
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_oo_bd_id','=',$user_oo)
            ->where('spt_klass_block','=','0');
     //   if ($ooFilter)   $datar = $datar->where('spt_klass_oo_bd_id', $ooFilter);
    //    if ($testFilter)   $datar = $datar->where('spt_klass_rez_type', $testFilter);
    //    if (!is_null($q)) $datar = $datar->where('spt_klass_oo_bd_id_adr_name', 'ILIKE', "%{$q}%");
        $datar = $datar->groupby('spt_klass_id','spt_klass_num','spt_klass_liter','spt_type_type_name','spt_klass_oo_bd_id_adr','spt_klass_oo_bd_id_adr_name','msk_oo_id', 'ekis_id','mrsd_num','okrug_name',  'spt_year_id')
            ->orderby('spt_klass_id')->get();

        foreach($datar as $data) {

            $F6 = "";

            $data_nouse = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '1')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
      //      if ($testFilter)   $data_nouse= $data_nouse->where('spt_klass_rez_type', $testFilter);
            $data_nouse= $data_nouse->get()->count();
            $data_no13 = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '1')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
        //    if ($testFilter)   $data_no13= $data_no13->where('spt_klass_rez_type', $testFilter);
            $data_no13= $data_no13->get()->count();
            $data_nopos = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '1')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
         //   if ($testFilter)   $data_nopos= $data_nopos->where('spt_klass_rez_type', $testFilter);
            $data_nopos= $data_nopos->get()->count();
            $data_otkaz = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_kod_otkaz', '=', '1')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
         //   if ($testFilter)   $data_otkaz= $data_otkaz->where('spt_klass_rez_type', $testFilter);
            $data_otkaz= $data_otkaz->get()->count();
            $F9 =  $data_nopos  +  $data_no13 ;
            $F10 =100*$F9/ $data->sum_pupil;
            $F7 = $data->sum_pupil -$data_nouse;
            //if ($F6==0){$F8=0;} else {$F8 = 100*$F7/$F6;}
            $F11 = $F7 -$F9; //подлежит
            // if ($F11==0){$F8=0;} else {$F8 = 100*$F7/$F11;}
            $F8="-";
            if ($F7 == 0) {$F12 = 0;} else {$F12 = 100 * $F11 / $F7; }
            $F13 =  $data_otkaz;//отказ
            if ($F11 == 0) { $F14 = 0; } else { $F14 = 100 * $data_otkaz / $F11; }

            $data_prin = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_klass', 'spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->distinct()
                ->get()->count();

            $F15 = $data_prin;//приняли участие

            if ($F11 == 0) {
                $F16 = 0;
            } else {
                $F16 = 100 * $data_prin / $F11;
            }


            $F17 = $F11 - $F13- $F15;//не отработано
            if ($F11 == 0) {
                $F18 = 0;
            } else {
                $F18 = 100 * $F17 / $F11;
            }

            $data_dec_1 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id',)
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1'])
                ->distinct()
                ->get()->count();

            $data_dec_2 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8'])
                ->distinct()
                ->get()->count();
            $data_dec_3 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '9')
                ->distinct()
                ->get()->count();
            $data_dec_4 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '10')
                ->distinct()
                ->get()->count();
            $F19 = 0;//вероятность рискового поведения
            $F20 = 0;
            $F21 = $data_dec_1 + $data_dec_2 + $data_dec_3 + $data_dec_4;//ВПР
            $F22 = 0;
            $F23 = $data_dec_1;//Низкая
            if ($F21 == 0) {
                $F24 = 0;
            } else {
                $F24 = 100 * $F23 / $F21;
            }

            $F25 = $data_dec_2;//средняя
            if ($F21 == 0) {
                $F26 = 0;
            } else {
                $F26 = 100 * $F25 / $F21;
            }
            $F27 = $data_dec_3;//высокая

            if ($F21 == 0) {
                $F28 = 0;
            } else {
                $F28 = 100 * $F27 / $F21;
            }
            $F29 = $data_dec_4;//высочайшая
            if ($F21 == 0) {
                $F30 = 0;
            } else {
                $F30 = 100 * $F29 / $F21;
            }
            $data_f33 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->whereColumn('spt_rezult_decode_fr_sum',  '!=', 'spt_rezult_decode_fr_sum_k')
                ->distinct()
                ->get()->count();
            $F33 = $data_f33;
             if ($F11 == 0) {
                $F34 = 0;
            } else {
                $F34 = 100 * $F33 / $F11;
            }
            $F10 = round($F10, 0);
            $F12 = round($F12, 0);
            $F14 = round($F14, 0);
            $F16 = round($F16, 0);
            $F18 = round($F18, 0);
            $F20 = round($F20, 0);
            $F22 = round($F22, 0);
            $F24 = round($F24, 0);
            $F26 = round($F26, 0);
            $F28 = round($F28, 0);
            $F30 = round($F30, 0);
            $F34 = round($F34, 0);
            /*  $data_prin = spt_rezult::SELECT('spt_rezult_id')
                  ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_rezult.spt_rezult_kod_id')
                  ->leftjoin( 'spt_klass','spt_klass.spt_klass_id','spt_rezult.spt_rezult_klass_id')
                  ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                  ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                  ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                  ->WHERE ('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                  ->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                  ->WHERE ('spt_year_id', '=', get_year_now())
                  ->WHERE ('spt_kod_otkaz', '=', '0')
                  ->WHERE ('spt_kod_nouse', '=', '0')
                  ->WHERE ('spt_kod_nopos', '=', '0')
                  ->WHERE ('spt_kod_no13', '=', '0')
                  ->WHERE ('spt_klass_block','=','0')
                  ->WHERE ('spt_kod_active','=','0')
                  ->WHERE ('spt_rezult_status','=','2');
              if ($testFilter)   $data_prin= $data_prin->where('spt_klass_rez_type', $testFilter);
              $data_prin= $data_prin->get()->count();
              $F15 = $data_prin;//приняли участие
              $F16 = 100*$data_prin/$F11;
              $F17 = $F11-$F13;//не отработано
              $F18 = 100*$F17/$F11;
              $F19 = 0;//вероятность рискового поведения
              $F20 = 0;
              $F21 = 0;//ВПР
              $F22 = 0;
              $F23 = 0;//Низкая
              $F24 = 0;
              $F25 = 0;//средняя
              $F26 = 0;
              $F27 = 0;//высокая
              $F28 = 0;
              $F29 = 0;//высочайшая
              $F30 = 0;*/

            //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data->spt_year_name,
                'F3' =>  $id_i,
                'F4' => $data->okrug_name,
                'F5' => $data->msk_oo_name,
                'F51' => $data->spt_klass_oo_bd_id_adr_name,
                'F52' => $data->spt_klass_num.$data->spt_klass_liter,
                'F53' => $data->spt_type_type_name,
                'F6' => $F6,
                'F7' => $F7,
                'F8' => $F8,
                'F9' => $F9,
                'F10' => round($F10,0),
                'F11' => $F11,
                'F12' => round($F12,0),
                'F13' => $F13,
                'F14' => round($F14,0),
                'F15' => $F15,
                'F16' => round($F16,0),
                'F17' => $F17,
                'F18' => round($F18,0),
                /*'F19' => $F19,
                'F20' => round($F20,0),
                'F21' => $F21,
                'F22' => round($F22,0),*/
                'F23' => $F23,
                'F24' => round($F24,0),
                'F25' => $F25,
                'F26' => round($F26,0),
                'F27' => $F27,
                'F28' => round($F28,0),
                'F29' => $F29,
                'F30' => round($F30,0),
                'F33' => $F33,
                'F34' => round($F34,0)

            ]);

            $id_i = $id_i + 1;

        }
//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return ["ID", "УЧЕБНЫЙ ГОД", "№П/П", "ОКРУГ" ,"ОО","АДРЕС","КЛАСС","ТИП ТЕСТА","КОНТИНГЕНТ","ЗАПЛАНИРОВАНО К ОБРАБОТКЕ (ЧЕЛ)","%","НЕВОЗМОЖНО, НЕТ 13 ЛЕТ (ЧЕЛ)","%","ПОДЛЕЖИТ ТЕСТИРОВАНИЮ (ЧЕЛ)","%","ОФОРМИВШИХ ОТКАЗ ОТ УЧАСТИЯ (ЧЕЛ)","%", "ПРИНЯВШИХ УЧАСТИЕ В СПТ","%","НЕ ОТРАБОТАНО","%","НИЗКАЯ ВЕРОЯТНОСТЬ","%","СРЕДНЯЯ ВЕРОЯТНОСТЬ","%","ВЫСОКАЯ ВЕРОЯТНОСТЬ","%","ВЫСОЧАЙШАЯ ВЕРОЯТНОСТЬ","%","ШКАЛА ЛЖИ","%"];
    }


}
