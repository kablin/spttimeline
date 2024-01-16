<?php

namespace App\Http\Controllers;


use App\Exports\getSptReportSchoolItogXlsxs;
use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rep_list;
use App\Models\spt_reports;
use App\Models\spt_rezult;
use App\Models\spt_api_oo;
use App\Models\Msk_oo;
use App\Models\spt_rezult_decode;
use Illuminate\Http\Request;
use App\Exports\getSptReportItog2Xlsx;
use App\Exports\getSptReportItogRiskXlsx;
use App\Exports\nukeExport;
use App\Exports\getSptReportSchoolItogXlsx;
use App\Exports\getSptQListXlsx;
use App\Exports\getJ1_1xlsx;
use App\Exports\getJ2_1xlsx;
use App\Exports\getJ3_1xlsx;
use App\Exports\getJ1_red1xlsx;
use App\Exports\getJ2_red1xlsx;
//use App\Exports\getJ3_red1xlsx;
use App\Exports\getAccessListXlsx;
use App\Exports\getJ1_red2xlsx;
use App\Exports\getJ2_red2xlsx;
use App\Exports\getJ3_red2xlsx;
use App\Exports\getJ1_green1xlsx;
use App\Exports\getJ2_green1xlsx;
use App\Exports\getJ3_green1xlsx;
use App\Exports\getSptReportAttXlsx;
use App\Exports\getSptProfMonitoringXlsx;
use App\Exports\getSptRezKodeXlsx;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    //
    public function getAcccessListXlsx(Request $request)
    {
        $key = "";
        if(!is_null($request->q)){
            $key  = $request->q;
        }

        return (new getAccessListXlsx($key))->download('report_access.xlsx');
    }

    public function getSptQListXlsx(Request $request)
    {
        $spt_rez_id = 0;
        if(!is_null($request->rez_id)){
            $spt_rez_id  = $request->rez_id;
        }
        $kod = 0;
        if(!is_null($request->kod)){
            $kod  = $request->kod;
        }

      //  return Excel::download(new getSptQListXlsx, 'report_q.xlsx');
        return (new getSptQListXlsx($spt_rez_id,$kod))->download('report_q.xlsx');
    }
    public function getSptProfMonitoringXlsx() //Request $request
    {
        return Excel::download(new getSptProfMonitoringXlsx, 'report_prof.xlsx');

    }
    public function getSptRezKodeXlsx(Request $request) //
    {
        $kod = 0;
        if(!is_null($request->spt_kod_kod)){
            $kod  = $request->spt_kod_kod;
        }
        return Excel::download(new getSptRezKodeXlsx($kod), 'report_ind.xlsx');

    }
    public function getSptReportAttXls(Request $request) //Request $request
    {
        return Excel::download(new getSptReportAttXlsx($request->input('x1'),$request->input('x2'),$request->input('x3'),$request->input('x4')), 'report_att.xlsx');

    }

    public function getSptReportItogXls() //Request $request
            {
        return Excel::download(new getSptReportItog2Xlsx, 'report1.xlsx');
        //return (new getSptReportItogXlsx)->download('report1.xlsx');
    }
    public function getSptReportItogRisk() //Request $request
    {
        return Excel::download(new getSptReportItogRiskXlsx, 'report2.xlsx');

    }
    public function getnukeExport() //Request $request
    {
        return Excel::download(new nukeExport, 'report_nuke.xlsx');
            }
    public function getSptReportSchoolItogXlsx() //Request $request
    {
        return Excel::download(new getSptReportSchoolItogXlsx(), 'report2.xlsx');
        //return (new getSptReportItogXlsx)->download('report1.xlsx');
    }
    public function getJ1_1xlsx()
    {
        return Excel::download(new getJ1_1xlsx, 'report1_1.xlsx');
    }

    public function getJ2_1xlsx()
    {
        return Excel::download(new getJ2_1xlsx, 'report2_1.xlsx');
    }

    public function getJ3_1xlsx()
    {
        return Excel::download(new getJ3_1xlsx, 'report3_1.xlsx');
    }


    public function getJ1_red1xlsx()
    {
        return Excel::download(new getJ1_red1xlsx, 'report1_1r.xlsx');
    }
    public function getJ1_red2xlsx(Request $request)
    {
       $kod  = $request->n_min_pl;
        return (new getJ1_red2xlsx($kod))->download('report1_2r.xlsx');
        //return Excel::download(new getJ1_red2xlsx, 'report1_2r.xlsx');
    }
    public function getJ1_green1xlsx()
    {
        return Excel::download(new getJ1_green1xlsx, 'report1_1g.xlsx');
    }
    public function getJ2_red1xlsx()
    {
        return Excel::download(new getJ2_red1xlsx, 'report2_1r.xlsx');
    }
    public function getJ2_red2xlsx(Request $request)
    {
        $kod  = $request->n_min_p;
        return (new getJ2_red2xlsx($kod))->download('report2_2r.xlsx');
        //return Excel::download(new getJ2_red2xlsx, 'report2_2r.xlsx');
    }
    public function getJ2_green1xlsx()
    {
        return Excel::download(new getJ2_green1xlsx, 'report2_1g.xlsx');
    }

    public function getJ3_red2xlsx(Request $request)
    {
        $kod  = $request->n_max_o;
        return (new getJ3_red2xlsx($kod))->download('report3_2r.xlsx');

        //return Excel::download(new getJ3_red1xlsx, 'report3_1r.xlsx');
    }
  /*  public function getJ3_red2xlsx()
    {
        return Excel::download(new getJ3_red2xlsx, 'report3_2r.xlsx');
    }
  */
    public function getJ3_green1xlsx(Request $request)
    {
        $kod  = $request->n_min_o;
        return (new getJ3_green1xlsx($kod))->download('report3_1g.xlsx');
        //return Excel::download(new getJ3_green1xlsx, 'report3_1g.xlsx');
    }

    public static function rep_itog_risk_save($start)
    {
//        $rep = new Collection;
        ini_set("memory_limit", "10512M");
        ini_set("default_socket_timeout", 10000);
        if ($start == 1) {
            $spt_repe = spt_rep_list::where('spt_rep_list_type','=','2')->orderby('spt_rep_list_id','DESC')->first();
            if(!is_null($spt_repe)) {$spt_rep_del = $spt_repe['spt_rep_list_id'];} else {$spt_rep_del = 0;}
            $SPT_REP = new spt_rep_list;
            $SPT_REP->spt_rep_list_type = 2;
            $SPT_REP->spt_rep_list_name = "Генератор итогового отчета по рискам";
            $SPT_REP->spt_rep_list_date = date('Y-m-d');
            $SPT_REP->spt_rep_list_comment = "Сформировано " . date('Y-m-d H:i:s');
            $SPT_REP->save();
            $report_id = $SPT_REP->spt_rep_list_id;

            $dataklass = spt_rezult_decode::select('spt_rezult_decode_oo as oo','spt_rezult_decode_klass_id as klass_id','spt_type_type_name')
                //->WHEREIN('spt_rezult_decode_rez',  ['Высочайшая вероятность', 'Высокая вероятность'])
               ->WHERE('spt_rezult_decode_rez',  '=','Высочайшая вероятность')
                ->LEFTJOIN( 'spt_type',  'spt_rezult_decode.spt_rezult_decode_type','spt_type.spt_type_id_type')
                ->where('spt_rezult_decode_year', '=', get_year_now())
                ->distinct()
                ->orderby('spt_rezult_decode_oo','asc')
                ->get();
            if(!is_null($dataklass)) {
                $id_i = 1;
                foreach ($dataklass as $data) {

                    $dataoo = Msk_oo::JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
                        ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                        ->where('msk_oo_id', '=', $data['oo'])
                        ->first();
                    $dataklass = spt_klass::where('spt_klass_id', '=', $data['klass_id'])->first();
                    $klass_count = $dataklass->spt_klass_kolvo;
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

                    if (($klass_count - $nouse) != 0) {
                        $pno13p = round(100 * ($no13 + $nopos) / ($klass_count - $nouse), 0);
                    } else {
                        $pno13p = 0;
                    }
                    if (($klass_count - $nouse) != 0) {
                        $ppodl = round(100 * ($klass_count - $nouse - $no13 - $nopos) / ($klass_count - $nouse), 0);
                    } else {
                        $ppodl = 0;
                    }
                    $podl = $klass_count - $nouse - $no13 - $nopos;
                    if ($podl != 0) {
                        $potkaz = round(100 * ($otkaz) / ($podl), 0);
                    } else {
                        $potkaz = 0;
                    }
                    if ($podl != 0) {
                        $ppass = round(100 * ($passed_count) / ($podl), 0);
                    } else {
                        $ppass = 0;
                    }
                    $cleft = $podl - $otkaz - $passed_count;
                    if ($podl != 0) {
                        $pleft = round(100 * ($cleft) / ($podl), 0);
                    } else {
                        $pleft = 0;
                    }
                    $data_1 = spt_rezult_decode::WHERE('spt_rezult_decode_rez', '=', 'Низкая вероятность')
                        ->where('spt_rezult_decode_klass_id', '=', $klass_id)
                        ->where('spt_rezult_decode_status', '=', '1')
                        ->where('spt_rezult_decode_year', '=', get_year_now())
                        ->get();
                    $count_1 = $data_1->count();
                    $data_2 = spt_rezult_decode::WHERE('spt_rezult_decode_rez', '=', 'Средняя вероятность')
                        ->where('spt_rezult_decode_status', '=', '1')
                        ->where('spt_rezult_decode_klass_id', '=', $klass_id)
                        ->where('spt_rezult_decode_year', '=', get_year_now())
                        ->get();
                    $count_2 = $data_2->count();
                    $data_3 = spt_rezult_decode::WHERE('spt_rezult_decode_rez', '=', 'Высокая вероятность')
                        ->where('spt_rezult_decode_status', '=', '1')
                        ->where('spt_rezult_decode_klass_id', '=', $klass_id)
                        ->where('spt_rezult_decode_year', '=', get_year_now())
                        ->get();
                    $count_3 = $data_3->count();
                    $data_4 = spt_rezult_decode::WHERE('spt_rezult_decode_rez', '=', 'Высочайшая вероятность')
                        ->where('spt_rezult_decode_status', '=', '1')
                        ->where('spt_rezult_decode_klass_id', '=', $klass_id)
                        ->where('spt_rezult_decode_year', '=', get_year_now())
                        ->get();
                    $count_4 = $data_4->count();
                    if ($passed_count == 0) {
                        $pcount_1 = '0';
                        $pcount_2 = '0';
                        $pcount_3 = '0';
                        $pcount_4 = '0';
                    } else {

                        $pcount_1 = round(100 * ($count_1) / ($passed_count), 0);
                        $pcount_2 = round(100 * ($count_2) / ($passed_count), 0);
                        $pcount_3 = round(100 * ($count_3) / ($passed_count), 0);
                        $pcount_4 = round(100 * ($count_4) / ($passed_count), 0);

                    }


                    $F1 = $id_i;
                    $F2 = $dataoo['mrsd_num'];
                    $F3 = $dataoo['okrug_name'];
                    $F4 = $dataoo['msk_oo_name'];
                    $F5 = $data['klass_id'];
                    $F6 = $dataklass['spt_klass_oo_bd_id_adr_name'];
                    $F7 = $dataklass['spt_klass_num'] . " " . $dataklass['spt_klass_liter'];
                    $F8 = $klass_count - $nouse;
                    $F9 = $no13 + $nopos;
                    $F10 = $pno13p;
                    $F11 = $podl;
                    $F12 = $ppodl;
                    $F13 = $otkaz;
                    $F14 = $potkaz;
                    $F15 = $passed_count;
                    $F16 = $ppass;
                    $F17 = $cleft;
                    $F18 = $pleft;
                    $F19 = $count_1;
                    $F20 = $pcount_1;
                    $F21 = $count_2;
                    $F22 = $pcount_2;
                    $F23 = $count_3;
                    $F24 = $pcount_3;
                    $F25 = $count_4;
                    $F26 = $pcount_4;
                    $F27 = $data['spt_type_type_name'];;
                    $SPT_REPORTS = new spt_reports;
                    $SPT_REPORTS->spt_reports_type = 2;
                    $SPT_REPORTS->spt_rep_list_id = $report_id;
                    $SPT_REPORTS->F1 = $F1;
                    $SPT_REPORTS->F2 = $F2;
                    $SPT_REPORTS->F3 = $F3;
                    $SPT_REPORTS->F4 = $F4;
                    $SPT_REPORTS->F5 = $F5;
                    $SPT_REPORTS->F6 = $F6;
                    $SPT_REPORTS->F7 = $F7;
                    $SPT_REPORTS->F8 = $F8;
                    $SPT_REPORTS->F9 = $F9;
                    $SPT_REPORTS->F10 = $F10;
                    $SPT_REPORTS->F11 = $F11;
                    $SPT_REPORTS->F12 = $F12;
                    $SPT_REPORTS->F13 = $F13;
                    $SPT_REPORTS->F14 = $F14;
                    $SPT_REPORTS->F15 = $F15;
                    $SPT_REPORTS->F16 = $F16;
                    $SPT_REPORTS->F17 = $F17;
                    $SPT_REPORTS->F18 = $F18;
                    $SPT_REPORTS->F19 = $F19;
                    $SPT_REPORTS->F20 = $F20;
                    $SPT_REPORTS->F21 = $F21;
                    $SPT_REPORTS->F22 = $F22;
                    $SPT_REPORTS->F23 = $F23;
                    $SPT_REPORTS->F24 = $F24;
                    $SPT_REPORTS->F25 = $F25;
                    $SPT_REPORTS->F26 = $F26;
                    $SPT_REPORTS->F27 = $F27;
                    //  $SPT_REP->spt_rep_list_date = date('Y-m-d');
                    //  $SPT_REP->spt_rep_list_comment = "Сформировано ".date('Y-m-d H:i:s');
                    $SPT_REPORTS->save();
                    //= $SPT_REP->spt_rep_list_id;
                    $id_i = $id_i + 1;

                }
                $data['rows'] = $id_i;
            }else {
                $data['error'] ="Нет данных для отчета";
            }
    }else {
$data['error'] ="Запуск без параметра";
}
        //удаление $spt_rep_del
        if ($spt_rep_del!=0)
        {$resdel=spt_reports::where('spt_rep_list_id',$spt_rep_del)->delete();}
return json_encode($data);
    }

    public static function rep_PMO_itog_save($start)
    {
      //  $rep = new Collection;
        ini_set("memory_limit", "10512M");
        ini_set("default_socket_timeout", 10000);
        if ($start == 1) {


            $SPT_REP = new spt_rep_list;
            $SPT_REP->spt_rep_list_type = 5;
            $SPT_REP->spt_rep_list_name = "Генератор итогового отчета ПМО";
            $SPT_REP->spt_rep_list_date = date('Y-m-d');
            $SPT_REP->spt_rep_list_comment = "Сформировано " . date('Y-m-d H:i:s');
            $SPT_REP->save();
            $report_id = $SPT_REP->spt_rep_list_id;

            //расчет шапки
            $year_id = get_year_now();
            if (!is_null($year_id)) {
                $id_i = 1;
                $data = spt_klass::select('id_msk_okrug')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();
                $Fi2 = $data->count();
                $data = spt_klass::select('id_mrsd_num')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);

                $data = $data->distinct();
                $Fi3 = $data->count();
                $data = spt_klass::select('spt_klass_oo_bd_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();
                $Fi4 = $data->count();

                $data = spt_klass::select('spt_klass_oo_bd_id_adr_name')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();
                $Fi5 = $data->count();
                $data = spt_klass::select('spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();
                $Fi6 = $data->count();
                $data_nouse = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                    ->WHERE('spt_year_id', '=', $year_id)
                    ->WHERE('spt_kod_otkaz', '=', '0')
                    ->WHERE('spt_kod_nouse', '=', '1')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->WHERE('spt_kod_nopos', '=', '0')
                    ->WHERE('spt_kod_no13', '=', '0')
                    ->WHERE('spt_klass_block', '=', '0')
                    ->WHERE('spt_kod_active', '=', '0');
                $data_nouse = $data_nouse->get()->count();
//подлежит
                $data = spt_klass::select('spt_klass_kolvo')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_u_year', $year_id);
                $klass_sum = $data->sum('spt_klass_kolvo');

                $Fi8 = $klass_sum - $data_nouse;
//приняли
                $data_prin = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                    ->WHERE('spt_year_id', '=', $year_id)
                    ->WHERE('spt_kod_otkaz', '=', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->WHERE('spt_kod_nouse', '=', '0')
                    ->WHERE('spt_kod_nopos', '=', '0')
                    ->WHERE('spt_kod_no13', '=', '0')
                    ->where('spt_kod_m_otkaz', '=', '0')
                    ->where('spt_kod_m_status', '1')
                    ->WHERE('spt_klass_block', '=', '0')
                    ->WHERE('spt_kod_active', '=', '0');

                $data_prin = $data_prin->get()->count();
                $Fi9 = $data_prin;
                if ($Fi9 != 0) {
                    $Fi10 = round($Fi9 / $Fi8, 2);
                } else {
                    $Fi10 = 0;
                }
                $data_otkaz = spt_klass::SELECT('spt_kod_id')
                    ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                    ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                    ->WHERE('spt_year_id', '=', $year_id)
                    ->WHERE('spt_kod_otkaz', '=', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->WHERE('spt_kod_nouse', '=', '0')
                    ->WHERE('spt_kod_nopos', '=', '0')
                    ->WHERE('spt_kod_no13', '=', '0')
                    ->where('spt_kod_m_otkaz', '=', '5')
                    ->where('spt_kod_m_status', '0')
                    ->WHERE('spt_klass_block', '=', '0')
                    ->WHERE('spt_kod_active', '=', '0');

                $data_otkaz = $data_otkaz->get()->count();
                $Fi11 = $data_otkaz;
                if ($Fi8 != 0) {
                    $Fi12 = round($Fi11 / $Fi8, 2);
                } else {
                    $Fi12 = 0;
                }

                $Fi13 = $Fi8 - $Fi9 - $Fi11;
                if ($Fi8 != 0) {
                    $Fi14 = round($Fi13 / $Fi8, 2);
                } else {
                    $Fi14 = 0;
                }
                //в r1
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz', '=', '1')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();

                $reason_1 = $data->count();
                $Fi15 = $reason_1;
                //в r2
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz', '=', '2')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();

                $reason_2 = $data->count();
                $Fi16 = $reason_2;

                //в r3
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz', '=', '3')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();

                $reason_3 = $data->count();
                $Fi17 = $reason_3;
                //в r4
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz', '=', '4')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();

                $reason_4 = $data->count();
                $Fi18 = $reason_4;
                //в r6
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_m_otkaz', '=', '6')
                    ->where('spt_kod_m_status', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->distinct();

                $reason_6 = $data->count();
                $Fi19 = $reason_6;
                $Fi1 = 'Итого:';
                $Fi7 = '';
                //сохранение шапки
                $SPT_REPORTS = new spt_reports;
                $SPT_REPORTS->spt_reports_type = 5;
                $SPT_REPORTS->spt_rep_list_id = $report_id;
                $SPT_REPORTS->F1 = $Fi1;
                $SPT_REPORTS->F2 = $Fi2;
                $SPT_REPORTS->F3 = $Fi3;
                $SPT_REPORTS->F4 = $Fi4;
                $SPT_REPORTS->F5 = $Fi5;
                $SPT_REPORTS->F6 = $Fi6;
                $SPT_REPORTS->F7 = $Fi7;
                $SPT_REPORTS->F8 = $Fi8;
                $SPT_REPORTS->F9 = $Fi9;
                $SPT_REPORTS->F10 = $Fi10;
                $SPT_REPORTS->F11 = $Fi11;
                $SPT_REPORTS->F12 = $Fi12;
                $SPT_REPORTS->F13 = $Fi13;
                $SPT_REPORTS->F14 = $Fi14;
                $SPT_REPORTS->F15 = $Fi15;
                $SPT_REPORTS->F16 = $Fi16;
                $SPT_REPORTS->F17 = $Fi17;
                $SPT_REPORTS->F18 = $Fi18;
                $SPT_REPORTS->F19 = $Fi19;


                $SPT_REPORTS->save();

                //расчет тела
                $id_i = $id_i + 1;


                $data = spt_klass::select('spt_year_name', 'okrug_name', 'mrsd_num', 'msk_oo_name','msk_oo_id', 'spt_klass_oo_bd_id_adr_name', 'spt_klass_num', 'spt_klass_liter', 'spt_klass_m_date1', 'spt_klass_m_date2')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                    ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
                    ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                    ->where('spt_klass_m_pmo_acc', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id);
                $data = $data->get();
                foreach ($data as $datak) {
                    $F1 = $datak['spt_year_name'];
                    $F2 = $datak['okrug_name'];
                    $F3 = $datak['mrsd_num'];
                    $F4 = $datak['msk_oo_name'];
                    $F20 = $datak['msk_oo_id'];
                    $F5 = $datak['spt_klass_oo_bd_id_adr_name'];
                    $F6 = $datak['spt_klass_num']." ". $datak['spt_klass_liter'];
                    $F7 = $datak['spt_klass_m_date1']." - ". $datak['spt_klass_m_date2'];
                    $data_nouse = spt_klass::SELECT('spt_kod_id')
                        ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                        ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                        ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->WHERE('spt_year_id', '=', $year_id)
                        ->WHERE('spt_kod_otkaz', '=', '0')
                        ->WHERE('spt_kod_nouse', '=', '1')
                        ->WHERE('spt_kod_nopos', '=', '0')
                        ->WHERE('spt_kod_no13', '=', '0')
                        ->WHERE('spt_klass_block', '=', '0')
                        ->WHERE('spt_kod_active', '=', '0');

                    $data_nouse = $data_nouse->get()->count();
//подлежит
                    $F8 = $datak['spt_klass_kolvo'] - $data_nouse;
//приняли
                    $data_prin = spt_klass::SELECT('spt_kod_id')
                        ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                        ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                        ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->WHERE('spt_year_id', '=', $year_id)
                        ->WHERE('spt_kod_otkaz', '=', '0')
                        ->WHERE('spt_kod_nouse', '=', '0')
                        ->WHERE('spt_kod_nopos', '=', '0')
                        ->WHERE('spt_kod_no13', '=', '0')
                        ->where('spt_kod_m_otkaz', '=', '0')
                        ->where('spt_kod_m_status', '1')
                        ->WHERE('spt_klass_block', '=', '0')
                        ->WHERE('spt_kod_active', '=', '0');

                    $data_prin = $data_prin->get()->count();
                    $F9 = $data_prin;
                    if ($F8 != 0) {
                        $F10 = round($F9 / $F8, 2);
                    } else {
                        $F10 = 0;
                    }
                    $data_otkaz = spt_klass::SELECT('spt_kod_id')
                        ->leftjoin('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                        ->leftjoin('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                        ->leftjoin('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->WHERE('spt_kod_otkaz', '=', '0')
                        ->WHERE('spt_kod_nouse', '=', '0')
                        ->WHERE('spt_kod_nopos', '=', '0')
                        ->WHERE('spt_kod_no13', '=', '0')
                        ->where('spt_kod_m_otkaz', '=', '5')
                        ->where('spt_kod_m_status', '0')
                        ->WHERE('spt_klass_block', '=', '0')
                        ->WHERE('spt_kod_active', '=', '0');

                    $data_otkaz = $data_otkaz->get()->count();
                    $F11 = $data_otkaz;
                    if ($F8 != 0) {
                        $F12 = round($F11 / $F8, 2);
                    } else {
                        $F12 = 0;
                    }

                    $F13 = $F8 - $F9 - $F11;
                    if ($F8 != 0) {
                        $F14 = round($F13 / $F8, 2);
                    } else {
                        $F14 = 0;
                    }
                    //в r1
                    $data = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->where('spt_klass_m_pmo_acc', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_m_otkaz', '=', '1')
                        ->where('spt_kod_m_status', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id);

                    $data = $data->distinct();

                    $reason_1 = $data->count();
                    $F15 = $reason_1;
                    //в r2
                    $data = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->where('spt_klass_m_pmo_acc', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_m_otkaz', '=', '2')
                        ->where('spt_kod_m_status', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id);

                    $data = $data->distinct();

                    $reason_2 = $data->count();
                    $F16 = $reason_2;

                    //в r3
                    $data = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->where('spt_klass_m_pmo_acc', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_m_otkaz', '=', '3')
                        ->where('spt_kod_m_status', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id);
                    $data = $data->distinct();

                    $reason_3 = $data->count();
                    $F17 = $reason_3;
                    //в r4
                    $data = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->where('spt_klass_m_pmo_acc', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_m_otkaz', '=', '4')
                        ->where('spt_kod_m_status', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id);
                    $data = $data->distinct();

                    $reason_4 = $data->count();
                    $F18 = $reason_4;
                    //в r6
                    $data = spt_kod::select('spt_kod_id')
                        ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                        ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                        ->where('spt_kod_active', '0')
                        ->WHERE('spt_klass_id', '=', $datak['spt_klass_id'])
                        ->where('spt_klass_m_pmo_acc', '1')
                        ->where('spt_kod_nouse', '0')
                        ->where('spt_kod_m_otkaz', '=', '6')
                        ->where('spt_kod_m_status', '0')
                        ->where('spt_klass_block', '0')
                        ->where('spt_klass_status', '1')
                        ->where('spt_klass_u_year', $year_id);
                    $data = $data->distinct();

                    $reason_6 = $data->count();
                    $F19 = $reason_6;


                    $id_i = $id_i + 1;

                    $SPT_REPORTS = new spt_reports;
                    $SPT_REPORTS->spt_reports_type = 5;
                    $SPT_REPORTS->spt_rep_list_id = $report_id;
                    $SPT_REPORTS->F1 = $F1;
                    $SPT_REPORTS->F2 = $F2;
                    $SPT_REPORTS->F3 = $F3;
                    $SPT_REPORTS->F4 = $F4;
                    $SPT_REPORTS->F5 = $F5;
                    $SPT_REPORTS->F6 = $F6;
                    $SPT_REPORTS->F7 = $F7;
                    $SPT_REPORTS->F8 = $F8;
                    $SPT_REPORTS->F9 = $F9;
                    $SPT_REPORTS->F10 = $F10;
                    $SPT_REPORTS->F11 = $F11;
                    $SPT_REPORTS->F12 = $F12;
                    $SPT_REPORTS->F13 = $F13;
                    $SPT_REPORTS->F14 = $F14;
                    $SPT_REPORTS->F15 = $F15;
                    $SPT_REPORTS->F16 = $F16;
                    $SPT_REPORTS->F17 = $F17;
                    $SPT_REPORTS->F18 = $F18;
                    $SPT_REPORTS->F19 = $F19;
                    $SPT_REPORTS->F20 = $F20;
                    $SPT_REPORTS->save();//сохранение тела
                }
                $datau['rows'] = $id_i;
            }
        }else {
            $datau['error'] ="Запуск без параметра";
        }
        return json_encode($datau);

        }



    public static function rep_itog_save($start)
    {
        $rep = new Collection;
        ini_set("memory_limit", "10512M");
        ini_set("default_socket_timeout", 10000);
        if($start==1) {


            $SPT_REP = new spt_rep_list;
            $SPT_REP->spt_rep_list_type = 1;
            $SPT_REP->spt_rep_list_name = "Генератор итогового отчета";
            $SPT_REP->spt_rep_list_date = date('Y-m-d');
            $SPT_REP->spt_rep_list_comment = "Сформировано ".date('Y-m-d H:i:s');
            $SPT_REP->save();
            $report_id = $SPT_REP->spt_rep_list_id;
//формируем массив
            /*
                         * итоги
                         * */
          //  'spt_year_id', 'spt_year_name',
         ///   $datari = spt_api_oo::SELECT( DB::raw('SUM(spt_api_oo_s1) as ss1i'),DB::raw('SUM(spt_api_oo_s2) as ss2i'),DB::raw('SUM(spt_api_oo_s3) as ss3i'),DB::raw('SUM(spt_api_oo_k1) as sk1i'),DB::raw('SUM(spt_api_oo_k2) as sk2i'),DB::raw('SUM(spt_api_oo_k3) as sk3i'),DB::raw('SUM(spt_api_oo_k4) as sk4i'),DB::raw('SUM(spt_api_oo_k5) as sk5i') )
          ///      ->JOIN('msk_oo', 'spt_api_oo.spt_api_oo_ekis_id', 'msk_oo.ekis_id')
                //->JOIN('spt_klass', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
             //   ->JOIN('spt_year', 'spt_api_oo.spt_api_oo_year', 'spt_year.spt_year_id')
             //   ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
             //   ->JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
              //  ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                //->where('spt_klass_status', '=', '1')
                //->where('spt_klass_block', '=', '0')
            //     ->where('spt_api_oo_year', '=', get_year_now())
            //    ->where('no_spt','=' ,'2')
            //    ->whereIn('msk_oo_id', function($query){
             //       $query->select('spt_klass_oo_bd_id')
             //           ->from(with(new spt_klass)->getTable())
                       // ->whereIn('category_id', ['223', '15'])
             //           ->where('spt_klass_status', '=', '1')
             //   ->where('spt_klass_block', '=', '0');
            //    })
            //    ->groupby( 'spt_year_name', 'spt_year_id' )
                //->get();
           //     ->first();
                //->get();
            $datari = spt_api_oo::SELECT( DB::raw('SUM(spt_api_oo_s1) as ss1i'),DB::raw('SUM(spt_api_oo_s2) as ss2i'),DB::raw('SUM(spt_api_oo_s3) as ss3i'),DB::raw('SUM(spt_api_oo_k1) as sk1i'),DB::raw('SUM(spt_api_oo_k2) as sk2i'),DB::raw('SUM(spt_api_oo_k3) as sk3i'),DB::raw('SUM(spt_api_oo_k4) as sk4i'),DB::raw('SUM(spt_api_oo_k5) as sk5i') )
                ->JOIN('msk_oo', 'spt_api_oo.spt_api_oo_ekis_id', 'msk_oo.ekis_id')
                ->where('spt_api_oo_year', '=', get_year_now())
                ->where('no_spt','=' ,'2')
                ->whereIn('msk_oo_id', function($query){
                    $query->select('spt_klass_oo_bd_id')
                        ->from(with(new spt_klass)->getTable())
                        ->where('spt_klass_status', '=', '1')
                        ->where('spt_klass_block', '=', '0');
                }) ->first();

            $datari2 = spt_klass::SELECT(DB::raw('SUM(spt_klass_kolvo) as sum_pupili')    )//, 'spt_year_id', 'spt_year_name'
            //    ->JOIN('spt_api_oo', 'msk_oo.ekis_id', 'spt_api_oo.spt_api_oo_ekis_id')
            //   ->JOIN('spt_klass', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
            // ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
            //   ->JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
            //  ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                ->where('spt_klass_status', '=', '1')
                ->where('spt_klass_block', '=', '0')
                ->where('spt_klass_u_year', '=', get_year_now())
                ->where('no_spt', '2')
            //  ->groupby( 'spt_year_name', 'spt_year_id' )
                ->first();
         //   $datak = spt_klass::SELECT( DB::raw('SUM(spt_klass_kolvo) as sum_pupil'))
          //      ->JOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
          //      ->where('spt_klass_status','=','1')
          //      ->where('spt_klass_block','=','0')
              //  ->where('spt_klass_oo_bd_id','=',$data['msk_oo_id'])
           //     ->where('spt_klass_u_year','=',get_year_now())->first();

            $Fi6 = $datari['ss1i'] + $datari['ss2i'] + $datari['ss3i'] + $datari['sk1i'] + $datari['sk2i'] + $datari['sk3i'] + $datari['sk4i'] + $datari['sk5i'];

            $data_nousei = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
              //  ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '1')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_no13i = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
              //  ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '1')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_noposi = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
             //   ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '1')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('no_spt', '2')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_otkazi = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
              //  ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '1')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('no_spt', '2')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $Fi9 = $data_noposi + $data_no13i;
            $Fi10 = 100*$Fi9 / $datari2['sum_pupili'];
            $Fi7 = $datari2['sum_pupili'] - $data_nousei;
            if ($Fi6 == 0) {
                $Fi8 = 0;
            } else {
                $Fi8 = 100*$Fi7 / $Fi6;
            }
            $Fi11 = $Fi7 - $Fi9; //подлежит

            if ($Fi7 == 0) {
                $Fi12 = 0;
            } else {
                $Fi12 = 100 * $Fi11 / $Fi7;
            }


            $Fi13 = $data_otkazi;//отказ

            if ($Fi11 == 0) {
                $Fi14 = 0;
            } else {
                //
                $Fi14 = 100 * $data_otkazi / $Fi11;
            }
            ini_set("memory_limit", "8512M");
          //  ini_set("default_socket_timeout", 10000);
        /*    $data_prini = spt_rezult::SELECT('spt_rezult_id')
                ->join('spt_kod','spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->join('spt_klass', 'spt_rezult.spt_rezult_klass_id', 'spt_klass.spt_klass_id')
               // ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
               // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
               // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_status', '=', '2')
                ->distinct()
                ->get()->count();*/
            $data_prini = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                //->join('spt_kod','spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->join('spt_klass', 'spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                //->WHERE('spt_kod_otkaz', '=', '0')
                //->WHERE('spt_kod_nouse', '=', '0')
                //->WHERE('spt_kod_nopos', '=', '0')
                //->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
              //  ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->distinct()
                ->get()->count();
            $data_dec_k= spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_klass', 'spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->whereRaw('spt_rezult_decode.spt_rezult_decode_fr_sum != spt_rezult_decode.spt_rezult_decode_fr_sum_k')
                ->distinct()
                ->get()->count();
            $Fi15 = $data_prini;//приняли участие

            if ($Fi11 == 0) {
                $Fi16 = 0;
            } else {
                $Fi16 = 100 * $data_prini / $Fi11;
            }


            $Fi17 = $Fi11 - $Fi13- $Fi15;//не отработано
            if ($Fi11 == 0) {
                $Fi18 = 0;
            } else {
                $Fi18 = 100 * $Fi17 / $Fi11;
            }

            $data_dec_1 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id',)
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
               // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1'])
                ->distinct()
                ->get()->count();

            $data_dec_2 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
              ->where('no_spt','=', '2')
               ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8'])
                ->distinct()
                ->get()->count();
            $data_dec_3 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '9')
                ->distinct()
                ->get()->count();
            $data_dec_4 = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_rezult_decode.spt_rezult_decode_kod_id','spt_kod.spt_kod_id', )
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                // ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt','=', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',  '=', '10')
                ->distinct()
                ->get()->count();
            $Fi19 = 0;//вероятность рискового поведения
            $Fi20 = 0;
            $Fi21 = $data_dec_1 + $data_dec_2 + $data_dec_3 + $data_dec_4;//ВПР
            $Fi22 = 0;
            $Fi23 = $data_dec_1;//Низкая
            if ($Fi21 == 0) {
                $Fi24 = 0;
            } else {
                $Fi24 = 100 * $Fi23 / $Fi21;
            }

            $Fi25 = $data_dec_2;//средняя
            if ($Fi21 == 0) {
                $Fi26 = 0;
            } else {
                $Fi26 = 100 * $Fi25 / $Fi21;
            }
            $Fi27 = $data_dec_3;//высокая

            if ($Fi21 == 0) {
                $Fi28 = 0;
            } else {
                $Fi28 = 100 * $Fi27 / $Fi21;
            }
            $Fi29 = $data_dec_4;//высочайшая
            if ($Fi21 == 0) {
                $Fi30 = 0;
            } else {
                $Fi30 = 100 * $Fi29 / $Fi21;
            }
            $Fi33 = $data_dec_k;//k3
            if ($Fi33 == 0) {
                $Fi34 = 0;
            } else {
                $Fi34 = 100 * $Fi33 / $Fi11;
            }
            $Fi8 = round($Fi8, 0);
            $Fi10 = round($Fi10, 0);
            $Fi12 = round($Fi12, 0);
            $Fi14 = round($Fi14, 0);
            $Fi16 = round($Fi16, 0);
            $Fi18 = round($Fi18, 0);
            $Fi20 = round($Fi20, 0);
            $Fi22 = round($Fi22, 0);
            $Fi24 = round($Fi24, 0);
            $Fi26 = round($Fi26, 0);
            $Fi28 = round($Fi28, 0);
            $Fi30 = round($Fi30, 0);
            $Fi34 = round($Fi34, 0);

            $Fi31="";

/*
            $rep->push((object)[
                'F1' => '0',
                'F2' => 'Итог:',
                'F3' => '',
                'F4' => '',
                'F5' => '',
                'F6' => $Fi6,
                'F7' => $Fi7,
                'F8' => round($Fi8, 0),
                'F9' => $Fi9,
                'F10' => round($Fi10, 0),
                'F11' => $Fi11,
                'F12' => round($Fi12, 0),
                'F13' => $Fi13,
                'F14' => round($Fi14, 0),
                'F15' => $Fi15,
                'F16' => round($Fi16, 0),
                'F17' => $Fi17,
                'F18' => round($Fi18, 0),
                'F19' => $Fi19,
                'F20' => round($Fi20, 0),
                'F21' => $Fi21,
                'F22' => round($Fi22, 0),
                'F23' => $Fi23,
                'F24' => round($Fi24, 0),
                'F25' => $Fi25,
                'F26' => round($Fi26, 0),
                'F27' => $Fi27,
                'F28' => round($Fi28, 0),
                'F29' => $Fi29,
                'F30' => round($Fi30, 0)

            ]);
            */
            $SPT_REPORTS = new spt_reports;
            $SPT_REPORTS->spt_reports_type = 1;
            $SPT_REPORTS->spt_rep_list_id = $report_id;
            $SPT_REPORTS->F1 = '0';//$Fi1;
            $SPT_REPORTS->F2 = 'Итог:';//$Fi2;
            $SPT_REPORTS->F3 = '';//$Fi3;
            $SPT_REPORTS->F4 = '';//$Fi4;
            $SPT_REPORTS->F5 = '';//$Fi5;
            $SPT_REPORTS->F6 = $Fi6;
            $SPT_REPORTS->F7 = $Fi7;
            $SPT_REPORTS->F8 = $Fi8;
            $SPT_REPORTS->F9 = $Fi9;
            $SPT_REPORTS->F10 = $Fi10;
            $SPT_REPORTS->F11 = $Fi11;
            $SPT_REPORTS->F12 = $Fi12;
            $SPT_REPORTS->F13 = $Fi13;
            $SPT_REPORTS->F14 = $Fi14;
            $SPT_REPORTS->F15 = $Fi15;
            $SPT_REPORTS->F16 = $Fi16;
            $SPT_REPORTS->F17 = $Fi17;
            $SPT_REPORTS->F18 = $Fi18;
            $SPT_REPORTS->F19 = $Fi19;
            $SPT_REPORTS->F20 = $Fi20;
            $SPT_REPORTS->F21 = $Fi21;
            $SPT_REPORTS->F22 = $Fi22;
            $SPT_REPORTS->F23 = $Fi23;
            $SPT_REPORTS->F24 = $Fi24;
            $SPT_REPORTS->F25 = $Fi25;
            $SPT_REPORTS->F26 = $Fi26;
            $SPT_REPORTS->F27 = $Fi27;
            $SPT_REPORTS->F28 = $Fi28;
            $SPT_REPORTS->F29 = $Fi29;
            $SPT_REPORTS->F30 = $Fi30;
            $SPT_REPORTS->F31 = $Fi31;
            $SPT_REPORTS->F33 = $Fi33;
            $SPT_REPORTS->F34 = $Fi34;
            //  $SPT_REP->spt_rep_list_date = date('Y-m-d');
            //  $SPT_REP->spt_rep_list_comment = "Сформировано ".date('Y-m-d H:i:s');
            $SPT_REPORTS->save();


            /*
             * итоги-конец
             * */
        $id_i = 1;

        $datar = spt_klass::SELECT('mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id',
            'ekis_id', 'spt_year_id', 'spt_year_name',
            'spt_api_oo_s1 as ss1', 'spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
            'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
            ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
            ->JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
            ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
            ->JOIN('spt_api_oo', 'msk_oo.ekis_id', 'spt_api_oo.spt_api_oo_ekis_id')
            ->where('spt_klass_status', '=', '1')
            ->where('spt_klass_block', '=', '0')
            ->where('spt_klass_u_year', '=', get_year_now())
            //->where('no_spt', '2')
            ->groupby('msk_oo_id', 'ekis_id', 'mrsd_num', 'okrug_name', 'spt_year_id', 'spt_api_oo_s1', 'spt_api_oo_s2', 'spt_api_oo_s3',
                'spt_api_oo_k1', 'spt_api_oo_k2', 'spt_api_oo_k3', 'spt_api_oo_k4', 'spt_api_oo_k5')
            ->orderby('msk_oo_name')->get();

        foreach ($datar as $data) {
            //DB::raw('SUM(spt_klass_kolvo) as sum_pupil')
                   $datak = spt_klass::SELECT( DB::raw('SUM(spt_klass_kolvo) as sum_pupil'))
                       ->JOIN( 'spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                       ->where('spt_klass_status','=','1')
                       ->where('spt_klass_block','=','0')
                       ->where('spt_klass_oo_bd_id','=',$data['msk_oo_id'])
                       ->where('spt_klass_u_year','=',get_year_now())->first();

            $F6 = $data['ss1'] + $data['ss2'] + $data['ss3'] + $data['sk1'] + $data['sk2'] + $data['sk3'] + $data['sk4'] + $data['sk5'];

            $data_nouse = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '1')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_no13 = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '1')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_nopos = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '1')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $data_otkaz = spt_klass::SELECT('spt_kod_id')
                ->join('spt_kod', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '1')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->distinct()
                ->get()->count();
            $F9 = $data_nopos + $data_no13;
            $F10 = $F9 / $datak['sum_pupil'];
            $F7 = $datak['sum_pupil'] - $data_nouse;
            if ($F6 == 0) {
                $F8 = 0;
            } else {
                $F8 = 100*$F7 / $F6;
            }
            $F11 = $F7 - $F9; //подлежит

            if ($F7 == 0) {
                $F12 = 0;
            } else {
                $F12 = 100 * $F11 / $F7;
            }


            $F13 = $data_otkaz;//отказ

            if ($F11 == 0) {
                $F14 = 0;
            } else {
                //
                $F14 = 100 * $data_otkaz / $F11;
            }

            $data_prin = spt_rezult::SELECT('spt_rezult_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult.spt_rezult_kod_id')
                ->join('spt_klass', 'spt_klass.spt_klass_id', 'spt_rezult.spt_rezult_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_status', '=', '2')
                ->distinct()
                ->get()->count();
            $data_dec_ki= spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_klass', 'spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo', 'msk_oo.msk_oo_id', 'spt_klass.spt_klass_oo_bd_id')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '=','2')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->whereRaw('spt_rezult_decode.spt_rezult_decode_fr_sum != spt_rezult_decode.spt_rezult_decode_fr_sum_k')
                ->distinct()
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

            $data_dec_1i = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                 ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['6', '11','12','1'])
                ->distinct()
                ->get()->count();

            $data_dec_2i = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                 ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group',  ['2', '3','4','5','7','8'])
                ->distinct()
                ->get()->count();
            $data_dec_3i = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                 ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHERE('spt_rezult_decode_group',   '=', '9')//['9']
                ->distinct()
                ->get()->count();
            $data_dec_4i = spt_rezult_decode::SELECT('spt_rezult_decode_id')
                ->join('spt_kod', 'spt_kod.spt_kod_id', 'spt_rezult_decode.spt_rezult_decode_kod_id')
                ->join('spt_klass','spt_rezult_decode.spt_rezult_decode_klass_id', 'spt_klass.spt_klass_id')
                //->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->join('msk_oo','spt_rezult_decode.spt_rezult_decode_oo', 'msk_oo.msk_oo_id' )
                // ->join('mrsd_info', 'mrsd_info.mrsd_id', 'msk_oo.id_mrsd_num')
                ->WHERE('spt_klass_oo_bd_id', '=', $data['msk_oo_id'])
                ->WHERE('spt_rezult_decode_year', '=', get_year_now())
                ->WHERE('spt_kod_otkaz', '=', '0')
                ->WHERE('spt_kod_nouse', '=', '0')
                ->WHERE('spt_kod_nopos', '=', '0')
                ->WHERE('spt_kod_no13', '=', '0')
                ->WHERE('spt_klass_block', '=', '0')
                ->where('spt_klass_status', '=', '1')
                ->where('no_spt', '2')
                ->WHERE('spt_kod_active', '=', '0')
                ->WHERE('spt_rezult_decode_status', '=', '1')
                ->WHEREIN('spt_rezult_decode_group', ['10'] )//
                ->distinct()
                ->get()->count();

            $F19 = 0;//вероятность рискового поведения
            $F20 = 0;
            $F21 = $data_dec_1i + $data_dec_2i + $data_dec_3i + $data_dec_4i;//ВПР
            $F22 = 0;
            $F23 = $data_dec_1i;//Низкая
            if ($F21 == 0) {
                $F24 = 0;
            } else {
                $F24 = 100 * $F23 / $F21;
            }

            $F25 = $data_dec_2i;//средняя
            if ($F21 == 0) {
                $F26 = 0;
            } else {
                $F26 = 100 * $F25 / $F21;
            }
            $F27 = $data_dec_3i;//высокая

            if ($F21 == 0) {
                $F28 = 0;
            } else {
                $F28 = 100 * $F27 / $F21;
            }
            $F29 = $data_dec_4i;//высочайшая
            if ($F21 == 0) {
                $F30 = 0;
            } else {
                $F30 = 100 * $F29 / $F21;
            }
            /*$F21 = 0;//ВПР
            $F22 = 0;
            $F23 = 0;//Низкая
            $F24 = 0;
            $F25 = 0;//средняя
            $F26 = 0;
            $F27 = 0;//высокая
            $F28 = 0;
            $F29 = 0;//высочайшая
            $F30 = 0;
            */
            $F1 = $id_i;
            $F2 = $data['spt_year_name'];
            $F3 = $id_i;
            $F31 = $data['mrsd_num'];
            $F32 = $data['msk_oo_id'];
            $F4 = $data['okrug_name'];
            $F5 = $data['msk_oo_name'];

            $F33 = $data_dec_ki;//k3
            if ($F33 == 0) {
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
                'F2' => $data['spt_year_name'],
                'F3' => $id_i,
                'F31' => $F31,
                'F4' => $data['okrug_name'],
                'F5' => $data['msk_oo_name'],
                'F6' => $F6,
                'F7' => $F7,
                'F8' => round($F8, 0),
                'F9' => $F9,
                'F10' => round($F10, 0),
                'F11' => $F11,
                'F12' => round($F12, 0),
                'F13' => $F13,
                'F14' => round($F14, 0),
                'F15' => $F15,
                'F16' => round($F16, 0),
                'F17' => $F17,
                'F18' => round($F18, 0),
                'F19' => $F19,
                'F20' => round($F20, 0),
                'F21' => $F21,
                'F22' => round($F22, 0),
                'F23' => $F23,
                'F24' => round($F24, 0),
                'F25' => $F25,
                'F26' => round($F26, 0),
                'F27' => $F27,
                'F28' => round($F28, 0),
                'F29' => $F29,
                'F30' => round($F30, 0),
                'F32' => $F32,
                'F33' => $F33,
                'F34' => round($F34, 0)

            ]);

            $SPT_REPORTS = new spt_reports;
            $SPT_REPORTS->spt_reports_type = 1;
            $SPT_REPORTS->spt_rep_list_id = $report_id;
            $SPT_REPORTS->F1 = $F1;
            $SPT_REPORTS->F2 = $F2;
            $SPT_REPORTS->F3 = $F3;
            $SPT_REPORTS->F4 = $F4;
            $SPT_REPORTS->F5 = $F5;
            $SPT_REPORTS->F6 = $F6;
            $SPT_REPORTS->F7 = $F7;
            $SPT_REPORTS->F8 = $F8;
            $SPT_REPORTS->F9 = $F9;
            $SPT_REPORTS->F10 = $F10;
            $SPT_REPORTS->F11 = $F11;
            $SPT_REPORTS->F12 = $F12;
            $SPT_REPORTS->F13 = $F13;
            $SPT_REPORTS->F14 = $F14;
            $SPT_REPORTS->F15 = $F15;
            $SPT_REPORTS->F16 = $F16;
            $SPT_REPORTS->F17 = $F17;
            $SPT_REPORTS->F18 = $F18;
            $SPT_REPORTS->F19 = $F19;
            $SPT_REPORTS->F20 = $F20;
            $SPT_REPORTS->F21 = $F21;
            $SPT_REPORTS->F22 = $F22;
            $SPT_REPORTS->F23 = $F23;
            $SPT_REPORTS->F24 = $F24;
            $SPT_REPORTS->F25 = $F25;
            $SPT_REPORTS->F26 = $F26;
            $SPT_REPORTS->F27 = $F27;
            $SPT_REPORTS->F28 = $F28;
            $SPT_REPORTS->F29 = $F29;
            $SPT_REPORTS->F30 = $F30;
            $SPT_REPORTS->F31 = $F31;
            $SPT_REPORTS->F32 = $F32;
            $SPT_REPORTS->F33 = $F33;
            $SPT_REPORTS->F34 = $F34;
          //  $SPT_REP->spt_rep_list_date = date('Y-m-d');
          //  $SPT_REP->spt_rep_list_comment = "Сформировано ".date('Y-m-d H:i:s');
            $SPT_REPORTS->save();
             //= $SPT_REP->spt_rep_list_id;
            $id_i = $id_i + 1;

        }
            $data['rows'] = $id_i;
        }else {
            $data['error'] ="Запуск без параметра";
            }
        return json_encode($data);
    }

}
