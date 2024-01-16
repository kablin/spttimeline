<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_monitoring;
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

class getJ2_1Xlsx  implements FromCollection, WithHeadings
{
    use Exportable;

    public function collection()
    {
     //   $rep = new Collection;


//формируем массив

        $id_i = 1;
$rep = new Collection;
        $data2 = spt_monitoring::select('spt_monitoring_oo_j1','spt_monitoring_oo_j2','spt_monitoring_oo_j3',
            'spt_monitoring_date','spt_monitoring_oo_pl_np','spt_monitoring_oo_pl_low','spt_monitoring_oo_pl_ended','spt_monitoring_oo_np','spt_monitoring_oo_low',
            'spt_monitoring_oo_ended','spt_monitoring_oo_otkaz_hi','spt_monitoring_oo_otkaz_low')
            ->orderby('spt_monitoring_id', 'desc')->first();
        if (!is_null($data2)) {
            $J = json_decode($data2->spt_monitoring_oo_j2, true);

$i=0;
              foreach($J as $data) {
                  $i = $i +1;            //линию в коллекцию
            $rep->push((object)[
                
                'F0' => $i,
                'F1' => $data['n1'],
                'F2' => $data['n2'],
                'F3' => $data['n3'],
                'F4' => $data['n4'],
                'F5' => $data['n5'],
                'F6' => $data['n6'],
                'F7' => $data['n7'],
                'F8' => $data['n8'],

                //'F30' => round($F30,0)

            ]);
              }

        }

//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return [ "№П/П", "ОКРУГ" ,"МРСД" ,"ОО" ,"КОНТИНГЕНТ","ПРИНЯЛО УЧАСТИЕ","%","OO_ID","OO_EKIS_ID"];

    }


}
