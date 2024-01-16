<?php
namespace App\Exports;
use Illuminate\Http\Request;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;


class getJ1_red2xlsx  implements FromCollection, WithHeadings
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

            if ($itog_pod7 > 0) {
                $dotpl = round(100 * $gdata['sum_pupil'] / $itog_pod7,2);
            } else {
                $dotpl = 0;
            }
       /*     $dotplo = round($dotpl, 0);
            if (is_null($dotplo)) {
                $dotplo = 0;
            }
            if ($dotplo > 100) {
                $dotplo = 100;
            }
*/

          //  foreach($J as $data) {
                $i = $i + 1;            //линию в коллекцию
       /*     if(!is_null($itog_pod7) and $itog_pod7>0){
                $F7 = round(100*$gdata['sum_pupil']/$itog_pod7,2);
            } else {
                $F7 = 0;
            }
*/
            $F7 = $dotpl ;
            if($F7<$this->kod) {$rep->push((object)[

                    'F1' => $i,
                    'F2' => $gdata['okrug_name'],
                    'F3' => $gdata['mrsd_num'],
                    'F4' => $gdata['msk_oo_name'],
                    'F5' =>  $itog_pod7,
                    'F6' => $gdata['sum_pupil'],
                    'F7' => $F7,
                    'F8' => $gdata['msk_oo_id'],
                    'F9' => $gdata['ekis_id'],

                    //'F30' => round($F30,0)

                ]);
           }

        }
//2 - вывод коллеции

        return $rep;
}

    public function headings(): array
{

    return [ "№П/П", "ОКРУГ" ,"МРСД" ,"ОО" ,"КОНТИНГЕНТ","ЗАПЛАНИРОВАНО","%","OO_ID","OO_EKIS_ID"];

}


}
