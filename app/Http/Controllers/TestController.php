<?php

namespace App\Http\Controllers;



use App\Http\Controllers\KodeController;
use App\Models\Msk_oo;
use  Maatwebsite\Excel\Facades\Excel;
use App\Models\Spt_check;
use App\Models\spt_kod;
use App\Models\spt_login;
use App\Models\Spt_year;
use App\Models\spt_test_nuke;
use App\Models\spt_rezult;
use App\Models\spt_rezult_decode;
use App\Models\spt_klass;
use App\Models\spt_users_oo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\testExport;
use App\Exports\getTestResultXls;
use App\Exports\idExport;
use App\Exports\getSptRezKodeXlsx;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;



class TestController extends Controller
{

    public function testexcel(Request $request) 
    {
        ini_set("memory_limit", "512M");

        return (new testExport)->download('data3.xlsx');
        //return Excel::download(new testExport, 'users.xlsx');
    }
    public function idtoexcel(Request $request)
    {
        $spt_klass  = $request->class_id;
        return (new idExport($spt_klass))->download('data3.xlsx');
        //return Excel::download(new testExport, 'users.xlsx');
    }


    public function exportPersonalResult(Request $request)
    {
        return Excel::download(new getTestResultXls($request->input('kod')), 'personal.xlsx');
      //  return (new getTestResultXls($request->input('kod')))->download('personal.xlsx');
    }



    public function getTestList(Request $request)
    {
        if (!is_null($request->type)) {
            if ($request->spt_kod_so == 1) {
                $lim_so = ",['spt_q.spt_q_type' != 9]";
            } else {
                $lim_so = '';
            }
            if ($request->type == 1 || $request->type == 2 || $request->type == 3) {
                if ($request->spt_kod_so == 1) {
                    $data = DB::table('spt_q')
                        ->where(['spt_q.spt_q_id_var' => $request->type], ['spt_q.spt_q_status' => 1], ['spt_q.spt_q_type' != 9])
                        ->get();
                } else {
                    $data = DB::table('spt_q')
                        ->where(['spt_q.spt_q_id_var' => $request->type], ['spt_q.spt_q_status' => 1])
                        ->get();
                }

                return json_encode($data);
            }
        }
    }

