<?php
namespace App\Exports;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use Illuminate\Http\Request;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;


class getJ2_red2xlsx  implements FromCollection, WithHeadings
{
    use Exportable;
    protected $kod;
    public function __construct($kod) {
if (!is_null($kod)) {
    $this->kod = $kod;
} else {
    $this->kod = 100;
}
    }
    public function collection()
    {
        $rep = new Collection;
//1- подсчет показателя по всем оо в цикле -> пуш в коллекцию по критерию
        $rez1kg = spt_klass::SELECT('msk_oo_id', 'ekis_id', 'spt_year_id','msk_oo_name','okrug_name','mrsd_num', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'),
            'spt_api_oo_s1 as ss1', 'spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
            ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
            ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
            ->LEFTJOIN('spt_api_oo', 'msk_oo.ekis_id', 'spt_api_oo.spt_api_oo_ekis_id')
            ->WHERE('spt_year_id', '=', get_year_now())
            ->WHERE('spt_api_oo_year', '=', get_year_now())
            ->where('spt_klass_status', '=', '1')
            ->where('spt_klass_block', '=', '0')
            //->orderby('msk_oo_id', 'asc')
            ->groupby('msk_oo_id', 'ekis_id', 'spt_year_id','msk_oo_name','okrug_name','mrsd_num', 'spt_api_oo_s1', 'spt_api_oo_s2', 'spt_api_oo_s3',
                'spt_api_oo_k1', 'spt_api_oo_k2', 'spt_api_oo_k3', 'spt_api_oo_k4', 'spt_api_oo_k5')
            ->get();
      //  $output['rez1g'] =$rez1kg->count();
        $i=0;
        foreach ($rez1kg as $gdata) {
//--подлежит
            $itog_pod7 = $gdata['ss1'] + $gdata['ss2'] + $gdata['ss3'] + $gdata['sk1'] + $gdata['sk2'] + $gdata['sk3'] + $gdata['sk4'] + $gdata['sk5'];


//Невозможно
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '1')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', get_year_now())
                ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id'])
                ->distinct();
            $num_noposp131 = $data->count(); //$nopos

//Нет 13
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', get_year_now())
                ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
            $data = $data->distinct();
            $num_noposp132 = $data->count();
            //$output['no13'] = $no13;
            //Не использовать
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '1')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', get_year_now())
                ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
            $data = $data->distinct();
            $num_knousei = $data->count(); //$nouse


            $num_noposp13 = $num_noposp132 + $num_noposp131;
            $sum_puli = $gdata['sum_pupil'] - $num_knousei;
            $num_podl = $sum_puli - $num_noposp13;

            $data = spt_rezult::select('spt_rezult_id')
                ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', '=', 'spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_rezult_status', '2')
                ->where('spt_klass_u_year',  get_year_now())
                ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
            $data = $data->distinct();
            $itog_rez = $data->count();

            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', get_year_now())
                ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
            $data = $data->distinct();
            $num_otk = $data->count();

            if ($num_podl > 0) {
                $dotp = 100 * $itog_rez / $num_podl;
            } else {
                $dotp = 0;
            }
            $dotpo = round($dotp, 2);
            if (is_null($dotpo)) {
                $dotpo = 0;
            }
            if ($dotpo > 100) {
                $dotpo = 100;
            }
            $F7 =  $dotpo;
            $F10 =  $num_otk;
            if ($num_podl > 0) {
                $dotk = 100 * $num_otk / $num_podl;
            } else {
                $dotk = 0;
            }
            $dotk = round($dotk, 2);
            $F11 = $dotk;
                $i = $i + 1;            //линию в коллекцию


            if($F7<$this->kod) {$rep->push((object)[

                    'F0' => $i,
                    'F1' => $gdata['okrug_name'],
                    'F2' => $gdata['mrsd_num'],
                    'F3' => $gdata['msk_oo_name'],
                    'F4' =>  $itog_pod7,
                    'F5' => $num_podl,
                    'F6' =>  $itog_rez,
                    'F7' => $F7,
                    'F8' => $gdata['msk_oo_id'],
                    'F9' => $gdata['ekis_id'],
                'F10' => $F10,
                'F11' => $F11,
                ]);
           }

        }
//2 - вывод коллеции

        return $rep;
}

    public function headings(): array
{

    return [ "№П/П", "ОКРУГ" ,"МРСД" ,"ОО" ,"КОНТИНГЕНТ","ПОДЛЕЖАТ","ПРОШЛИ","%","OO_ID","OO_EKIS_ID","ОТКАЗЫ","%"];

}


}
