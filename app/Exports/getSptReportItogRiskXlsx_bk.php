<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rep_list;
use App\Models\spt_reports;
use App\Models\spt_rezult;
use App\Models\spt_rezult_decode;
use App\Models\Msk_oo;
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

class getSptReportItogRiskXlsxBk  implements FromCollection, WithHeadings
{

/*}
class getSptReportItog2Xlsx implements FromQuery, WithHeadings
{
  */
    use Exportable;

    public function collection()
    {
        $rep = new Collection;


//формируем массив
        $dataklass = spt_rezult_decode::select('spt_rezult_decode_oo as oo','spt_rezult_decode_klass_id as klass_id')
            ->WHEREIN('spt_rezult_decode_rez',  ['Высочайшая вероятность', 'Высокая вероятность'])
            ->where('spt_rezult_decode_year', '=', get_year_now())
                ->distinct()
            ->orderby('spt_rezult_decode_oo','asc')
                ->get();
 if(!is_null($dataklass)) {
     $id_i = 1;
     foreach ($dataklass as $data) {

         $dataoo = Msk_oo::JOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
             ->JOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
             ->where('msk_oo_id','=',$data['oo'])
             ->first();
         $dataklass = spt_klass::where('spt_klass_id','=',$data['klass_id'])->first();
         $klass_count =  $dataklass->spt_klass_kolvo;
         $otkaz = 0;
         $nouse = 0;
         $no13 = 0;
         $nopos = 0;
         $all_count = 0;
         $itog_count = 0;
         $passed_count = 0;
         $klass_id = $data['klass_id'];
         $data_passed = spt_rezult::where('spt_rezult_klass_id', $klass_id)
             ->LEFTJoin('spt_kod', 'spt_rezult.spt_rezult_kod_id', '=', 'spt_kod.spt_kod_id')
             ->where(['spt_rezult.spt_rezult_status' => '2', 'spt_kod.spt_kod_active' => '0'])
             ->get();
         $passed_count = $data_passed->count();
         $data_otkaz = spt_kod::where('spt_kod_klass_id', $klass_id)
             ->where(['spt_kod.spt_kod_otkaz' => '1', 'spt_kod.spt_kod_active' => '0'])
             ->get();

         $otkaz = $data_otkaz->count();

         $data_nouse = spt_kod::where('spt_kod_klass_id', $klass_id)
             ->where(['spt_kod.spt_kod_nouse' => '1', 'spt_kod.spt_kod_active' => '0'])
             ->get();
         $nouse = $data_nouse->count();

         $data_no13 = spt_kod::where('spt_kod_klass_id', $klass_id)
             ->where(['spt_kod.spt_kod_no13' => '1', 'spt_kod.spt_kod_active' => '0'])
             ->get();
         $no13 = $data_no13->count();

         $data_nopos = spt_kod::where('spt_kod_klass_id', $klass_id)
             ->where(['spt_kod.spt_kod_nopos' => '1', 'spt_kod.spt_kod_active' => '0'])
             ->get();
         $nopos = $data_nopos->count();

         $data_allcount = spt_kod::where('spt_kod_klass_id', $klass_id)
             ->where(['spt_kod.spt_kod_active' => '0'])
             ->get();
         $all_count = $data_allcount->count();

         $count_1 = 0;
         $count_2 = 0;
         $count_3 = 0;
         $count_4 = 0;

         if (($klass_count-$nouse)!=0) {
             $pno13p = round(100 * ($no13 + $nopos) / ($klass_count - $nouse), 0);
         } else {
             $pno13p = 0;
         }
         if (($klass_count-$nouse)!=0) {
             $ppodl = round(100 * ($klass_count-$nouse-$no13-$nopos) / ($klass_count - $nouse), 0);
         } else {
             $ppodl = 0;
         }
         $podl = $klass_count-$nouse-$no13-$nopos;
         if ($podl!=0) {
             $potkaz = round(100 * ($otkaz) / ( $podl), 0);
         } else {
             $potkaz = 0;
         }
         if ($podl!=0) {
             $ppass = round(100 * ($passed_count) / ( $podl), 0);
         } else {
             $ppass = 0;
         }
         $cleft = $podl-$otkaz-$passed_count;
         if ($podl!=0) {
             $pleft = round(100 * ($cleft) / ( $podl), 0);
         } else {
             $pleft = 0;
         }
         $data_1 = spt_rezult_decode::WHERE('spt_rezult_decode_rez',  '=','Низкая вероятность')
             ->where('spt_rezult_decode_klass_id','=', $klass_id)
             ->where('spt_rezult_decode_status','=', '1')
             ->where('spt_rezult_decode_year', '=', get_year_now())
             ->get();
         $count_1 = $data_1->count();
         $data_2 = spt_rezult_decode::WHERE('spt_rezult_decode_rez',  '=','Средняя вероятность')
             ->where('spt_rezult_decode_status','=', '1')
             ->where('spt_rezult_decode_klass_id','=', $klass_id)
             ->where('spt_rezult_decode_year', '=', get_year_now())
             ->get();
         $count_2 = $data_2->count();
         $data_3 = spt_rezult_decode::WHERE('spt_rezult_decode_rez',  '=','Высокая вероятность')
             ->where('spt_rezult_decode_status','=', '1')
             ->where('spt_rezult_decode_klass_id','=', $klass_id)
             ->where('spt_rezult_decode_year', '=', get_year_now())
             ->get();
         $count_3 = $data_3->count();
         $data_4 = spt_rezult_decode::WHERE('spt_rezult_decode_rez',  '=','Высочайшая вероятность')
             ->where('spt_rezult_decode_status','=', '1')
             ->where('spt_rezult_decode_klass_id','=', $klass_id)
             ->where('spt_rezult_decode_year', '=', get_year_now())
             ->get();
         $count_4 = $data_4->count();
         if ($passed_count==0){
            $pcount_1 = '0';
             $pcount_2 = '0';
             $pcount_3 = '0';
             $pcount_4 = '0';
         } else {

             $pcount_1 = round(100 * ( $count_1) / ($passed_count), 0);
             $pcount_2 = round(100 * ( $count_2) / ($passed_count), 0);
             $pcount_3 = round(100 * ( $count_3) / ($passed_count), 0);
             $pcount_4 = round(100 * ( $count_4) / ($passed_count), 0);

         }
         //линию в коллекцию
         $rep->push((object)[
             'F1' => $id_i,
             'F2' => $dataoo['mrsd_num'],
             'F3' => $dataoo['okrug_name'],
             'F4' => $dataoo['msk_oo_name'],
             'F5' => $data['klass_id'],
             'F6' => $dataklass['spt_klass_oo_bd_id_adr_name'],
             'F7' => $dataklass['spt_klass_num']." ".$dataklass['spt_klass_liter'],
             'F8' => $klass_count-$nouse,
             'F9' => $no13+$nopos,
             'F10' => $pno13p,
             'F11' =>  $podl,
             'F12' => $ppodl,
             'F13' => $otkaz,
             'F14' => $potkaz,
             'F15' => $passed_count,
             'F16' => $ppass,
             'F17' => $cleft,
             'F18' => $pleft,
             'F19' => $count_1,
             'F20' => $pcount_1,
             'F21' => $count_2,
             'F22' => $pcount_2,
             'F23' => $count_3,
             'F24' => $pcount_3,
             'F25' => $count_4,
             'F26' => $pcount_4

         ]);

         $id_i = $id_i + 1;

     }
 }

        return $rep;
    }

    public function headings(): array
    {
        return ["№п/п","МРСД", "ОКРУГ" ,"OO","ID КЛАСС","АДРЕС","НОМЕР","ЗАПЛАНИРОВАНО К ОБРАБОТКЕ (ЧЕЛ)","НЕВОЗМОЖНО
        , НЕТ 13 ЛЕТ (ЧЕЛ)","%","ПОДЛЕЖИТ ТЕСТИРОВАНИЮ (ЧЕЛ)","%","ОФОРМИВШИХ ОТКАЗ ОТ УЧАСТИЯ (ЧЕЛ)","%"
            , "ПРИНЯВШИХ УЧАСТИЕ В СПТ","%","НЕ ОТРАБОТАНО","%","НИЗКАЯ ВЕРОЯТНОСТЬ","%"
            ,"СРЕДНЯЯ ВЕРОЯТНОСТЬ","%","ВЫСОКАЯ ВЕРОЯТНОСТЬ","%","ВЫСОЧАЙШАЯ ВЕРОЯТНОСТЬ","%"];
    }


}
