<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use App\Models\Msk_oo;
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

class getSptReportAttXlsx  implements FromCollection, WithHeadings
{

    use Exportable;
    public $x1;
    public $x2;
    public $x3;
    public $x4;

    public function __construct($x1,$x2,$x3,$x4) {
        $this->x1 = $x1;
        $this->x2 = $x2;
        $this->x3 = $x3;
        $this->x4 = $x4;
        //$this->request['spt_klass_id'];
    }
    public function collection()
    {
        $rep = new Collection;
        $year_id = get_year_now();
if(!empty($this->x1)){
        $ooFilter = explode(',', $this->x1);}
else {
    $ooFilter =  $this->x1;
}
        $okrugFilter =  $this->x2;
        $mrsdFilter =  $this->x3;
        $adressFilter =  $this->x4;
//формируем массив

        $id_i = 1;

        $datar = spt_klass::SELECT( 'mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id',
            'ekis_id', 'spt_year_id', 'spt_year_name',
            'spt_api_oo_s1 as ss1','spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->JOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->JOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
            ->JOIN( 'mrsd_info', 'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->JOIN( 'msk_okrug', 'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->where('no_spt','=','2')
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_block','=','0')
            ->where('spt_api_oo_year','=',$year_id)
            ->where('spt_klass_u_year','=',$year_id);
              if ($ooFilter) $datar = $datar->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datar = $datar->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datar = $datar->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datar = $datar->where('spt_klass_oo_bd_id_adr', $adressFilter);
             $datar= $datar->groupby('msk_oo_id', 'ekis_id','mrsd_num','okrug_name',  'spt_year_id', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
                'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5');
             $datar= $datar->orderby('msk_oo_name')->get();

        //
                foreach($datar as $data) {

                    $datak = spt_klass::SELECT( DB::raw('SUM(spt_klass_kolvo) as sum_pupil'))
                        ->JOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                        ->where('spt_klass_status','=','1')
                        ->where('spt_klass_block','=','0')
                        ->where('spt_klass_oo_bd_id','=',$data['msk_oo_id'])
                        ->where('spt_klass_u_year','=',$year_id)->first();

            $F6 = $data['ss1'] + $data['ss2'] +$data['ss3'] +$data['sk1'] +$data['sk2'] +$data['sk3'] +$data['sk4'] +$data['sk5'];

//Не использовать + no13 + nopos
                    $datai = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->where('spt_kod_otkaz', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        //->where('spt_klass_rez_type', '1')
                             ->where(function ($q) {
                            $q->where('spt_kod_nopos', '1');
                            $q->orWhere('spt_kod_no13', '1');
                            $q->orwhere('spt_kod_nouse', '1');
                        })
                        ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $data['msk_oo_id']);
                    if ($ooFilter) $datai = $datai->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datai = $datai->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datai = $datai->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datai = $datai->where('spt_klass_oo_bd_id_adr', $adressFilter);
                    $datai = $datai->distinct();

                    $data_nouse = $datai->count();

                    $F7 = $datak['sum_pupil'] - $data_nouse;
       //$F7 = $data->sum_pupil - $data_nouse;
       if ($F6==0){$F8=0;} else {$F8 = 100*$F7/$F6;}

                    $datai = spt_rezult::select('spt_kod_id')
                        ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                        ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_rezult_status', '2')
                        ->where('spt_kod_active', '0')
                        ->where('spt_kod_nopos', '0')
                        ->where('spt_kod_no13', '0')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_otkaz', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id)
                        ->where('spt_klass_oo_bd_id', $data['msk_oo_id']);
                    if ($ooFilter) $datai = $datai->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datai = $datai->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datai = $datai->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datai = $datai->where('spt_klass_oo_bd_id_adr', $adressFilter);
                    $datai = $datai->distinct();

                    $F9 = $datai->count();


                    //Невозможно
                    $datai = spt_kod::select('spt_kod_id')
                        //  ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        //  ->where('spt_rezult_status','2')
                        ->where('spt_kod_active', '0')
                        ->where('spt_kod_nopos', '1')
                        ->where('spt_kod_no13', '0')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_otkaz', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id)
                        ->where('spt_klass_oo_bd_id', $data['msk_oo_id']);
                    if ($ooFilter) $datai = $datai->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datai = $datai->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datai = $datai->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datai = $datai->where('spt_klass_oo_bd_id_adr', $adressFilter);
                    $datai = $datai->distinct();
                    $nopos = $datai->count();


//Нет 13
                    $datai = spt_kod::select('spt_kod_id')
                        // ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        // ->where('spt_rezult_status','2')
                        ->where('spt_kod_active', '0')
                        ->where('spt_kod_nopos', '0')
                        ->where('spt_kod_no13', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_otkaz', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id)
                        ->where('spt_klass_oo_bd_id', $data['msk_oo_id']);
                    if ($ooFilter) $datai = $datai->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datai = $datai->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datai = $datai->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datai = $datai->where('spt_klass_oo_bd_id_adr', $adressFilter);
                    $datai = $datai->distinct();
                    $no13 = $datai->count();


                    $datai = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->where('spt_kod_nopos', '0')
                        ->where('spt_kod_no13', '0')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_otkaz', '1')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id)
                        ->where('spt_klass_oo_bd_id', $data['msk_oo_id']);
                    if ($ooFilter) $datai = $datai->whereIn('spt_klass_oo_bd_id', $ooFilter);
                    if ($okrugFilter) $datai = $datai->where('id_msk_okrug', $okrugFilter);
                    if ($mrsdFilter) $datai = $datai->where('id_mrsd_num', $mrsdFilter);
                    if ($adressFilter) $datai = $datai->where('spt_klass_oo_bd_id_adr', $adressFilter);
                    $datai = $datai->distinct();
                    $F11 = $datai->count();

//шкала лжи

                    $F13 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                        ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                        ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                        ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                        ->WHERE('spt_rezult_decode_year', '=', $year_id)
                        //->WHERE ('spt_klass_id', '=', $data['spt_klass_id'])
                        ->where('spt_klass_oo_bd_id', $data['msk_oo_id'])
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

//подлежит:
               $podl = $F7;//-$nopos -  $no13;
                    if ($podl==0){$F10=0;} else {$F10 = 100*$F9/$podl;}
                    if ($podl==0){$F12=0;} else {$F12 = 100*$F11/$podl;}
                    if ($podl==0){$F14=0;} else {$F14 = 100*$F13/$podl;}
                    //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data['spt_year_name'],
                'F3' =>  $data['mrsd_num'],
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
                'F14' => round($F14,0)
                ]);

            $id_i = $id_i + 1;

        }
//данные для шапки

     return $rep;
    }

    public function headings(): array
    {
        return ["№п/п",
            "Год",
            "МРСД",
            "Округ",
            "ОО",
            "Контингент (чел)",
            "Запланировано (чел)",
            "Запланировано % от контингента",
            "Принявших участие в СПТ кол.чел.",
            "Принявших участие в СПТ % от подлежащих тестированию",
            "Оформивших отказ от участия кол.чел.",
"Оформивших отказ % от подлежащих тестированию",
          "Шкала лжи",
"Шкала лжи отказ % от подлежащих тестированию"];
    }


}