    public function getTestList2(Request $request)
    {

        if (!is_null($request->kod)) {
            $kod = $request->kod;

            //$data = checkUserKode2($kod);
            //$data = json_decode(KodeController::checkUserKode2($kod), true);//->stan
            $kod_status =         json_decode(KodeController::checkUserKode2($kod))->kod_status;
            $kod_so =         json_decode(KodeController::checkUserKode2($kod))->kod_so;
            $kod_type =         json_decode(KodeController::checkUserKode2($kod))->spt_klass_rez_type; //kod_type;
            //$kod_status = $data['kod_status'];

            if ($kod_status == 1) {
                //  $kod_so = $data['kod_so'];
                //  $kod_type = $data['spt_klass_rez_type'];

                /*
                if ($kod_so == 1) {
                    $lim_so = ",['spt_q.spt_q_type' != 9]";
                } else {
                    $lim_so = '';

                }
                */
                if ($kod_type == 1 || $kod_type == 2 || $kod_type == 3) {
                    if ($kod_so == 1) {
                        $data = DB::table('spt_q')
                            //->where(['spt_q.spt_q_id_var' => $kod_type], ['spt_q.spt_q_status' => 1], ['spt_q.spt_q_type' != 9])
                            ->where('spt_q.spt_q_id_var', '=', $kod_type)
                            ->where('spt_q.spt_q_status', '=', 1)
                            ->where('spt_q.spt_q_type', '!=', 9)
                            ->get();
                    } else {
                        $data = DB::table('spt_q')
                            //->where(['spt_q.spt_q_id_var' => $kod_type], ['spt_q.spt_q_status' => 1])
                            ->where('spt_q.spt_q_id_var', '=', $kod_type)
                            ->where('spt_q.spt_q_status', '=', 1)
                            ->get();
                    }
                }
            } else {

                $data['status'] = 'Продолжение невозможно';
                $data['check'] = '0';
            }
        } else {

            $data['status'] = 'Запрос не получил данные';
        }
        return json_encode($data);
    }
    public function getTestListBlankMetod(Request $request)
    {

        if (!is_null($request->kod)) {
            $kod = $request->kod;

            //$data = checkUserKode2($kod);
            //$data = json_decode(KodeController::checkUserKode2($kod), true);//->stan
            $kod_status =         json_decode(KodeController::checkUserKode2($kod))->kod_status;
            $kod_so =         json_decode(KodeController::checkUserKode2($kod))->kod_so;
            $kod_type =         json_decode(KodeController::checkUserKode2($kod))->spt_klass_rez_type; //kod_type;
            //$kod_status = $data['kod_status'];

           // if ($kod_status == '1') {
/*проверка наличия результата*/
              $data_metod = spt_rezult::where('spt_rezult_id_test', $kod)->WHEREIN('spt_rezult_status', ['1', '2'])->first();//->where('spt_rezult_status','=','2')
              if(!is_null($data_metod)){
                  $dataa['metod'] = $data_metod['spt_rezult_method'];
                  $dataa['vozrast'] = $data_metod['spt_rezult_vozrast'];
                  $dataa['sex'] = $data_metod['spt_rezult_sex'];
                  $dataa['klass'] = $data_metod['spt_rezult_klass'];
                  $data = json_decode($data_metod['spt_rezult_array_finish']);//,'associative'

              }else {
                  $dataa['metod'] = null;
                  $dataa['vozrast'] = null;
                  $dataa['sex'] = null;
                  $dataa['klass'] = null;

                  if ($kod_type == 1 || $kod_type == 2 || $kod_type == 3) {
                      if ($kod_so == 1) {
                          $data = DB::table('spt_q')
                              //->where(['spt_q.spt_q_id_var' => $kod_type], ['spt_q.spt_q_status' => 1], ['spt_q.spt_q_type' != 9])
                              ->where('spt_q.spt_q_id_var', '=', $kod_type)
                              ->where('spt_q.spt_q_status', '=', 1)
                              ->where('spt_q.spt_q_type', '!=', 9)
                              ->get();
                      } else {
                          $data = DB::table('spt_q')
                              //->where(['spt_q.spt_q_id_var' => $kod_type], ['spt_q.spt_q_status' => 1])
                              ->where('spt_q.spt_q_id_var', '=', $kod_type)
                              ->where('spt_q.spt_q_status', '=', 1)
                              ->get();
                      }


                  }
              }

         /*   } else {
                $dataa['error'] = "нет записи1_".$kod_status;
                $data['status'] = 'Продолжение невозможно';
                $data['check'] = '0';
            }*/
        } else {

            $data['status'] = 'Запрос не получил данные';
        }
        $output['data'] = $data;
        $output['anketa'] = $dataa;
        return json_encode($output);//$data
    }

