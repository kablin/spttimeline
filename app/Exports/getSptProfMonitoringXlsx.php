<?php
namespace App\Exports;

use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use App\Models\msk_oo;
use App\Models\mrsd_info;
use App\Models\msk_okrug;
use App\Models\spt_api_oo;
use App\Models\spt_navigator_actions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class getSptProfMonitoringXlsx  implements FromCollection, WithHeadings
{

    use Exportable;

    public function collection()
    {

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
            if ( $accall==1){
                $ooFilter = "";
            } else {
                $ooFilter = $user_oo;
            }
        }
        $rep = new Collection;


//формируем массив

        $id_i = 1;

        $datar = spt_navigator_actions::SELECT( 'spt_navigator_actions_theme_id',
            'spt_navigator_actions_oo_id',
            'spt_navigator_actions_week_id',
            'spt_navigator_actions_year_id',
            'msk_oo_name',
            'okrug_name',
            'spt_prof_weeks_name_short',
            'spt_prof_themes_name_full')
            //->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id')
            ->JOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
           ->JOIN( 'spt_prof_weeks',  'spt_navigator_actions.spt_navigator_actions_week_id','spt_prof_weeks.spt_prof_weeks_id')
            ->JOIN( 'spt_prof_themes',  'spt_prof_weeks.spt_prof_weeks_theme_id','spt_prof_themes.spt_prof_themes_id')
             ->where('spt_navigator_actions_status','=','1')
            ->where('spt_navigator_actions_year_id',get_year_now());
              if ($ooFilter) $datar  = $datar ->where('msk_oo_id', $ooFilter);
        $datar =$datar->groupby('spt_navigator_actions_theme_id',
                'spt_navigator_actions_oo_id',
                'spt_navigator_actions_week_id',
                'spt_navigator_actions_year_id',
                'msk_oo_name',
                'okrug_name',
                'spt_prof_weeks_name_short',
                'spt_prof_themes_name_full')
            ->orderby('msk_oo_name')->get();

                foreach($datar as $data) {

                    $id_oo = $data['spt_navigator_actions_oo_id'];
                    $id_week = $data['spt_navigator_actions_week_id'];


                    $data1e =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{1,num_events}' as events_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['1e']= array_sum(array_column(json_decode(json_encode($data1e), true), 'events_count'));
                    $data1p =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{1,num_pupils}' as pupils_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['1p']= array_sum(array_column(json_decode(json_encode($data1p), true), 'pupils_count'));
                    //$datat['1']= array_sum(array_column($data1, 'events_count'));
                    $data2e =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{2,num_events}' as events_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['2e']= array_sum(array_column(json_decode(json_encode($data2e), true), 'events_count'));
                    $data2p =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{2,num_pupils}' as pupils_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['2p']= array_sum(array_column(json_decode(json_encode($data2p), true), 'pupils_count'));
                    $data3e =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{3,num_events}' as events_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['3e']= array_sum(array_column(json_decode(json_encode($data3e), true), 'events_count'));
                    $data3p =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{3,num_pupils}' as pupils_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['3p']= array_sum(array_column(json_decode(json_encode($data3p), true), 'pupils_count'));
                    $data4e =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{4,num_events}' as events_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['4e']= array_sum(array_column(json_decode(json_encode($data4e), true), 'events_count'));
                    $data4p =spt_navigator_actions::selectRaw("spt_navigator_actions_json1#>'{4,num_pupils}' as pupils_count")->where('spt_navigator_actions_oo_id',$id_oo)->where('spt_navigator_actions_week_id',$id_week)->where('spt_navigator_actions_year_id',get_year_now())->get();
                    $datat['4p']= array_sum(array_column(json_decode(json_encode($data4p), true), 'pupils_count'));




            //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data['okrug_name'],
                'F3' => $data['msk_oo_name'],
                'F4' => $data['spt_prof_weeks_name_short'],
                'F5' => $data['spt_prof_themes_name_full'],
                'F6' => "",
                'F7' => $datat['1p'],
                'F8' => $datat['2p'],
                'F9' => $datat['3p'],
                'F10' => $datat['4p'],
                'F11' => "",
                'F12' => $datat['1e'],
                'F13' => $datat['2e'],
                'F14' => $datat['3e'],
                'F15' => $datat['4e'],
                'F16' => "",
                'F17' => "",
                'F18' => "",
                'F19' => ""


            ]);

            $id_i = $id_i + 1;

        }

//данные для шапки

    //    return json_encode(to_array($rep));
        return $rep;
    }

    public function headings(): array
    {
        return ["№п/п",	"округ", "оо", "неделя", "название", "количество обучающихся", "1-4 класс", "5-9 классы", "10-12 классы", "1-5 курс", "количество мероприятий:", "1-4 класс", "5-9 классы", "10-12 классы", "1-5 курс", "ссылки: ",	"1",	"2",	"3"];
    }


}
