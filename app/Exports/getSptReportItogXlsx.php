<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use App\Models\msk_oo;
use App\Models\mrsd_info;
use App\Models\msk_okrug;
use App\Models\spt_api_oo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class getSptReportItogXlsx  implements FromCollection, WithHeadings
{

/*}
class getSptReportItogXlsx implements FromQuery, WithHeadings
{
  */
    use Exportable;

    public function collection()
    {
        $rep = new Collection;


//формируем массив

        $id_i = 1;
        //foreach([1,2,3,4] as $item) {
        $datar = spt_klass::SELECT( 'mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id',
            'ekis_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'), 'spt_year_id', 'spt_year_name',
            'spt_api_oo_s1 as ss1','spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
            ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_block','=','0')
            ->groupby('msk_oo_id', 'ekis_id','mrsd_num','okrug_name',  'spt_year_id', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
                'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5')
            ->orderby('msk_oo_name')->get();

                foreach($datar as $data) {
            /*
                 if (!$datar->ss1) { $ss1 = 0;} else {$ss1 = $datar->ss1;}
                 if (!$datar->ss2) { $ss2 = 0;} else {$ss2 = $datar->ss2;}
                 if (!$datar->ss3) { $ss3 = 0;} else {$ss3 = $datar->ss3;}
                 if (!$datar->sk1) { $sk1 = 0;} else {$sk1 = $datar->sk1;}
                 if (!$datar->sk2) { $sk2 = 0;} else {$sk2 = $datar->sk2;}
                 if (!$datar->sk3) { $sk3 = 0;} else {$sk3 = $datar->sk3;}
                 if (!$datar->sk4) { $sk4 = 0;} else {$sk4 = $datar->sk4;}
                 if (!$datar->sk5) { $sk5 = 0;} else {$sk5 = $datar->sk5;}
                 $F6 = $ss1 + $ss2 + $ss3 + $sk1 + $sk2 + $sk3 + $sk4 + $sk5;*/
         //   $F6 = $data->ss1 + $data->ss2 +$data->ss3 +$data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
            $F6 = $data['ss1'] + $data['ss2'] +$data['ss3'] +$data['sk1'] +$data['sk2'] +$data['sk3'] +$data['sk4'] +$data['sk5'];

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
                ->WHERE ('spt_kod_active','=','0')
                ->get()->count();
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
                ->WHERE ('spt_kod_active','=','0')
                ->get()->count();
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
                ->WHERE ('spt_kod_active','=','0')
                ->get()->count();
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
                ->WHERE ('spt_kod_active','=','0')
                ->get()->count();
            $F9 =  $data_nopos  +  $data_no13 ;
            $F10 =$F9/ $data->sum_pupil;
            $F7 = $data->sum_pupil -$data_nouse;
            if ($F6==0){$F8=0;} else {$F8 = $F7/$F6;}
            $F11 = $F7 -$F9; //подлежит
            $F12 = $F11 /$F7;
            $F13 =  $data_otkaz;//отказ
            $F14 = $data_otkaz/$F11;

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
                ->WHERE ('spt_rezult_status','=','2')
                ->get()->count();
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
            $F30 = 0;

            //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data['spt_year_name'],
                'F3' =>  $id_i,
                'F4' => $data['okrug_name'],
                'F5' => $data['msk_oo_name'],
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
                'F19' => $F19,
                'F20' => round($F20,0),
                'F21' => $F21,
                'F22' => round($F22,0),
                'F23' => $F23,
                'F24' => round($F24,0),
                'F25' => $F25,
                'F26' => round($F26,0),
                'F27' => $F27,
                'F28' => round($F28,0),
                'F29' => $F29,
                'F30' => round($F30,0)

            ]);

            $id_i = $id_i + 1;

        }
//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return ["ID", "УЧЕБНЫЙ ГОД", "№П/П", "ОКРУГ" ,"КОНТИНГЕНТ","ЗАПЛАНИРОВАНО К ОБРАБОТКЕ (ЧЕЛ)","%","НЕВОЗМОЖНО, НЕТ 13 ЛЕТ (ЧЕЛ)","%","ПОДЛЕЖИТ ТЕСТИРОВАНИЮ (ЧЕЛ)","%","ОФОРМИВШИХ ОТКАЗ ОТ УЧАСТИЯ (ЧЕЛ)","%", "ПРИНЯВШИХ УЧАСТИЕ В СПТ","%","НЕ ОТРАБОТАНО","%","ВЕРОЯТНОСТЬ РИСКОВОГО ПОВЕДЕНИЯ","%","ВПР","%","НИЗКАЯ ВЕРОЯТНОСТЬ","%","СРЕДНЯЯ ВЕРОЯТНОСТЬ","%","ВЫСОКАЯ ВЕРОЯТНОСТЬ","%","ВЫСОЧАЙШАЯ ВЕРОЯТНОСТЬ","%"];
    }


}