    public function storeTestBlankRezult(Request $request)
    {

        if (!is_null($request->kod)) {
            $anketa = $request->anketa;
            $kod = $request->kod;
            $txt_rez="-";
            $kod_type = json_decode(KodeController::checkUserKode2($kod))->spt_klass_rez_type;
            $kod_id = json_decode(KodeController::checkUserKode2($kod))->spt_kod_id;
            $kod_klassa= json_decode(KodeController::checkUserKode2($kod))->kod_klassa;
            $klass_num = json_decode(KodeController::checkUserKode2($kod))->klass_num;
            $klass_liter = json_decode(KodeController::checkUserKode2($kod))->klass_liter;
            if($request->finished==true or $request->finished==1){
                    $finished = 2;
                }else{$finished = 1;}

            $datau = spt_rezult::where('spt_rezult_id_test','=', $kod)->WHEREIN('spt_rezult_status', ['1', '2'])->first();
            //$datarez = DB::table('spt_rezult')
              //  ->where(['spt_rezult.spt_rezult_id_test' => $kod])
               // ->take(1)
               // ->get();

            //$datau = $datarez->get(0);
            if($finished==2) $txt_rez ="Результат сохранен.Бланк заполнен полностью.";
            if($finished==1) $txt_rez ="Предварительнный результат сохранен.Бланк заполнен частично.";

            if (!is_null($datau)) {
                $nowt = date('Y-m-d');
                $spt_rezult_id = $datau->spt_rezult_id;
                $Rez = spt_rezult::find($spt_rezult_id);
                $Rez->spt_rezult_time_begin = new Carbon($request->time_begin);
                $Rez->spt_rezult_time_end = new Carbon($request->time_end);
                $Rez->spt_rezult_test_date = $nowt;
                $Rez->spt_rezult_method = 2;
                $Rez->spt_rezult_vozrast = $anketa['age'];
                $Rez->spt_rezult_sex = $anketa['sex'];
                $Rez->spt_rezult_status = $finished; //2;
                $Rez->spt_rezult_array_start = json_encode($request->final_rez);
                $Rez->spt_rezult_array_finish = json_encode($request->final_rez);
                $Rez->update();
                $data['status'] = '1';
              //  if($finished==2) $txt_rez ="Результат сохранен.Бланк заполнен полностью.";
              //  if($finished==1) $txt_rez ="Предварительнный результат сохранен.Бланк заполнен частично.";
                $data['rez_status'] =$txt_rez;
                    //'Результат сохраненВы успешно прошли социально-психологический тест.';
                //Психологическая устойчивость повышается, если удается проявить терпение и сдержанность. Иногда трудные жизненные ситуации могут повлиять на наше отношение к окружающему миру, могут казаться неразрешимыми. В таких случаях стоит попробовать акцентировать свое внимание на положительных сторонах жизни, на том, что может вызвать позитивный настрой. Если есть необходимость, не будет лишним обратиться за помощью к взрослому человеку, которому вы доверяете и с которым можете обсудить сложившуюся ситуацию.
                //Важно быть самим собой в любых ситуациях, избегать необдуманных решений и не бояться отстаивать свою точку зрения. Если у Вас возникают сомнения при принятии какого-либо решения, постарайтесь дать себе время на размышление для оценки последствий своих действий.  ';
            } else {

                $finrez = $request->final_rez;
                $frc = $finrez['0']['id'] ?? null;

                if ($frc) {
                    //
               // }
                //if(!is_null($finrez['0']['idi'])){

                } else {
                    $data['status'] = '5';
                    $data['rez_status'] ="Формат массива неверный";
                    goto noformat;
                }
                $nowt = date('Y-m-d');
                $Rez = new spt_rezult;
                $Rez->spt_rezult_id_test =$kod;
                $Rez->spt_rezult_kod_id =$kod_id;
                $Rez->spt_rezult_klass_id = $kod_klassa;
                $Rez->spt_rezult_type = $kod_type;
                $Rez->spt_rezult_test_date = $nowt;
                $Rez->spt_rezult_method = 2;
                 $Rez->spt_rezult_vozrast = $anketa['age'];
                $Rez->spt_rezult_sex = $anketa['sex'];
                $Rez->spt_rezult_klass = $klass_num.$klass_liter;
                $Rez->spt_rezult_time_begin = new Carbon($request->time_begin);
                $Rez->spt_rezult_time_end = new Carbon($request->time_end);
                $Rez->spt_rezult_status = $finished;
                $Rez->spt_rezult_array_start = json_encode($request->final_rez);
                $Rez->spt_rezult_array_finish = json_encode($request->final_rez);
                $Rez->save();
                $data['status'] = '1';
                $data['rez_status'] =$txt_rez;
                noformat:
                //  $data['rez_status'] = 'Установочная запись не обнаружена';
              //  $data['status'] = '3';
            }
        } else {
            $data['rez_status'] = 'код не получен';
            $data['status'] = '0';
        }

        return json_encode($data);
    }

    public function shitHappens(Request $request)
    {
        $attlog = new spt_test_nuke;
        $attlog->spt_test_nuke_log = Json_encode(request('data'));
        $attlog->spt_test_nuke_text_modify =  request('bad_text');
        $attlog->spt_test_nuke_text_sample =  request('good_text');
        $attlog->spt_test_nuke_text_id =  request('id');
        $attlog->spt_test_nuke_kod =  request('kod');
        $attlog->spt_test_nuke_ip =request()->ip();
        $attlog->spt_test_nuke_time =date('Y-m-d H:i:s');
        $attlog->save();
        return json_encode('ok');

    }
  



