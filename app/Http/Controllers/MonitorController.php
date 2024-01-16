<?php

namespace App\Http\Controllers;
use App\Models\msk_okrug;
use App\Models\spt_rep_list;
use App\Models\spt_reports;
use App\Models\spt_rezult_decode;
use Illuminate\Support\Collection;
use App\Models\spt_norma_daily;
use App\Models\spt_klass;
use App\Models\spt_rezult;
use App\Models\Msk_oo;
use App\Models\spt_actions;
use App\Models\spt_api_oo;
use Illuminate\Http\Request;
use App\Models\spt_kod;
use App\Models\spt_navigator_actions;
use App\Models\spt_prof_actions_type;
use App\Models\spt_monitoring;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

use App\Models\User;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use JWTAuth;
class MonitorController extends Controller
{

    public function getProfMonitor(Request $request)
    {
        $ooFilter = $request->ooFilter;
        $okrugFilter = $request->okrugFilter;
        $weekFilter = $request->weekFilter;

       $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
               if ( $accall==1){
                   $ooFilter = $request->ooFilter;
            } else {
                $ooFilter = $user_oo;
            }
        }

        //обучающиеся
        //$data1 =spt_navigator_actions::select("JSON_EXTRACT('spt_navigator_actions_json', $.structure['1']['num_events']")
        ///$data = spt_navigator_actions::SELECT("spt_navigator_actions_json as json")->where ('spt_navigator_actions_status','=','1');
        //$data1 = spt_navigator_actions::select('spt_navigator_actions_json1->["2"]["num_pupils"]')
         //   ->get();  //$data1 =spt_navigator_actions::selectRaw('`spt_navigator_actions_year_id` as "year", SUM(JSON_EXTRACT(`spt_navigator_actions_json`, $.structure["2"]["num_events"])) as "jsum"')
        ////$data1 =spt_navigator_actions::selectRaw("spt_navigator_actions_json1->>'1' as jum")
        $data1e =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{1,num_events}' as events_count")
            ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
            if ($ooFilter) $data1e = $data1e->where('spt_navigator_actions_oo_id', $ooFilter);
            if ($okrugFilter) $data1e = $data1e->where('id_msk_okrug', $okrugFilter);
            if ($weekFilter) $data1e = $data1e->where('spt_navigator_actions_week_id', $weekFilter);
        $data1e = $data1e->get();
        $datat['1e']= array_sum(array_column(json_decode(json_encode($data1e), true), 'events_count'));
        $data1p =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{1,num_pupils}' as pupils_count") ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data1p = $data1p->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data1p = $data1p->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data1p = $data1p->where('spt_navigator_actions_week_id', $weekFilter);
        $data1p = $data1p->get();
        $datat['1p']= array_sum(array_column(json_decode(json_encode($data1p), true), 'pupils_count'));
        //$datat['1']= array_sum(array_column($data1, 'events_count'));
        $data2e =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{2,num_events}' as events_count") ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data2e = $data2e->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data2e = $data2e->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data2e = $data2e->where('spt_navigator_actions_week_id', $weekFilter);
        $data2e = $data2e->get();
        $datat['2e']= array_sum(array_column(json_decode(json_encode($data2e), true), 'events_count'));
        $data2p =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{2,num_pupils}' as pupils_count")->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data2p = $data2p->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data2p = $data2p->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data2p = $data2p->where('spt_navigator_actions_week_id', $weekFilter);
        $data2p = $data2p->get();
        $datat['2p']= array_sum(array_column(json_decode(json_encode($data2p), true), 'pupils_count'));
        $data3e =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{3,num_events}' as events_count") ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data3e = $data3e->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data3e = $data3e->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data3e = $data3e->where('spt_navigator_actions_week_id', $weekFilter);
        $data3e = $data3e->get();
        $datat['3e']= array_sum(array_column(json_decode(json_encode($data3e), true), 'events_count'));
        $data3p =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{3,num_pupils}' as pupils_count")->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data3p = $data3p->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data3p = $data3p->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data3p = $data3p->where('spt_navigator_actions_week_id', $weekFilter);
        $data3p = $data3p->get();
        $datat['3p']= array_sum(array_column(json_decode(json_encode($data3p), true), 'pupils_count'));
        $data4e =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{4,num_events}' as events_count") ->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data4e = $data4e->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data4e = $data4e->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data4e = $data4e->where('spt_navigator_actions_week_id', $weekFilter);
        $data4e = $data4e->get();
        $datat['4e']= array_sum(array_column(json_decode(json_encode($data4e), true), 'events_count'));
        $data4p =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw("spt_navigator_actions_json1#>'{4,num_pupils}' as pupils_count")->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
        if ($ooFilter) $data4p = $data4p->where('spt_navigator_actions_oo_id', $ooFilter);
        if ($okrugFilter) $data4p = $data4p->where('id_msk_okrug', $okrugFilter);
        if ($weekFilter) $data4p = $data4p->where('spt_navigator_actions_week_id', $weekFilter);
        $data4p = $data4p->get();
        $datat['4p']= array_sum(array_column(json_decode(json_encode($data4p), true), 'pupils_count'));
        $datat['pupils_common'] = $datat['1p'] + $datat['2p'] +$datat['3p'] + $datat['4p'];
        $datat['events_common'] = $datat['1e'] + $datat['2e'] +$datat['3e'] + $datat['4e'];
        $choices =[];
        $datat['tab']=[];
$datar = spt_prof_actions_type::where('spt_prof_actions_type_status','1')->get();
        foreach ($datar as $key => $r) {
            $id = $r['spt_prof_actions_type_id'];
            //$mn = "name_act_".$key;
            //$mv = "name_act_value_".$key;
            //$datat[($mn)]= $r['spt_prof_actions_type_name'];
            $choices[($id)]['name'] =  $r['spt_prof_actions_type_name'];

            $we ="spt_navigator_actions_json2#>'{".$id.",num}' as nums";
            $datard =spt_navigator_actions::where('spt_navigator_actions_status','1')->selectRaw($we)->JOIN( 'msk_oo',  'spt_navigator_actions.spt_navigator_actions_oo_id','msk_oo.msk_oo_id');
            if ($ooFilter)  $datard =  $datard->where('spt_navigator_actions_oo_id', $ooFilter);
            if ($okrugFilter)  $datard =  $datard->where('id_msk_okrug', $okrugFilter);
            if ($weekFilter) $datard = $datard->where('spt_navigator_actions_week_id', $weekFilter);
            $datard =  $datard->get();
            $choices[($id)]['num'] = array_sum(array_column(json_decode(json_encode($datard), true), 'nums'));
        }

        array_push( $datat['tab'], $choices);

        //select spt_navigator_actions_json1#>'{1,num_events}' as events_count from "spt_navigator_actions"
        //$data1 =spt_navigator_actions::selectRaw('SUM(`spt_navigator_actions_json`, $.events[`2`][`num`]) as "jsum"')
       // ->leftjoin('msk_oo', 'spt_navigator_actions.spt_navigator_actions_oo_id', 'msk_oo.msk_oo_id')
        // ->where('spt_navigator_actions_status','=','1')->get();
        //$data2  = DB::table('spt_navigator_actions')
//      //      ->where('spt_navigator_actions_json->["structure"]["2"]["num_events"]','=', '1')
      //->get();

        //$data1  = DB::table('spt_navigator_actions')
            //->select(json_extract_path('spt_navigator_actions_json1','2->group'))//->where('spt_navigator_actions_json->links->link1','=', '1')
  //      $data1  = DB::table('spt_navigator_actions')
    //        ->SELECT ('spt_navigator_actions_json1->""2""->>group as "we"')
            //->where('spt_navigator_actions_json->links->link1','=', '1')


     //    ->groupByRaw("year");
        //$data1 = spt_navigator_actions::where('spt_navigator_actions_status','=','1')
//            ->selectRaw('spt_navigator_actions_year_id as "year",SUM(spt_navigator_actions_json["structure"]["2"]["num_events"]) as "jsum"')->groupByRaw("year")


