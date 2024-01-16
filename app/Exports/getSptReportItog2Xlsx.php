<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rep_list;
use App\Models\spt_reports;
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

ini_set("memory_limit", "8512M");
ini_set("default_socket_timeout", 10000);
class getSptReportItog2Xlsx  implements FromCollection, WithHeadings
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
        $datarep = spt_rep_list::orderby('spt_rep_list_id','DESC')->where('spt_rep_list_status','=','1')->where('spt_rep_list_type','=','1')->first();
 if(!is_null($datarep)){

     $report_id = $datarep->spt_rep_list_id;

     $datareport = spt_reports::where('spt_rep_list_id','=',$report_id)->get();

 }

        $id_i = 1;
                     foreach($datareport as $data) {


            //линию в коллекцию
            $rep->push((object)[
                'F1' => $data['F1'],
                'F2' => $data['F2'],
                'F3' => $data['F3'],
                'F31' => $data['F31'],
                'F4' => $data['F4'],
                'F5' => $data['F5'],
                'F6' => $data['F6'],
                'F7' => $data['F7'],
                'F8' => $data['F8'],
                'F9' => $data['F9'],
                'F10' => $data['F10'],
                'F11' => $data['F11'],
                'F12' => $data['F12'],
                'F13' => $data['F13'],
                'F14' => $data['F14'],
                'F15' => $data['F15'],
                'F16' => $data['F16'],
                'F17' => $data['F17'],
                'F22' => $data['F22'],
                'F23' => $data['F23'],
                'F24' => $data['F24'],
                'F25' => $data['F25'],
                'F26' => $data['F26'],
                'F27' => $data['F27'],
                'F28' => $data['F28'],
                'F29' => $data['F29'],
                'F30' => $data['F30'],
                'F33' => $data['F33'],
                'F34' => $data['F34']

            ]);
            /* 'F18' => $data['F18'],
                'F19' => $data['F19'],
                'F20' => $data['F20'],
                'F21' => $data['F21'],
                         */
            $id_i = $id_i + 1;

        }
//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return ["ID", "УЧЕБНЫЙ ГОД", "№П/П","МРСД", "ОКРУГ"
            ,"OO","КОНТИНГЕНТ","ЗАПЛАНИРОВАНО К ОБРАБОТКЕ (ЧЕЛ)","%","НЕВОЗМОЖНО, НЕТ 13 ЛЕТ (ЧЕЛ)"
            ,"%","ПОДЛЕЖИТ ТЕСТИРОВАНИЮ (ЧЕЛ)","%","ОФОРМИВШИХ ОТКАЗ ОТ УЧАСТИЯ (ЧЕЛ)","%", "ПРИНЯВШИХ УЧАСТИЕ В СПТ","%","НЕ ОТРАБОТАНО","%","НИЗКАЯ ВЕРОЯТНОСТЬ","%","СРЕДНЯЯ ВЕРОЯТНОСТЬ","%","ВЫСОКАЯ ВЕРОЯТНОСТЬ","%"
            ,"ВЫСОЧАЙШАЯ ВЕРОЯТНОСТЬ","%","ШКАЛА ЛЖИ","%"];//"ВЕРОЯТНОСТЬ РИСКОВОГО ПОВЕДЕНИЯ","%","ВПР","%",
    }


}