    public function storeTestconfig(Request $request)
    {
        if (!is_null($request->kod)) {
            $kod = $request->kod;
            $spt_rezult_kod_id = json_decode(KodeController::checkUserKode2($kod))->kod_koda;
            $spt_rezult_klass_id = json_decode(KodeController::checkUserKode2($kod))->kod_klassa;
            $spt_klass_num = json_decode(KodeController::checkUserKode2($kod))->klass_num;
            $spt_klass_liter = json_decode(KodeController::checkUserKode2($kod))->klass_liter;
            $spt_klass_rez_type = json_decode(KodeController::checkUserKode2($kod))->spt_klass_rez_type;
            $ldate = date('Y-m-d');
            $Rez = new spt_rezult;
            $spt_klass = $spt_klass_num . $spt_klass_liter;
            $Rez->spt_rezult_kod_id = $spt_rezult_kod_id;
            $Rez->spt_rezult_klass_id = $spt_rezult_klass_id;
            $Rez->spt_rezult_klass = $spt_klass;
            $Rez->spt_rezult_type = $spt_klass_rez_type;
            $Rez->spt_rezult_id_test = $kod;
            $Rez->spt_rezult_test_date = $ldate;
            $Rez->spt_rezult_sex = $request->sex;
            $Rez->spt_rezult_vozrast = $request->age;
            $Rez->spt_rezult_status = 1;
            $Rez->spt_rezult_method = 1;
            $Rez->spt_rezult_array_start = json_encode($request->config_rez);
            $Rez->save();
            $data['status'] = 'Исходный набор записан';
        } else {

            $data['status'] = 'код не получен';
        }
        return json_encode($data);
    }

    public function storeTestRezult(Request $request)
    {
        if (!is_null($request->kod)) {
            $kod = $request->kod;

            $datarez = DB::table('spt_rezult')
                ->where(['spt_rezult.spt_rezult_id_test' => $kod], ['spt_rezult.spt_rezult_status' => 1])
                ->take(1)
                ->get();

            $datau = $datarez->get(0);



            if (!is_null($datau)) {

                $spt_rezult_id = $datau->spt_rezult_id;
                $Rez = spt_rezult::find($spt_rezult_id);
                $Rez->spt_rezult_time_begin = new Carbon($request->time_begin);
                $Rez->spt_rezult_time_end = new Carbon($request->time_end);
                $Rez->spt_rezult_status = 2;
                $Rez->spt_rezult_array_finish = json_encode($request->final_rez);
                $Rez->save();
                $data['status'] = '1';
                $data['rez_status'] = 'Вы успешно прошли социально-психологический тест.
                Психологическая устойчивость повышается, если удается проявить терпение и сдержанность. Иногда трудные жизненные ситуации могут повлиять на наше отношение к окружающему миру, могут казаться неразрешимыми. В таких случаях стоит попробовать акцентировать свое внимание на положительных сторонах жизни, на том, что может вызвать позитивный настрой. Если есть необходимость, не будет лишним обратиться за помощью к взрослому человеку, которому вы доверяете и с которым можете обсудить сложившуюся ситуацию.
                Важно быть самим собой в любых ситуациях, избегать необдуманных решений и не бояться отстаивать свою точку зрения. Если у Вас возникают сомнения при принятии какого-либо решения, постарайтесь дать себе время на размышление для оценки последствий своих действий.  ';
            } else {

                $data['rez_status'] = 'Установочная запись не обнаружена';
                $data['status'] = '3';
            }
        } else {
            $data['rez_status'] = 'код не получен';
            $data['status'] = '0';
        }

        return json_encode($data);
    }
    /*
     * админка - раздел тестирование
     * */