      //  if ($ooFilter != 0) {
      //      $data1 = $data1->where('spt_navigator_actions_oo_id', '=', $ooFilter);
      //  }
      //  if ($okrugFilter != 0) {
       //     $data1 = $data1->where('id_msk_okrug', '=', $okrugFilter);
        //}
    //    $data1 = $data1->get();//->toArray();
        //spt_navigator_actions_json
        //spt_navigator_actions_status

        //eventLogger::where('userid','=',$user->id)->
        //selectRaw('DAYNAME(`created_at`) as "day", SUM(JSON_EXTRACT(`details`,"$.word_count")) AS "wordCount"')->groupByRaw('DAYNAME(`created_at`)')->orderByRaw("wordCount desc")->get()->toArray();
        //мероприятия

        return json_encode($datat);
    }
    public function action_sum()//, int $ooFilter,int $okrugFilterint $adressFilter
    {

        $data = spt_actions::SELECT("spt_actions_year_id", "id_msk_okrug as okrug", "spt_actions_oo_id as oo_id",
            DB::raw("SUM(spt_actions_k1) as sum_k1"),
            DB::raw("SUM(spt_actions_k2) as sum_k2"),
            DB::raw("SUM(spt_actions_k3) as sum_k3"),
            DB::raw("SUM(spt_actions_k4) as sum_k4"),
            DB::raw("SUM(spt_actions_k5) as sum_k5"),
            DB::raw("SUM(spt_actions_k6) as sum_k6"),
            DB::raw("SUM(spt_actions_k7) as sum_k7"),
            DB::raw("SUM(spt_actions_k8) as sum_k8"),
            DB::raw("SUM(spt_actions_k9) as sum_k9"),
            DB::raw("SUM(spt_actions_k10) as sum_k10"),
            DB::raw("SUM(spt_actions_k11) as sum_k11"),
            DB::raw("SUM(spt_actions_k12) as sum_k13"),
            DB::raw("SUM(spt_actions_c1) as sum_c1"),
            DB::raw("SUM(spt_actions_c2) as sum_c2"),
            DB::raw("SUM(spt_actions_c3) as sum_c3"),
            DB::raw("SUM(spt_actions_c4) as sum_c4"),
            DB::raw("SUM(spt_actions_c5) as sum_c5")
        )
            ->leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')
            ->where('spt_actions.spt_actions_year_id', get_year_now())
            ->groupBy("spt_actions.spt_actions_year_id", "msk_oo.id_msk_okrug", "spt_actions_oo_id")->get();

        return json_encode($data);

    }

    public function action_num(int $ooFilter, int $okrugFilter)
    {

        $data1 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k1', '>', 0);
        if ($ooFilter != 0) {
            $data1 = $data1->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data1 = $data1->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk1'] = $data1->count('spt_actions_k1');
        $data2 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k2', '>', 0);
        if ($ooFilter != 0) {
            $data2 = $data2->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data2 = $data2->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk2'] = $data2->count('spt_actions_k2');
        $data3 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k3', '>', 0);
        if ($ooFilter != 0) {
            $data3 = $data3->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data3 = $data3->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk3'] = $data3->count('spt_actions_k3');
        $data4 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k4', '>', 0);
        if ($ooFilter != 0) {
            $data4 = $data4->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data4 = $data4->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk4'] = $data4->count('spt_actions_k4');
        $data5 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k5', '>', 0);
        if ($ooFilter != 0) {
            $data5 = $data5->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data5 = $data5->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk5'] = $data5->count('spt_actions_k5');
        $data6 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k6', '>', 0);
        if ($ooFilter != 0) {
            $data6 = $data6->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data6 = $data6->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk6'] = $data6->count('spt_actions_k6');
        $data7 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k7', '>', 0);
        if ($ooFilter != 0) {
            $data7 = $data7->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data7 = $data7->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk7'] = $data7->count('spt_actions_k7');
        $data8 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k8', '>', 0);
        if ($ooFilter != 0) {
            $data8 = $data8->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data8 = $data8->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk8'] = $data8->count('spt_actions_k8');
        $data9 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k9', '>', 0);
        if ($ooFilter != 0) {
            $data9 = $data9->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data9 = $data9->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk9'] = $data9->count('spt_actions_k9');
        $data10 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k10', '>', 0);
        if ($ooFilter != 0) {
            $data10 = $data10->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data10 = $data10->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk10'] = $data10->count('spt_actions_k10');
        $data11 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k11', '>', 0);
        if ($ooFilter != 0) {
            $data11 = $data11->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data11 = $data11->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk11'] = $data11->count('spt_actions_k11');
        $data12 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_k12', '>', 0);
        if ($ooFilter != 0) {
            $data12 = $data12->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $data12 = $data12->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dk12'] = $data12->count('spt_actions_k12');

        $datac1 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_c1', '>', 0);
        if ($ooFilter != 0) {
            $datac1 = $datac1->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $datac1 = $datac1->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dc1'] = $datac1->count('spt_actions_c1');
        $datac2 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_c2', '>', 0);
        if ($ooFilter != 0) {
            $datac2 = $datac2->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $datac2 = $datac2->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dc2'] = $datac2->count('spt_actions_c2');
        $datac3 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_c3', '>', 0);
        if ($ooFilter != 0) {
            $datac3 = $datac3->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $datac3 = $datac3->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dc3'] = $datac3->count('spt_actions_c3');
        $datac4 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_c4', '>', 0);
        if ($ooFilter != 0) {
            $datac4 = $datac4->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $datac4 = $datac4->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dc4'] = $datac4->count('spt_actions_c4');
        $datac5 = spt_actions::leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')->where('spt_actions_year_id', '=', get_year_now())->where('spt_actions_c5', '>', 0);
        if ($ooFilter != 0) {
            $datac5 = $datac5->where('spt_actions_oo_id', '=', $ooFilter);
        }
        if ($okrugFilter != 0) {
            $datac5 = $datac5->where('id_msk_okrug', '=', $okrugFilter);
        }
        $data['dc5'] = $datac5->count('spt_actions_c5');

        $data['dk1_2'] = $data['dk1'] + $data['dk2'];
        $data['dk3_4'] = $data['dk3'] + $data['dk4'];
        $data['dk5_6'] = $data['dk5'] + $data['dk6'];
        $data['dk7_9'] = $data['dk7'] + $data['dk8'] + $data['dk9'];
        $data['dk10_s'] = $data['dk10'] + $data['dk11'] + $data['dk12'] + $data['dc5'] + $data['dc4'] + $data['dc3'] + $data['dc2'] + $data['dc1'];
        $data['dk_all'] = $data['dk1_2'] + $data['dk3_4'] + $data['dk5_6'] + $data['dk7_9'] + $data['dk10_s'];
        return json_encode($data);

    }

    public function getMonitorSpt(Request $request)
    {

        $ooFilter = $request->input('ooFilter');
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
        //    $year_id = get_year_now();
            // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
        if ( $accall==1){
            $ooFilter = $request->input('ooFilter');
                  } else {
            $ooFilter = $user_oo;
        }
        }

        $okrugFilter = $request->input('okrugFilter');
        $mrsdFilter = $request->input('msrdFilter');
        $adressFilter = $request->input('adressFilter');

        /* if ($ooFilter)   $data = $data->where('spt_klass_oo_bd_id',$ooFilter);
         if ($okrugFilter)   $data = $data->where('id_okrn',$okrugFilter);
         if ($mrsdFilter)   $data = $data->where('id_mrsd_num',$mrsdFilter);
         if ($adressFilter)   $data = $data->where('spt_klass_oo_bd_id_adr',$adressFilter);
 */
        $error_new = "";
        $year_id = get_year_now();
        if (!is_null($year_id)) {
            //подстановка фильтра
            // Прошли тестирование
            $data = spt_rezult::select('spt_kod_id')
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
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed'] = $data->count();

//  left join spt_klass on spt_kod.spt_kod_klass_id = spt_klass.spt_klass_id
// left join msk_oo on msk_oo.msk_oo_id = spt_klass.spt_klass_oo_bd_id
// left join mrsd_info on mrsd_info.mrsd_id = msk_oo.id_mrsd_num
// left join msk_okrug on msk_oo.id_msk_okrug = msk_okrug.id_okrn
//  where spt_kod_otkaz='1' and spt_klass_block='0' and spt_kod_active='0'
// and spt_klass_status='1' $filtra" );
            //отказ
            $data = spt_kod::select('spt_kod_id')
                // ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                // ->where('spt_rezult_status','2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz = $data->count();
            $output['otkaz'] = $otkaz;
            //Невозможно
            $data = spt_kod::select('spt_kod_id')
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
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $nopos = $data->count();
            $output['nopos'] = $nopos;

//Нет 13
            $data = spt_kod::select('spt_kod_id')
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
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $no13 = $data->count();
            $output['no13'] = $no13;
            //Не использовать
            $data = spt_kod::select('spt_kod_id')
                //    ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                //  ->where('spt_rezult_status','2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '1')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $nouse = $data->count();
            $output['nouse'] = $nouse;
            //В плане
            $data = spt_klass::select('spt_klass_kolvo')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $planned_all = $data->sum('spt_klass_kolvo');
            $output['planned'] = $planned_all - $otkaz - $no13 - $nopos - $nouse;
            $output['to_test'] = $planned_all - $no13 - $nopos - $nouse;
            $output['itog'] = $planned_all - $nouse;
            //Не запланировано-при наличии плана
//--
            // Образовательных организаций
            $data = Msk_oo::select('msk_oo_id')->where('no_spt', '2');
                //->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
              //  ->where('spt_klass_block', '0')
//                ->where('spt_klass_status', '1')
                //->where('no_spt', '2');
            //    ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('msk_oo_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            //if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data=$data->distinct();//>groupby('msk_oo_id');//
            $output_c = $data->get();
            $oo_count_all = $output_c->count();
            $output['oo_count_all'] = $oo_count_all;
            //активные
            $data = spt_klass::select('msk_oo_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('no_spt', '2')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data=$data->distinct();//>groupby('msk_oo_id');//
            $output_c = $data->get();
            $oo_count = $output_c->count();
            $output['oo_count'] = $oo_count;

            //график справа
//пройден
            //1
            $data = spt_rezult::select('spt_kod_id')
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
                ->where('spt_klass_rez_type', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_1'] = $data->count();

            //2
            $data = spt_rezult::select('spt_kod_id')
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
                ->where('spt_klass_rez_type', '2')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_2'] = $data->count();
            //3
            $data = spt_rezult::select('spt_kod_id')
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
                ->where('spt_klass_rez_type', '3')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_3'] = $data->count();

//отказ
//1
            $data = spt_kod::select('spt_kod_id')
                // ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                // ->where('spt_rezult_status','2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_1 = $data->count();
            $output['otkaz_1'] = $otkaz_1;
//2
            $data = spt_kod::select('spt_kod_id')
                // ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                // ->where('spt_rezult_status','2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_2 = $data->count();
            $output['otkaz_2'] = $otkaz_2;
//3
            $data = spt_kod::select('spt_kod_id')
                // ->LEFTJOIN('spt_kod','spt_rezult.spt_rezult_kod_id','spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                // ->where('spt_rezult_status','2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_3 = $data->count();
            $output['otkaz_3'] = $otkaz_3;
            //Не использовать + no13 + nopos _1
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                //  ->where('spt_klass_u_year', $year_id)
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $no13noposnouse_1 = $data->count();
            $output['no13noposnouse_1'] = $no13noposnouse_1;

            //Не использовать + no13 + nopos _2
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                //  ->where('spt_klass_u_year', $year_id)
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $no13noposnouse_2 = $data->count();
            $output['no13noposnouse_2'] = $no13noposnouse_2;

            //Не использовать + no13 + nopos_3
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                //->where('spt_klass_u_year', $year_id)
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $no13noposnouse_3 = $data->count();
            $output['no13noposnouse_3'] = $no13noposnouse_3;

            //в плане_1

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);

            $planned_all_1 = $data->sum('spt_klass_kolvo');
            $output['planned_1'] = $planned_all_1 - $otkaz_1 - $no13noposnouse_1 - $output['passed_1'];
            $output['planned_11'] = $planned_all_1 - $no13noposnouse_1 ;
            $output['podl_1'] = $planned_all_1 - $no13noposnouse_1;

            //в плане_2

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);

            $planned_all_2 = $data->sum('spt_klass_kolvo');
            //->sum('spt_klass_kolvo');
            $output['planned_2'] = $planned_all_2 - $otkaz_2 - $no13noposnouse_2 - $output['passed_2'];
            $output['planned_22'] = $planned_all_2 -  $no13noposnouse_2 ;
            $output['podl_2'] = $planned_all_2 - $no13noposnouse_2;
            //в плане_3

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->whereIn('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);

            $planned_all_3 = $data->sum('spt_klass_kolvo');
            $output['planned_3'] = $planned_all_3 - $otkaz_3 - $no13noposnouse_3 - $output['passed_3'];
            $output['planned_33'] = $planned_all_3 - $no13noposnouse_3 ;
            $output['podl_3'] = $planned_all_3 - $no13noposnouse_3;
            $output['planned_all'] = $output['planned_1'] + $output['planned_2'] + $output['planned_3'];// - $output['passed'];

            $F6 = 0;
            if ( $accall==1){
                $datari = spt_api_oo::SELECT( DB::raw('SUM(spt_api_oo_s1) as ss1i'),DB::raw('SUM(spt_api_oo_s2) as ss2i'),DB::raw('SUM(spt_api_oo_s3) as ss3i'),DB::raw('SUM(spt_api_oo_k1) as sk1i'),DB::raw('SUM(spt_api_oo_k2) as sk2i'),DB::raw('SUM(spt_api_oo_k3) as sk3i'),DB::raw('SUM(spt_api_oo_k4) as sk4i'),DB::raw('SUM(spt_api_oo_k5) as sk5i') )
                    ->JOIN('msk_oo', 'spt_api_oo.spt_api_oo_ekis_id', 'msk_oo.ekis_id')
                    ->JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
                    ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                    ->where('spt_api_oo_year', '=', get_year_now())
                    ->where('no_spt','=' ,'2');
                if ($ooFilter) $datari = $datari->whereIn('msk_oo_id', $ooFilter);
                if ($okrugFilter)   $datari = $datari->where('id_okrn', $okrugFilter);
                if ($mrsdFilter) $datari = $datari->where('id_mrsd_num', $mrsdFilter);
                $datari = $datari->first();
                if (!is_null($datari)) {
                    $F6 = $datari['ss1i'] + $datari['ss2i'] + $datari['ss3i'] + $datari['sk1i'] + $datari['sk2i'] + $datari['sk3i'] + $datari['sk4i'] + $datari['sk5i'];
                }
                $output['kontingent'] = $F6;
            } else {
                $output['kontingent'] = get_user_kontingent($userId);
            }
        } else {
            $error_new = " нет данных";
            $output['error'] = $error_new;
        }

        $output['accall'] = $accall;
        $output['ooFilter'] =$ooFilter;
        // $output['error'] = $error_new;
        return json_encode($output);
    }


    public function getMonitorProf(Request $request)
    {
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
            //    $year_id = get_year_now();
            // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
            if ( $accall==1){
//                $ooFilter = $request->input('ooFilter');
                if (!is_null($request->input('ooFilter'))) {
                    $ooFilter = $request->input('ooFilter');
                } else {
                    $ooFilter = 0;
                }
            } else {
                $ooFilter = $user_oo;
            }
        }
        /*
        if (!is_null($request->input('ooFilter'))) {
            $ooFilter = $request->input('ooFilter');
        } else {
            $ooFilter = 0;
        }

        */
        if (!is_null($request->input('okrugFilter'))) {
            $okrugFilter = $request->input('okrugFilter');
        } else {
            $okrugFilter = 0;
        }
        //$okrugFilter = $request->input('okrugFilter');
        //     $adressFilter = $request->input('adressFilter');


        $error_new = "";
        $year_id = get_year_now();
        if (!is_null($year_id)) {
            //подстановка фильтра

            // Охват обучающихся
            $dataa = json_decode(MonitorController::action_sum());

            $data = collect($dataa);
            if ($ooFilter != 0) {
                $data = $data->where('oo_id', $ooFilter);
            }
            if ($okrugFilter != 0) {
                $data = $data->where('okrug', $okrugFilter);
            }
            $data = $data->all();
            $datab = collect($data);
            $datas['sum_k1_2'] = $datab->sum('sum_k1') + $datab->sum('sum_k2');
            $datas['sum_k3_4'] = $datab->sum('sum_k3') + $datab->sum('sum_k4');
            $datas['sum_k5_6'] = $datab->sum('sum_k5') + $datab->sum('sum_k6');
            $datas['sum_k7_9'] = $datab->sum('sum_k7') + $datab->sum('sum_k8') + $datab->sum('sum_k9');
            $datas['sum_k10_s'] = $datab->sum('sum_k10') + $datab->sum('sum_k11') + $datab->sum('sum_k12') + $datab->sum('sum_c5') + $datab->sum('sum_c4') + $datab->sum('sum_c3') + $datab->sum('sum_c2') + $datab->sum('sum_c1');
            $datas['sum_all'] = $datas['sum_k1_2'] + $datas['sum_k3_4'] + $datas['sum_k5_6'] + $datas['sum_k7_9'] + $datas['sum_k10_s'];
            $datas['sum_k1'] = $datab->sum('sum_k1');
            $datas['sum_k2'] = $datab->sum('sum_k2');
            $datas['sum_k3'] = $datab->sum('sum_k3');
            $datas['sum_k4'] = $datab->sum('sum_k4');
            $datas['sum_k5'] = $datab->sum('sum_k5');
            $datas['sum_k6'] = $datab->sum('sum_k6');
            $datas['sum_k7'] = $datab->sum('sum_k7');
            $datas['sum_k8'] = $datab->sum('sum_k8');
            $datas['sum_k9'] = $datab->sum('sum_k9');
            $datas['sum_k10'] = $datab->sum('sum_k10');
            $datas['sum_k11'] = $datab->sum('sum_k11');
            $datas['sum_k12'] = $datab->sum('sum_k12');
            $datas['sum_c1'] = $datab->sum('sum_c1');
            $datas['sum_c2'] = $datab->sum('sum_c2');
            $datas['sum_c3'] = $datab->sum('sum_c3');
            $datas['sum_c4'] = $datab->sum('sum_c4');
            $datas['sum_c5'] = $datab->sum('sum_c5');


            $datar = json_decode(MonitorController::action_num($ooFilter, $okrugFilter));

            //количество по типам пока без фильтра

            $datat = spt_actions::select('spt_actions_type_id', 'spt_prof_actions_type_name', DB::raw('COUNT(*) as count_row'))
                ->leftjoin('spt_prof_actions_type', 'spt_actions.spt_actions_type_id', 'spt_prof_actions_type.spt_prof_actions_type_id')
                ->leftjoin('msk_oo', 'spt_actions.spt_actions_oo_id', 'msk_oo.msk_oo_id')
                ->where('spt_actions.spt_actions_year_id', '=', get_year_now())
                ->where('spt_prof_actions_type.spt_prof_actions_type_status', '=', 1)
                ->groupBy('spt_actions_type_id', 'spt_prof_actions_type.spt_prof_actions_type_name')->get();
            //if ($ooFilter != 0){ $datat = $datat->where('spt_actions.spt_actions_oo_id','=',$ooFilter); }
            //if ($okrugFilter != 0){ $datat = $datat->where('msk_oo.id_msk_okrug','=',$okrugFilter); }
            //   $datat->get();
            //$data['dk1'] = $data1->count('spt_actions_k1');

            $output['array_sum'] = $datas;
            $output['array_count'] = $datar;
            $output['array_type'] = $datat;

        } else {
            $error_new = " нет данных";
            $output['error'] = $error_new;
        }


        // $output['error'] = $error_new;
        return json_encode($output);
    }


    public function getMonitorProfTable(Request $request)
    {

        //$userId = auth()->user()->spt_user_id;
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
            $year_id = get_year_now();
           // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
}

        if (!is_null($user_oo)) {
            $currentPage = $request->get('currentPage');
            $perPage = $request->get('perPage');

            $data = spt_actions::where('spt_actions.deleted_at', null)
                ->select('spt_actions_id',
                    'spt_actions_theme_id',
                    'spt_actions_type_id',
                    'spt_actions_week_id',
                    'spt_actions_year_id',
                    'spt_actions_file_name',
                    'spt_actions_name_full',
                    'spt_prof_themes_name_full',
                    'spt_prof_actions_type_name',
                    'spt_spr_act_status_name as spt_actions_status_txt',
                    (DB::raw('spt_actions_k1 + spt_actions_k2 as k1_2') ),
                    (DB::raw('spt_actions_k3 + spt_actions_k4 as k3_4') ),
                    (DB::raw('spt_actions_k5 + spt_actions_k6 as k5_6') ),
                    (DB::raw('spt_actions_k7 + spt_actions_k8 + spt_actions_k9 as k7_9') ),
                    (DB::raw('spt_actions_k10 + spt_actions_c1 + spt_actions_c2 + spt_actions_c3 + spt_actions_c4 + spt_actions_c5 as k10_s') ))
                ->LEFTJOIN('spt_spr_act_status', 'spt_actions.spt_actions_status', '=', 'spt_spr_act_status.spt_spr_act_status_id')
                ->LEFTJOIN('spt_prof_actions_type', 'spt_actions.spt_actions_type_id', '=', 'spt_prof_actions_type.spt_prof_actions_type_id')
                ->LEFTJOIN('spt_prof_themes', 'spt_actions.spt_actions_theme_id', '=', 'spt_prof_themes.spt_prof_themes_id');
        ////if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $user_oo);
            $data=$data     ->where('spt_actions_year_id', '=', $year_id);
      //          ->where('spt_actions_oo_id', '=', $user_oo)
                //->orderby('spt_actions_id')
            $data=$data ->orderby('spt_actions_id')->paginate($perPage,['*'],null,$currentPage);
            //->get();
            //$data['ok'] = '1';
        } else {
            $data['ERROR'] = 'не получены параметры';

        }
        return json_encode($data);


}

    public function paginate($items, $perPage=20 , $page=null , $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }


    public function getSptReportItog(Request $request)
    {
        $okrugFilter = null;
            $ooFilter = $request->get('ooFilter');
        $okrugFilter0 = $request->get('okrugFilter');
        if (!is_null($okrugFilter0)){
            $okrugFilter1 =msk_okrug::where('id_okrn','=',$okrugFilter0)->first();
            $okrugFilter = $okrugFilter1['okrug_name'];
        }
        $q = $request->get('q');
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
        //    $user_oo = get_user_oo($userId);
         //   $year_id = get_year_now();
            // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
        }
        if($accall==1){
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');

        $datarep = spt_rep_list::orderby('spt_rep_list_id','DESC')->where('spt_rep_list_status','=','1')->where('spt_rep_list_type','=','1')->first();


        if(!is_null($datarep)){

            $report_id = $datarep->spt_rep_list_id;

            $data = spt_reports::where('spt_rep_list_id','=',$report_id);
            if (!is_null($q)) $data = $data->where('F5', 'ILIKE', "%{$q}%");
            if ($ooFilter) $data = $data->where('F32', $ooFilter);
            if ($okrugFilter) $data = $data->where('F4', $okrugFilter);
            $data=$data->orderby('spt_reports_id')->paginate($perPage,['*'],null,$currentPage);
            //->get();

        } else {
            $data['ERROR'] = 'не получены параметры';

        }
        } else {
            $data['ERROR'] = 'нет доступа';

        }
        return json_encode($data);
    }
    public function getSptReportItog_bk(Request $request)
    {
        $rep = new Collection;


//формируем массив

$id_i = 1;
        //foreach([1,2,3,4] as $item) {
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $ooFilter = $request->input('ooFilter');
        $okrugFilter = $request->input('okrugFilter');
        $testFilter = $request->input('testFilter');

    $datar = spt_klass::SELECT( 'mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id',
        'ekis_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'), 'spt_year_id', 'spt_year_name',
        'spt_api_oo_s1 as ss1','spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
        'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
        ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
        ->LEFTJOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
        ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
        ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
        ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
        ->WHERE ('spt_year_id', '=', get_year_now())
        ->where('spt_klass_status','=','1')
        ->where('spt_klass_block','=','0');
        if ($ooFilter)   $datar = $datar->where('spt_klass_oo_bd_id', $ooFilter);
        if ($okrugFilter)   $datar = $datar->where('id_okrn', $okrugFilter);
        if ($testFilter)   $datar = $datar->where('spt_klass_rez_type', $testFilter);
        $datar = $datar->groupby('msk_oo_id', 'ekis_id','mrsd_num','okrug_name',  'spt_year_id', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
            'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5')
        ->orderby('msk_oo_name')->get();
   //     ->paginate($perPage, ['*'], null, $currentPage);
        //->get();//'mrsd_num'


     foreach($datar as $data) {

     $F6 = $data->ss1 + $data->ss2 +$data->ss3 +$data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
         if($testFilter == 1){
             $F6 = $data->ss1 ;
                      } ;
         if($testFilter == 2){
             $F6 = $data->ss2 +$data->ss3 ;
         } ;
         if($testFilter == 3){
             $F6 = $data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
         } ;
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
             if ($testFilter)   $data_nouse= $data_nouse->where('spt_klass_rez_type', $testFilter);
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
         if ($testFilter)   $data_no13= $data_no13->where('spt_klass_rez_type', $testFilter);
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
         if ($testFilter)   $data_nopos= $data_nopos->where('spt_klass_rez_type', $testFilter);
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
         if ($testFilter)   $data_otkaz= $data_otkaz->where('spt_klass_rez_type', $testFilter);
         $data_otkaz= $data_otkaz->get()->count();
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
     $F30 = 0;

     //линию в коллекцию
     $rep->push((object)[
         'F1' => $id_i,
         'F2' => $data->spt_year_name,
         'F3' =>  $id_i,
         'F4' => $data->okrug_name,
         'F5' => $data->msk_oo_name,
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
        $options=[];
//return json_encode($rep);
        //$tasks = Task::all();
        //Response::json($tasks->toArray());
        //$currentPage = $request->get('currentPage');
        //$perPage = $request->get('perPage');
        if ($ooFilter)   $options['ooFilter']=$ooFilter;
        if ($okrugFilter)   $options['okrugFilter']=$okrugFilter;
        if ($testFilter)   $options['testFilter']=$testFilter;

        $items = $this->paginate($rep,$perPage,$currentPage,$options);//
       // $jsonValue = $items->toJson();
        //return $jsonValue;
        return $items;//->toJson();
        //return $rep->toJson();
    }

    public function getSptMonDownTables(Request $request)
    {

        $data = spt_monitoring::select('spt_monitoring_oo_j1','spt_monitoring_oo_j2','spt_monitoring_oo_j3',
        'spt_monitoring_date','spt_monitoring_oo_pl_np','spt_monitoring_oo_pl_low','spt_monitoring_oo_pl_ended','spt_monitoring_oo_np','spt_monitoring_oo_low',
            'spt_monitoring_oo_ended','spt_monitoring_oo_otkaz_hi','spt_monitoring_oo_otkaz_low')
        ->orderby('spt_monitoring_id', 'desc')->first();
if (!is_null($data)) {
    $output['J1'] = array_slice(json_decode($data->spt_monitoring_oo_j1),0,30);
    $output['J2'] = array_slice(json_decode($data->spt_monitoring_oo_j2),0,30);
    $output['J3'] = array_slice(json_decode($data->spt_monitoring_oo_j3),0,30);
    $output['MD'] = $data->spt_monitoring_date;
    $output['j1_1'] = $data->spt_monitoring_oo_pl_np;//$Pl0
    $output['j1_2'] = $data->spt_monitoring_oo_pl_low;//$Pl1
    $output['j1_3'] = $data->spt_monitoring_oo_pl_ended;//$Pl100
    $output['j2_1'] = $data->spt_monitoring_oo_np;
    $output['j2_2'] = $data->spt_monitoring_oo_low;
    $output['j2_3'] = $data->spt_monitoring_oo_ended;
    $output['j3_2'] = $data->spt_monitoring_oo_otkaz_hi;
    $output['j3_3'] = $data->spt_monitoring_oo_otkaz_low;


}
else {
    $output['datae'] = "нет данных";
    $output['data'] = $data;}

/*нормы*/
        $data1 = spt_norma_daily::orderby('spt_norma_daily_id', 'desc')
            ->WHERE ('spt_norma_daily_type_id', '=', '1')->first();
        if (!is_null($data1)) {

            $output['n_min_pl'] = $data1->spt_norma_daily_min;
            $output['n_max_pl'] = $data1->spt_norma_daily_max;

                   }
        else {
            $output['data_et1'] = "нет данных";
            }
        $data2 = spt_norma_daily::orderby('spt_norma_daily_id', 'desc')
            ->WHERE ('spt_norma_daily_type_id', '=', '2')->first();
        if (!is_null($data2)) {

            $output['n_min_p'] = $data2->spt_norma_daily_min;
            $output['n_max_p'] = $data2->spt_norma_daily_max;

        }
        else {
            $output['data_et2'] = "нет данных";
        }
        $data3 = spt_norma_daily::orderby('spt_norma_daily_id', 'desc')
            ->WHERE ('spt_norma_daily_type_id', '=', '3')->first();
        if (!is_null($data3)) {

            $output['n_min_o'] = $data3->spt_norma_daily_min;
            $output['n_max_o'] = $data3->spt_norma_daily_max;

        }
        else {
            $output['data_et3'] = "нет данных";
        }
        return json_encode($output);
    }



    public function getSptReportSchoolItog(Request $request)
    {
        $user_oo = 0;
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $user_oo = get_user_oo($userId);
        }
        $rep = new Collection;

//формируем массив

        $id_i = 1;
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
      //  $ooFilter = $request->input('ooFilter');
        $ooAdrFilter = $request->adrFilter;
        $testFilter = $request->input('testFilter');
        $q = $request->input('q');


//шапка
        $data = spt_klass::SELECT( 'mrsd_num','okrug_name', 'msk_oo_name', 'msk_oo_id',
            'ekis_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'), 'spt_year_id', 'spt_year_name',
            'spt_api_oo_s1 as ss1','spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN( 'msk_oo',  'spt_klass.spt_klass_oo_bd_id','msk_oo.msk_oo_id')
            ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->WHERE ('spt_year_id', '=', get_year_now())
            ->WHERE ('spt_api_oo_year', '=', get_year_now())
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_oo_bd_id','=',$user_oo)
            ->where('spt_klass_block','=','0');
        //if ($ooFilter)   $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
        if ($ooAdrFilter)   $data = $data->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
        if ($testFilter)   $data = $data->where('spt_klass_rez_type', $testFilter);
        if (!is_null($q)) $data = $data->where('spt_klass_oo_bd_id_adr_name', 'ILIKE', "%{$q}%");
        $data = $data->groupby('msk_oo_id', 'ekis_id','mrsd_num','okrug_name',  'spt_year_id', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
            'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5')
            ->first();
        //->orderby('msk_oo_name')->get();
if ($data){
        //foreach($datar as $data) {

            $F6 = $data->ss1 + $data->ss2 +$data->ss3 +$data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
            if($testFilter == 1){
                $F6 = $data->ss1 ;
            } ;
            if($testFilter == 2){
                $F6 = $data->ss2 + $data->ss3 ;
            } ;
            if($testFilter == 3){
                $F6 = $data->sk1 +$data->sk2 +$data->sk3 +$data->sk4 +$data->sk5;
            } ;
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
            if ($testFilter)   $data_nouse= $data_nouse->where('spt_klass_rez_type', $testFilter);
    if ($ooAdrFilter)   $data_nouse= $data_nouse->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_no13= $data_no13->where('spt_klass_rez_type', $testFilter);
    if ($ooAdrFilter)    $data_no13= $data_no13->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_nopos= $data_nopos->where('spt_klass_rez_type', $testFilter);
    if ($ooAdrFilter)   $data_nopos= $data_nopos->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_otkaz= $data_otkaz->where('spt_klass_rez_type', $testFilter);
    if ($ooAdrFilter)   $data_otkaz= $data_otkaz->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
        ->WHERE('spt_rezult_decode_status', '=', '1');
    if ($ooAdrFilter)   $data_prin = $data_prin->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_prin = $data_prin->distinct()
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
        ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1']);
         if ($ooAdrFilter)    $data_dec_1 =  $data_dec_1 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_dec_1 = $data_dec_1 ->distinct()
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
        ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8']);
    if ($ooAdrFilter)    $data_dec_2 =  $data_dec_2 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_dec_2 = $data_dec_2 ->distinct()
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
        ->WHERE('spt_rezult_decode_group',  '=', '9');
    if ($ooAdrFilter)    $data_dec_3 =  $data_dec_3 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_dec_3 = $data_dec_3 ->distinct()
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
        ->WHERE('spt_rezult_decode_group',  '=', '10');
    if ($ooAdrFilter)    $data_dec_4 =  $data_dec_4 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_dec_4 = $data_dec_4 ->distinct()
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
        ->whereColumn('spt_rezult_decode_fr_sum',  '!=', 'spt_rezult_decode_fr_sum_k');
    if ($ooAdrFilter)     $data_f33 =   $data_f33 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
    $data_f33 =  $data_f33 ->distinct()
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


            //линию в коллекцию
            $rep->push((object)[
                'F1' => $id_i,
                'F2' => $data->spt_year_name,
                'F3' =>  $id_i,
                'F4' => $data->okrug_name,
                'F5' => $data->msk_oo_name,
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
            ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
            ->LEFTJOIN( 'spt_type',  'spt_klass.spt_klass_rez_type','spt_type.spt_type_id_type')
            ->LEFTJOIN( 'spt_api_oo', 'msk_oo.ekis_id','spt_api_oo.spt_api_oo_ekis_id' )
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->WHERE ('spt_year_id', '=', get_year_now())
            ->WHERE ('spt_api_oo_year', '=', get_year_now())
            ->where('spt_klass_status','=','1')
            ->where('spt_klass_oo_bd_id','=',$user_oo)
            ->where('spt_klass_block','=','0');
     //   if ($ooFilter)   $datar = $datar->where('spt_klass_oo_bd_id', $ooFilter);

        if ($testFilter)   $datar = $datar->where('spt_klass_rez_type', $testFilter);
        if ($ooAdrFilter)   $datar =  $datar ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
        if (!is_null($q)) $datar = $datar->where('spt_klass_oo_bd_id_adr_name', 'ILIKE', "%{$q}%");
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
            if ($testFilter)   $data_nouse= $data_nouse->where('spt_klass_rez_type', $testFilter);
            if ($ooAdrFilter)   $data_nouse= $data_nouse ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_no13= $data_no13->where('spt_klass_rez_type', $testFilter);
            if ($ooAdrFilter)   $data_no13= $data_no13 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_nopos= $data_nopos->where('spt_klass_rez_type', $testFilter);
            if ($ooAdrFilter)   $data_nopos= $data_nopos ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
            if ($testFilter)   $data_otkaz= $data_otkaz->where('spt_klass_rez_type', $testFilter);
            if ($ooAdrFilter)   $data_otkaz =  $data_otkaz ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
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
                ->WHERE('spt_rezult_decode_status', '=', '1')    ;
            if ($ooAdrFilter)   $data_prin =  $data_prin ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_prin = $data_prin ->distinct()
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
                ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1']);
            if ($ooAdrFilter)    $data_dec_1 =  $data_dec_1 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_dec_1 = $data_dec_1 ->distinct()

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
                ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8']);
            if ($ooAdrFilter)    $data_dec_2 =  $data_dec_2 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_dec_2 = $data_dec_2 ->distinct()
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
                ->WHERE('spt_rezult_decode_group',  '=', '9');
            if ($ooAdrFilter)    $data_dec_3 =  $data_dec_3 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_dec_3 = $data_dec_3 ->distinct()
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
                ->WHERE('spt_rezult_decode_group',  '=', '10');
            if ($ooAdrFilter)    $data_dec_4 =  $data_dec_4 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_dec_4 = $data_dec_4 ->distinct()
                           ->get()->count();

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
                ->whereColumn('spt_rezult_decode_fr_sum',  '!=', 'spt_rezult_decode_fr_sum_k');
            if ($ooAdrFilter)    $data_f33 =  $data_f33 ->where('spt_klass_oo_bd_id_adr', $ooAdrFilter);
            $data_f33 = $data_f33 ->distinct()
                ->get()->count();
            $F33 = $data_f33;
            if ($F11 == 0) {
                $F34 = 0;
            } else {
                $F34 = 100 * $F33 / $F11;
            }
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

            //$F8 = round($F8, 0);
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
                'F30' => round($F30,0),
                'F33' => $F33,
                'F34' => round($F34,0)

            ]);

            $id_i = $id_i + 1;

        }

        $options=[];

       // if ($ooFilter)   $options['ooFilter']=$ooFilter;
        if ($testFilter)   $options['testFilter']=$testFilter;
        if ($ooAdrFilter)   $options['testFilter']=$ooAdrFilter;
        $items = $this->paginate($rep,$perPage,$currentPage,$options);//

        return $items;




    }

    public function getMonitorPMO(Request $request)
    {

        $ooFilter = $request->input('ooFilter');
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
            //    $year_id = get_year_now();
            // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
            if ( $accall==1){
                $ooFilter = $request->input('ooFilter');
            } else {
                $ooFilter = $user_oo;
            }
        }

        $okrugFilter = $request->input('okrugFilter');
        $mrsdFilter = $request->input('mrsdFilter');
        $adressFilter = $request->input('adressFilter');

        $error_new = "";
        $year_id = get_year_now();
        if (!is_null($year_id)) {
            //подстановка фильтра
            // Прошли тестирование
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed'] = $data->count();

            //отказ
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
              ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '5')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz = $data->count();
            $output['otkaz'] = $otkaz;

            //В плане
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1','!=', null)
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all = $data->count();
            $output['planned'] = $planned_all;
            // $output['planned'] = $planned_all - $otkaz - $no13 - $nopos - $nouse;
           // $output['to_test'] = $planned_all - $no13 - $nopos - $nouse;
           // $output['itog'] = $planned_all - $nouse;
            //Не запланировано-при наличии плана

            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1', null)
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_not = $data->count();
            $output['planned_not'] = $planned_not;
            $output['itog'] = $planned_all +$planned_not +$output['passed'] + $otkaz;

            //график справа
//пройден
            //1
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '1')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_num', '8')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);

            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_1'] = $data->count();

            //2
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_num', '10')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_2'] = $data->count();
            //3
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_num', '1')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $output['passed_3'] = $data->count();

//отказ
//1
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_num', '8')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '5')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_1 = $data->count();
            $output['otkaz_1'] = $otkaz_1;
//2
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_num', '10')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '5')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_2 = $data->count();
            $output['otkaz_2'] = $otkaz_2;
//3
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_num', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '5')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $otkaz_3 = $data->count();
            $output['otkaz_3'] = $otkaz_3;

            //в плане_1
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1','!=', null)
                ->where('spt_klass_num', '8')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_1 = $data->count();
            $output['planned_1']= $planned_all_1;

            //$planned_all_1 = $data->sum('spt_klass_kolvo');
            //$output['planned_1'] = $planned_all_1 - $otkaz_1 - $no13noposnouse_1 - $output['passed_1'];
            //$output['planned_11'] = $planned_all_1 - $no13noposnouse_1 ;
            //$output['podl_1'] = $planned_all_1 - $no13noposnouse_1;

            //в плане_2
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1','!=', null)
                ->where('spt_klass_num', '10')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_2 = $data->count();
            $output['planned_2']= $planned_all_2;
            //$planned_all_2 = $data->sum('spt_klass_kolvo');
            //->sum('spt_klass_kolvo');
           // $output['planned_2'] = $planned_all_2 - $otkaz_2 - $no13noposnouse_2 - $output['passed_2'];
           // $output['planned_22'] = $planned_all_2 -  $no13noposnouse_2 ;
           // $output['podl_2'] = $planned_all_2 - $no13noposnouse_2;
            //в плане_3
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1','!=', null)
                ->where('spt_klass_num', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz', '0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_3 = $data->count();
            $output['planned_3']= $planned_all_3;
            //$planned_all_3 = $data->sum('spt_klass_kolvo');
            //$output['planned_3'] = $planned_all_3 - $otkaz_3 - $no13noposnouse_3 - $output['passed_3'];
            //$output['planned_33'] = $planned_all_3 - $no13noposnouse_3 ;
            //$output['podl_3'] = $planned_all_3 - $no13noposnouse_3;
            $output['planned_all'] = $output['planned_1'] + $output['planned_2'] + $output['planned_3'];// - $output['passed'];


            //в плане_1o
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1', null)
                ->where('spt_klass_num', '8')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_1o = $data->count();
            $output['planned_1o']= $planned_all_1o;
            $output['podl_1'] = $planned_all_1 + $planned_all_1o + $otkaz_1 + $output['passed_1'];
                       //в плане_2o
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1', null)
                ->where('spt_klass_num', '10')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_2o = $data->count();
            $output['planned_2o']= $planned_all_2o;

            $output['podl_2'] = $planned_all_2 + $planned_all_2o + $otkaz_2 + $output['passed_2'];
             //в плане_3 o
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_m_date1', null)
                ->where('spt_klass_num', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'0')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $planned_all_3o = $data->count();
            $output['planned_3o']= $planned_all_3o;

            $output['podl_3'] = $planned_all_3 + $planned_all_3o + $otkaz_3 + $output['passed_3'];
            //$output['kontingent'] = get_user_kontingent($userId);

            //причины не прохождения


            $data = spt_kod::select('spt_kod_m_otkaz',DB::raw('COUNT(*) as count_row'))
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                //->where('spt_klass_num', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','!=' ,'0')
                ->where('spt_kod_m_otkaz','!=' ,'5')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->groupBy('spt_kod_m_otkaz')->get();
            $output['reazons'] = $data;
        //причины поштучно

            //в r1
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'1')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_1 = $data->count();
            $output['reason_1']= $reason_1;
            //в r2
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'2')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_2 = $data->count();
            $output['reason_2']= $reason_2;

            //в r3
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'3')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_3 = $data->count();
            $output['reason_3']= $reason_3;
            //в r4
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'4')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_4 = $data->count();
            $output['reason_4']= $reason_4;
            //в r6
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'6')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_6 = $data->count();
            $output['reason_6']= $reason_6;
            //в r7
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'7')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_7 = $data->count();
            $output['reason_7']= $reason_7;

            $r_itog = $reason_1 + $reason_2 + $reason_3 + $reason_4 + $reason_6;
            $output['r_itog']=$r_itog;
            //
            //
        } else {
            $error_new = " нет данных";
            $output['error'] = $error_new;
        }

        $output['accall'] = $accall;
        $output['ooFilter'] =$ooFilter;
        // $output['error'] = $error_new;
        return json_encode($output);
    }

    public function getPMOReportAItog(Request $request)
    {
        $okrugFilter = null;
        $ooFilter = $request->get('ooFilter');
        $okrugFilter0 = $request->get('okrugFilter');
        if (!is_null($okrugFilter0)){
            $okrugFilter1 =msk_okrug::where('id_okrn','=',$okrugFilter0)->first();
            $okrugFilter = $okrugFilter1['okrug_name'];
        }
        $q = $request->get('q');
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            //    $user_oo = get_user_oo($userId);
            //   $year_id = get_year_now();
            // if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
        }
        if($accall==1){
            $currentPage = $request->get('currentPage');
            $perPage = $request->get('perPage');

            $datarep = spt_rep_list::orderby('spt_rep_list_id','DESC')->where('spt_rep_list_status','=','1')->where('spt_rep_list_type','=','5')->first();


            if(!is_null($datarep)){

                $report_id = $datarep->spt_rep_list_id;

                $data = spt_reports::where('spt_rep_list_id','=',$report_id);
                if (!is_null($q)) $data = $data->where('F4', 'ILIKE', "%{$q}%");
                if ($ooFilter) $data = $data->where('F20', $ooFilter);
                if ($okrugFilter) $data = $data->where('F2', $okrugFilter);
                $data=$data->orderby('spt_reports_id')->paginate($perPage,['*'],null,$currentPage);
                //->get();

            } else {
                $data['ERROR'] = 'не получены параметры';

            }
        } else {
            $data['ERROR'] = 'нет доступа';

        }
        return json_encode($data);
    }
    public function getPMOReportAItog_bk(Request $request)
    {

        $ooFilter = $request->input('ooFilter');
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $user_oo = get_user_oo($userId);
           if ( $accall==1){
                $ooFilter0 = $request->input('ooFilter');
                if(!is_null($ooFilter0)){
                    $ooFilter = $ooFilter0;
                }
            } else {
                $ooFilter = $user_oo;
            }
        }
        $options=[];
        $okrugFilter = $request->input('okrugFilter');
        $mrsdFilter = $request->input('mrsdFilter');
        $adressFilter = $request->input('adressFilter');

        $year_id = get_year_now();
        if (!is_null($year_id)) {

            $data = spt_klass::select('id_msk_okrug')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
//                ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
  //              ->where('spt_kod_nouse', '0')
                //->where('spt_kod_m_otkaz','=' ,'0')
                //->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $F2 = $data->count();
            $data = spt_klass::select('id_mrsd_num')
                 ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
 //               ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
       //         ->where('spt_kod_nouse', '0')
                //->where('spt_kod_m_otkaz','=' ,'0')
                //->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $F3 = $data->count();
            $data = spt_klass::select('spt_klass_oo_bd_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
   //             ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
    //            ->where('spt_kod_nouse', '0')
                //->where('spt_kod_m_otkaz','=' ,'0')
                //->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $F4 = $data->count();

            $data = spt_klass::select('spt_klass_oo_bd_id_adr_name')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
      //          ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
     //           ->where('spt_kod_nouse', '0')
                //->where('spt_kod_m_otkaz','=' ,'0')
                //->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $F5 = $data->count();
            $data = spt_klass::select('spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
           //     ->where('spt_kod_active', '0')
                ->where('spt_klass_m_pmo_acc', '1')
           //     ->where('spt_kod_nouse', '0')
                //->where('spt_kod_m_otkaz','=' ,'0')
                //->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();
            $F6 = $data->count();
            $data_nouse = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                //   ->WHERE ('spt_klass_oo_bd_id', '=', $datak['msk_oo_id'])
           //     ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', $year_id)
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->WHERE ('spt_kod_nouse', '=', '1')
                ->where('spt_klass_m_pmo_acc', '1')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data_nouse= $data_nouse->get()->count();
//подлежит
            $data = spt_klass::select('spt_klass_kolvo')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $klass_sum = $data->sum('spt_klass_kolvo');

            $F8 = $klass_sum -  $data_nouse;
//приняли
            $data_prin = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
             //   ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->WHERE ('spt_year_id', '=', $year_id)
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->where('spt_kod_m_otkaz','=' ,'0')
                ->where('spt_kod_m_status', '1')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data_prin=  $data_prin->get()->count();
            $F9 = $data_prin;
            if($F9 !=0) { $F10 = round($F9/$F8,2);}
            else { $F10 = 0;}
            $data_otkaz = spt_klass::SELECT('spt_kod_id')
                ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
              //  ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                 ->WHERE ('spt_year_id', '=', $year_id)
                ->WHERE ('spt_kod_otkaz', '=', '0')
                ->where('spt_klass_m_pmo_acc', '1')
                ->WHERE ('spt_kod_nouse', '=', '0')
                ->WHERE ('spt_kod_nopos', '=', '0')
                ->WHERE ('spt_kod_no13', '=', '0')
                ->where('spt_kod_m_otkaz','=' ,'5')
                ->where('spt_kod_m_status', '0')
                ->WHERE ('spt_klass_block','=','0')
                ->WHERE ('spt_kod_active','=','0');
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data_otkaz= $data_otkaz->get()->count();
            $F11 = $data_otkaz;
            if($F8 !=0) { $F12 = round($F11/$F8,2);}
            else { $F12 = 0;}

            $F13 = $F8-$F9 -  $F11;
            if($F8 !=0) { $F14 = round($F13/$F8,2);}
            else { $F14 = 0;}
            //в r1
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
            //    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'1')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_1 = $data->count();
            $F15= $reason_1;
            //в r2
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
            //    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'2')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_2 = $data->count();
            $F16= $reason_2;

            //в r3
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
            //    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'3')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_3 = $data->count();
            $F17= $reason_3;
            //в r4
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
          //      ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'4')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_4 = $data->count();
            $F18= $reason_4;
            //в r6
            $data = spt_kod::select('spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
            //    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_m_otkaz','=' ,'6')
                ->where('spt_kod_m_status', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
            $data = $data->distinct();

            $reason_6 = $data->count();
            $F19= $reason_6;


            $rep = new Collection;

//формируем массив

            $id_i = 1;
            $currentPage = $request->get('currentPage');
            $perPage = $request->get('perPage');
            //  $ooFilter = $request->input('ooFilter');
            $ooAdrFilter = $request->adrFilter;
          //  $testFilter = $request->input('testFilter');
            $q = $request->input('q');

            //линию в коллекцию
            $rep->push((object)[
                'F1' => 'Итого:',
                'F2' => $F2,
                'F3' =>  $F3,
                'F4' => $F4,
                'F5' => $F5,
                'F6' => $F6,
                'F7' => ' ',
                'F8' => $F8,
                'F9' => $F9,
                'F10' => $F10,
                'F11' => $F11,
                'F12' => $F12,
                'F13' => $F13,
                'F14' => $F14,
                'F15' => $F15,
                'F16' => $F16,
                'F17' => $F17,
                'F18' => $F18,
                'F19' => $F19
                //'F20' => $F20


            ]);

            $id_i = $id_i + 1;
//шапка---
            //

            $data = spt_klass::select('spt_year_name','okrug_name','mrsd_num','msk_oo_name','spt_klass_oo_bd_id_adr_name','spt_klass_num','spt_klass_liter','spt_klass_m_date1','spt_klass_m_date2')
             //   ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->LEFTJOIN( 'mrsd_info',  'msk_oo.id_mrsd_num','mrsd_info.mrsd_id')
                ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
                ->where('spt_klass_m_pmo_acc', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
            if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
            if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
            if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
          //  $data = $data->distinct();
            $data = $data->get();
            foreach($data as $datak) {
                $data_nouse = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                 //   ->WHERE ('spt_klass_oo_bd_id', '=', $datak['msk_oo_id'])
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->WHERE ('spt_year_id', '=', $year_id)
                    ->WHERE ('spt_kod_otkaz', '=', '0')
                    ->WHERE ('spt_kod_nouse', '=', '1')
                    ->WHERE ('spt_kod_nopos', '=', '0')
                    ->WHERE ('spt_kod_no13', '=', '0')
                    ->WHERE ('spt_klass_block','=','0')
                    ->WHERE ('spt_kod_active','=','0');
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data_nouse= $data_nouse->get()->count();
//подлежит
              $F8 = $datak['spt_klass_kolvo'] -  $data_nouse;
//приняли
                $data_prin = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->WHERE ('spt_year_id', '=', $year_id)
                    ->WHERE ('spt_kod_otkaz', '=', '0')
                    ->WHERE ('spt_kod_nouse', '=', '0')
                    ->WHERE ('spt_kod_nopos', '=', '0')
                    ->WHERE ('spt_kod_no13', '=', '0')
                    ->where('spt_kod_m_otkaz','=' ,'0')
                    ->where('spt_kod_m_status', '1')
                    ->WHERE ('spt_klass_block','=','0')
                    ->WHERE ('spt_kod_active','=','0');
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data_prin=  $data_prin->get()->count();
              $F9 = $data_prin;
              if($F8 !=0) { $F10 = round($F9/$F8,2);}
              else { $F10 = 0;}
                $data_otkaz = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin ('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin( 'msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin( 'mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                  //  ->WHERE ('spt_year_id', '=', $year_id)
                    ->WHERE ('spt_kod_otkaz', '=', '0')
                    ->WHERE ('spt_kod_nouse', '=', '0')
                    ->WHERE ('spt_kod_nopos', '=', '0')
                    ->WHERE ('spt_kod_no13', '=', '0')
                    ->where('spt_kod_m_otkaz','=' ,'5')
                    ->where('spt_kod_m_status', '0')
                    ->WHERE ('spt_klass_block','=','0')
                    ->WHERE ('spt_kod_active','=','0');
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data_otkaz= $data_otkaz->get()->count();
               $F11 = $data_otkaz;
                if($F8 !=0) { $F12 = round($F11/$F8,2);}
                else { $F12 = 0;}

                   $F13 = $F8 - $F9-  $F11;
                if($F8 !=0) { $F14 = round($F13/$F8,2);}
                else { $F14 = 0;}
                //в r1
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz','=' ,'1')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data = $data->distinct();

                $reason_1 = $data->count();
                $F15= $reason_1;
                //в r2
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz','=' ,'2')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data = $data->distinct();

                $reason_2 = $data->count();
                $F16= $reason_2;

                //в r3
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz','=' ,'3')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data = $data->distinct();

                $reason_3 = $data->count();
                $F17= $reason_3;
                //в r4
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz','=' ,'4')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data = $data->distinct();

                $reason_4 = $data->count();
                $F18= $reason_4;
                //в r6
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->WHERE ('spt_klass_id', '=', $datak['spt_klass_id'])
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz','=' ,'6')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                if ($ooFilter) $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
                if ($okrugFilter) $data = $data->where('id_msk_okrug', $okrugFilter);
                if ($mrsdFilter) $data = $data->where('id_mrsd_num', $mrsdFilter);
                if ($adressFilter) $data = $data->where('spt_klass_oo_bd_id_adr', $adressFilter);
                $data = $data->distinct();

                $reason_6 = $data->count();
                $F19= $reason_6;


                //линию в коллекцию
                $rep->push((object)[
                    'F1' => $datak['spt_year_name'],
                    'F2' => $datak['okrug_name'],
                    'F3' =>  $datak['mrsd_num'],
                    'F4' => $datak['msk_oo_name'],
                    'F5' => $datak['spt_klass_oo_bd_id_adr_name'],
                    'F6' => $datak['spt_klass_num'] . " " . $datak['spt_klass_liter'],
                    'F7' => $datak['spt_klass_m_date1']. "-" .$datak['spt_klass_m_date2'],
                    'F8' => $F8,
                    'F9' => $F9,
                    'F10' => $F10,
                    'F11' => $F11,
                    'F12' => $F12,
                    'F13' => $F13,
                    'F14' => $F14,
                    'F15' => $F15,
                    'F16' => $F16,
                    'F17' => $F17,
                    'F18' => $F18,
                    'F19' => $F19
                    //'F20' => $F20


                ]);

                $id_i = $id_i + 1;

            }



        } else {
            $error_new = " нет данных";
            $options['error'] = $error_new;
        }
//данные для шапки
    //    $options=[];
//return json_encode($rep);
        //$tasks = Task::all();
        //Response::json($tasks->toArray());
        //$currentPage = $request->get('currentPage');
        //$perPage = $request->get('perPage');
        if ($ooFilter)   $options['ooFilter']=$ooFilter;
        if ($okrugFilter)   $options['okrugFilter']=$okrugFilter;
        //   if ($testFilter)   $options['testFilter']=$testFilter;

        $items = $this->paginate($rep,$perPage,$currentPage,$options);//
        return $items;
      ///  $output['accall'] = $accall;
     ///   $output['ooFilter'] =$ooFilter;
        // $output['error'] = $error_new;
     ///   return json_encode($output);
    }

}
