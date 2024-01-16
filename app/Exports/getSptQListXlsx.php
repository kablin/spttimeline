<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rep_list;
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

class getSptQListXlsx  implements FromCollection, WithHeadings
{

    use Exportable;
    protected $spt_rez_id;
    public function __construct($spt_rez_id,$kod) {
        $this->rez_id = $spt_rez_id;
        $this->kod = $kod;
    }
    public function collection()
    {
        $rep = new Collection;


//формируем массив
        //SELECT * FROM "spt_rezult" WHERE "spt_rezult_id_test" ='371711В15270189'
        if( $this->rez_id!=0) {
            $datarep = spt_rezult::where('spt_rezult_id', '=', $this->rez_id)->first();
        }
        if( $this->kod!=0) {
            $datarep = spt_rezult::where('spt_rezult_id_test', '=', $this->kod)->where('spt_rezult_status', '=', '2')->first();
            if(is_null($datarep)) {
            $datarep = spt_rezult::where('spt_rezult_id_test', '=', $this->kod)->where('spt_rezult_status', '=', '1')->orderby('spt_rezult_id','DESC')->first();
            }
        }
 if(!is_null($datarep)){

     $ArrQ=[];
     $ArrQ = json_decode($datarep->spt_rezult_array_finish,'associative');//start

     //$datareport = spt_reports::where('spt_rep_list_id','=',$report_id)->get();

 }

        $id_i = 1;
                     foreach($ArrQ as $data) {


            //линию в коллекцию
            $rep->push((object)[
                'F1' => $data['id'],
                'F2' => $data['start_date_time'],
                'F3' => $data['end_date_time'],
                'F4' => $data['value'],
                'F5' => $data['spt_q_text'],
                'F6' => $id_i


            ]);

            $id_i = $id_i + 1;

        }
//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return ["ID", "Начало", "Конец", "Ответ" ,"Вопрос","№пп"];
    }


}