    public function storeNewKlass(Request $request)
    {


        if (!is_null($request->spt_klass_oo_bd_id_adr)) {
            $year_now = get_year_now();
            /*
                    $spt_y = Spt_year::where('spt_year_now', '1')->first();
                    $year_now = '0';
                    if (!is_null($spt_y)) {

                        $year_now = $spt_y->spt_year_id;
                    }



                      $data = DB::table('spt_year')
                          ->where('spt_year.spt_year_now', '=', 1)
                          ->take(1)
                          ->get();

                      $datau = $data->get(0);
                      if (!is_null($datau)) {

                          $year_now = $datau->spt_year_id;
                      }
                      */
            /*получить ОО из доступов пользователя*/


            //$userId = Auth::id();

            $userId = auth()->user()->spt_user_id;

            //$userId = 1;////// Auth::id();
            if (!is_null($userId)) { //$request->spt_user_id
                $oo_bd_id = 0; //доступное ОО
                $useroo = spt_users_oo::where('spt_users_oo_uid', $userId)->where('spt_users_oo_status', 1)->first();

                if (!is_null($useroo)) {

                    $oo_bd_id = $useroo->spt_users_oo_bd_id;
                    $data['$oo_bd_id'] = "! " . $oo_bd_id;
                }
                $spt_oo = msk_oo::where('msk_oo_id', $oo_bd_id)->first();
                $spt_klass_pay = 0; //из доступного ОО
                if (!is_null($spt_oo)) {

                    $spt_klass_pay = $spt_oo->offer;
                }
            }
            $spt_klass_test_type = 1; //сгенерирован формой

            $ldate = date('Y-m-d');
            $Klass = new spt_klass;
            $Klass->spt_klass_u_year = $year_now; //текущий учебный год - spt_year_id
            $Klass->spt_klass_num = $request->input('spt_klass_num'); //номер группы/класса
            $Klass->spt_klass_liter = $request->input('spt_klass_liter'); //литер группы/класса
            $Klass->spt_klass_comment = " " . $request->input('spt_klass_comment'); //комментарий
            $Klass->spt_klass_kolvo = $request->input('spt_klass_kolvo'); //количество учащихся
            $Klass->spt_klass_test_type = $spt_klass_test_type;
            $Klass->spt_klass_rez_type = $request->input('spt_klass_rez_type'); //тип теста (определяется в форме)
            $Klass->spt_klass_oo_bd_id = $oo_bd_id; //Код ОО-школы msk_oo_id
            $Klass->spt_klass_pay = $spt_klass_pay; //1 если доступное ОО- оферта
            $Klass->spt_klass_oo_bd_id_adr = $request->input('spt_klass_oo_bd_id_adr'); //код адреса нахождения класса
            $Klass->spt_klass_oo_bd_id_adr_name = $request->input('spt_klass_oo_bd_id_adr_name'); //адрес нахождения класса
            $Klass->spt_klass_date = $request->input('spt_klass_date');
            $Klass->spt_klass_status = 1;
            $Klass->spt_klass_date_create = $ldate;
            $Klass->spt_klass_date = $request->input('spt_klass_date'); //на какую дату запланировать
            $Klass->save();
            $klassid = $Klass->spt_klass_id;
            $data['txt_status'] = 'Новый класс добавлен успешно';
            $data['status'] = '1';

            //добавляем учеников


            $msk_oo = msk_oo::where('msk_oo_id', $oo_bd_id)
                ->LEFTJOIN('online_pars_oo_a', 'msk_oo.ekis_id', '=', 'online_pars_oo_a.eo_id')
                ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
                ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
                ->first();
            if (!is_null($msk_oo)) {
                $mrsd_inf_bd = $msk_oo->mrsd_inf_ekis_id;
                $ekis_okrug_bd = $msk_oo->ekis_okrug_id;
                $klassnum = 1 * $request->spt_klass_kolvo;

                for ($row = 1; $row <= $klassnum; $row++) {
                    $kod_reg = $mrsd_inf_bd . $ekis_okrug_bd
                        . $request->spt_klass_num
                        . $request->spt_klass_liter . $klassid . $row
                        . rand(0, 9);
                    $this->storeNewKodes($kod_reg, $klassid);
                }
            } else {
                $data['txt_status'] = 'Не выбран адрес ОО';
                $data['status'] = '0';
            }
            return json_encode($data);
        }
    }
    public function storeNewKodes($kod, $klass_id)
    {
        if (!is_null($kod) and !is_null($klass_id)) {
            $Kod_new = new spt_kod;
            $Kod_new->spt_kod_kod = $kod;
            $Kod_new->spt_kod_klass_id = $klass_id;
            $Kod_new->save();
        }
    }

    public function showDecodedRezult(Request $request)
    {
        //
    }





    public function getKlassList(Request $request)
    {
        /*    {
            "q": "",
  "ooFilter": 1478,
  "okrugFilter": null,
  "perPage": 10,
  "currentPage": 1
}
    */
        $userId = auth()->user()->spt_user_id;


            $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $ooFilter = $request->input('ooFilter');
        $okrugFilter = $request->input('okrugFilter');
        //$data = DB::table('spt_klass')
        $data = spt_klass::select('spt_klass_num', 'spt_klass_liter', 'spt_klass_kolvo', 'spt_klass_status', 'spt_klass_date', 'spt_klass_rez_type', 'spt_klass_comment', 'mrsd_num', 'okrug_name', 'msk_oo_name', 'spt_klass_oo_bd_id_adr', 'spt_klass_oo_bd_id_adr_name', 'spt_klass_oo_bd_id', 'spt_klass_id', 'spt_klass_progress', 'spt_year_name')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->orderby('spt_klass_id');
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $useroo = get_user_oo($userId);
            if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
        }
        if ($ooFilter)   $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
        if ($okrugFilter)   $data = $data->where('id_okrn', $okrugFilter);
        $data=  $data->addSelect([
        'stop_edit' => spt_rezult::select('spt_rezult_id')
            ->whereColumn('spt_rezult_klass_id', 'spt_klass.spt_klass_id')
            //->where(['spt_rezult_status' => '2'])
            ->where('deleted_at', NULL)
            ->latest()
            ->take(1)
    ])
             //   $data = $data
                    ->paginate($perPage, ['*'], null, $currentPage);
        //->limit($perPage)->offset($currentPage*$perPage)->get();



        return json_encode($data);
    }

    public function getKlassKodesList(Request $request)
    {

        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_klass')
            ->select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp'),'spt_kod_kod', 'spt_kod_id', 'msk_oo_name', 'spt_klass_oo_bd_id_adr_name', 'spt_klass_oo_bd_id', 'spt_klass_id', 'spt_kod_so', 'spt_kod_otkaz', 'spt_kod_nouse', 'spt_kod_no13', 'spt_kod_nopos')
            ->LEFTJoin('spt_kod', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            //->where(['spt_klass.spt_klass_id' => $request->spt_klass_id])
            ->where('spt_klass.spt_klass_id', '=' ,$request->spt_klass_id)
            ->where('spt_kod.spt_kod_active', '=' ,'0')
            ->orderby('spt_npp') //spt_kod_kod
            //->orderby('spt_kod_kod')
            ->addSelect([
                'spt_rezult_date' => spt_rezult::select('spt_rezult_test_date')
                    //            ->all()
                    ->whereColumn('spt_rezult_id_test', 'spt_kod.spt_kod_kod')
                    ->where(['spt_rezult_status' => '2'])
                    ->where('deleted_at', NULL)
                    ->latest()
                    ->take(1)
            ])
            ->addSelect([
                'spt_rezult_id' => spt_rezult::select('spt_rezult_id')
                    //            ->all()
                    ->whereColumn('spt_rezult_id_test', 'spt_kod.spt_kod_kod')
                    ->where(['spt_rezult_status' => '2'])
                    ->where('deleted_at', NULL)
                    ->latest()
                    ->take(1)
            ])
            ->addSelect([
                'spt_rezult_metod' => spt_rezult::select('spt_rezult_id')
                    //            ->all()
                    ->whereColumn('spt_rezult_id_test', 'spt_kod.spt_kod_kod')
                    ->where(['spt_rezult_status' => '2'])
                    ->where(['spt_rezult_method' => '2'])
                    ->where('deleted_at', NULL)
                    ->latest()
                    ->take(1)
            ])
            ->addSelect([
                'spt_not_finished' => spt_rezult::select('spt_rezult_id')
                    //            ->all()
                    ->whereColumn('spt_rezult_id_test', 'spt_kod.spt_kod_kod')
                    ->where(['spt_rezult_status' => 1])
                    ->where('deleted_at', NULL)
                    //->latest()
                    ->take(1)
            ])->paginate($perPage, ['*'], null, $currentPage);
        //  ->limit($perPage)->offset($currentPage*$perPage)->get();
        // ->orderby('spt_kod_id')->paginate($perPage,['*'],null,$currentPage);

        //  $data['ooid'] = Auth::user()-> u_oo_spt_users_oo_bd_id;
        return json_encode($data);
    }

    public function getKlassKodesListRes(Request $request)
    {

        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_klass')
            ->select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp'),'spt_kod_kod', 'spt_kod_id', 'spt_klass_id', 'spt_kod_so','spt_rezult_sex','spt_rezult_status', 'spt_rezult_vozrast','spt_kod_otkaz','spt_kod_nouse','spt_kod_no13','spt_kod_nopos')
            ->LEFTJoin('spt_kod', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
            ->Join('spt_rezult', 'spt_kod.spt_kod_id', '=', 'spt_rezult.spt_rezult_kod_id')
            //->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            //->where(['spt_klass.spt_klass_id' => $request->spt_klass_id])
            ->where('spt_klass.spt_klass_id', '=' ,$request->spt_klass_id)
            ->where('spt_kod.spt_kod_active', '=' ,'0')
            ->where(['spt_rezult_status' => '2'])
            ->orderby('spt_npp') //spt_kod_kod
            //->orderby('spt_kod_kod')
            //->Join('spt_spr_sex', 'spt_kod.spt_kod_sex', '=', 'spt_spr_sex.spt_spr_sex_id')
            ->addSelect([
                'risk' => spt_rezult_decode::select('spt_rezult_decode_rez')
                    ->whereColumn('spt_rezult_decode_rez_id', 'spt_rezult.spt_rezult_id')
                    //->where(['spt_rezult_status' => '2'])
                    ->where('deleted_at', NULL)
                    ->latest()
                    ->take(1)
            ])
            ->paginate($perPage, ['*'], null, $currentPage);

        return json_encode($data);
    }

    public function getPMOKlassList(Request $request)
    {

        $userId = auth()->user()->spt_user_id;


        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $ooFilter = $request->input('ooFilter');
        $okrugFilter = $request->input('okrugFilter');

        $data = spt_klass::select('spt_klass_m_date1 as F9','spt_klass_m_date2 as F10','spt_klass_num as F7', 'spt_klass_liter as F8', 'spt_klass_kolvo', 'spt_klass_status', 'spt_klass_date', 'spt_klass_rez_type', 'spt_klass_comment', 'mrsd_num as F4', 'okrug_name as F3', 'msk_oo_name as F5', 'spt_klass_oo_bd_id_adr', 'spt_klass_oo_bd_id_adr_name  as F6', 'spt_klass_oo_bd_id', 'spt_klass_id', 'spt_year_name as F2')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_m_pmo_acc', '1')//отметка о вхождении в список ПМО
            ->where('spt_klass_status', '1')
            ->orderby('spt_klass_id');
        if (!is_null($userId)) {
            $accall = get_user_alloo($userId);
            $useroo = get_user_oo($userId);
            if($accall==0) $data=$data->where('spt_klass_oo_bd_id', $useroo);
        }
        if ($ooFilter)   $data = $data->where('spt_klass_oo_bd_id', $ooFilter);
        if ($okrugFilter)   $data = $data->where('id_okrn', $okrugFilter);
        $data=  $data->addSelect([
            'passed' => spt_kod::selectraw('COUNT(*)')
                ->whereColumn('spt_kod_klass_id', 'spt_klass.spt_klass_id')
               ->where('spt_kod_m_status', '1')
                ->where('deleted_at', NULL)

        ])
          ->paginate($perPage, ['*'], null, $currentPage);




        return json_encode($data);
    }
    public function getPMOKlassKodesList(Request $request)
    {

        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_klass')
            ->select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp'),'spt_kod_kod', 'spt_kod_id','spt_kod_m_status','spt_kod_m_otkaz','spt_kod_m_date', 'spt_kod_otkaz', 'spt_kod_nouse', 'spt_kod_no13', 'spt_kod_nopos')
            ->LEFTJoin('spt_kod', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('spt_klass.spt_klass_id', '=' ,$request->spt_klass_id)
            ->where('spt_kod.spt_kod_active', '=' ,'0')
            ->orderby('spt_npp') //spt_kod_kod
            ->paginate($perPage, ['*'], null, $currentPage);

        return json_encode($data);
    }

}
