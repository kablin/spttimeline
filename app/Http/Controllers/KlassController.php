<?php

namespace App\Http\Controllers;

use App\Models\Msk_oo;
use App\Models\spt_has_scale;
use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_rezult;
use App\Models\spt_users_oo;
use Illuminate\Http\Request;

class KlassController extends Controller
{

    public function storeNewKodes2($kod, $klass_id)
    {
        if (!is_null($kod) and !is_null($klass_id)) {
            $Kod_new = new spt_kod;
            $Kod_new->spt_kod_kod = $kod;
            $Kod_new->spt_kod_klass_id = $klass_id;
            $Kod_new->save();
        }
    }
    public static function GetKlassProgress($klass_id)
    {
        if (!is_null($klass_id)) {
            $klass_info = spt_klass::where('spt_klass_id', $klass_id)->first();
            $klass_count = $klass_info->spt_klass_kolvo;
            $otkaz = 0;
            $nouse = 0;
            $no13 = 0;
            $nopos = 0;
            $all_count = 0;
            $itog_count = 0;
            $passed_count = 0;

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

            $data['status'] = 1;
            $data['txt_status'] = 'Прогресс расчитан';
            $data['spt_kod_otkaz'] = $otkaz;
            $data['spt_kod_nouse'] = $nouse;
            $data['spt_kod_no13'] = $no13;
            $data['spt_kod_nopos'] = $nopos;
            $data['all_count'] = $all_count;
            $data['itog_count'] = $itog_count;
            $data['passed_count'] = $passed_count;
            $data['podl'] = $klass_count - $no13 - $nopos - $nouse;
            $data['percent'] = ($passed_count + $otkaz + $no13 + $nouse + $nopos) / $klass_count * 100;
            if ($data['percent']>100) {$data['percent'] = 100;}
            if ($all_count != $klass_count) {
                $data['ERROR'] = 'Количество кодов отличается от заявленных в классе';

            }


        } else {
            $data['status'] = 0;
            $data['percent'] = 101;
            $data['ERROR'] = 'Не передал код класса';

        }
        return json_encode($data);
    }

    public function UpdateKlassProgressI(Request $request)
    {
        if (!is_null($request->klass)) {
            $klass_id = $request->klass;
            $rezk1 = spt_klass::where('spt_klass_status', 1)
                ->where('spt_klass_id', $klass_id)
                ->where(['deleted_at' => null])
                //    ->where(['spt_klass_status'=> '1'])
                ->first();
            //if (!is_null($rezk1)) {
                //foreach ($rezk1 as $row1) {
            $percent = json_decode(KlassController::getKlassProgress($rezk1->spt_klass_id))->percent;
            $rezk1->spt_klass_progress = $percent;
            $rezk1->update();

              //  }

            //}
            $data['percent'] = $percent;
            $data['status'] = 'Обновление завершено';
        } else {
            $data['ERROR'] = 'запуск без параметра';
        }
        return json_encode($data);
    }
    public function UpdateKlassProgress(Request $request)
    {
        if (!is_null($request->start)) {
            $rezk1 = spt_klass::where('spt_klass_status', 1)
                ->where(['deleted_at' => null])
                //    ->where(['spt_klass_status'=> '1'])
                ->get();
            if (!is_null($rezk1)) {
                foreach ($rezk1 as $row1) {
                    $percent = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->percent;
                    $row1->spt_klass_progress = $percent;
                    $row1->update();

                }
            }
            $data['status'] = 'Обновление завершено';
        } else {
            $data['ERROR'] = 'запуск без параметра';
        }
        return json_encode($data);
    }

    public function updateKlass(Request $request)
    {


        if (!is_null($request->spt_klass_id)) {
            $year_now = get_year_now();
            $klass_id = $request->spt_klass_id;
            $userId = auth()->user()->spt_user_id;

            if (!is_null($userId)) {
                $oo_bd_id = get_user_oo($userId);//доступное ОО
                $data['$oo_bd_id'] = "! " . $oo_bd_id;

                $spt_oo = Msk_oo::where('msk_oo_id', $oo_bd_id)->first();
                $spt_klass_pay = 0; //из доступного ОО
                if (!is_null($spt_oo)) {

                    $spt_klass_pay = $spt_oo->offer;
                }
            }
            $spt_klass_test_type = 1; //резерв

            $ldate = date('Y-m-d');
            $Klass = spt_klass::where('spt_klass_id', $klass_id)->first();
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
            $Klass->spt_klass_update = $ldate;
            $Klass->spt_klass_date = $request->input('spt_klass_date'); //на какую дату запланировать
            $Klass->update();
            //$klassid = $Klass->spt_klass_id;
            // $data['txt_status'] = 'Данные класса обновлены успешно.Сформирован новый набор кодов.';
            $data['status'] = '1';
//аннулирование кодов


            $rezk1 = spt_kod::where('spt_kod_klass_id', $klass_id)
                ->where('deleted_at', '=', null)
                ->where('spt_kod_active', '=', '0')
                ->get();
            if (!is_null($rezk1)) {
                foreach ($rezk1 as $row1) {
                    $row1->spt_kod_active = '2';
                    $row1->update();
                }
            }
//---аннулирование кодов
            //добавляем учеников


            $msk_oo = Msk_oo::where('msk_oo_id', $oo_bd_id)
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
                        . $request->spt_klass_liter . $klass_id . $row
                        . rand(0, 9);
                 //   $this->storeNewKodes($kod_reg, $klass_id);
                    $this->storeNewKodes2($kod_reg, $klass_id);
                }
                $data['txt_status'] = 'Данные класса обновлены успешно.Сформирован новый набор кодов.';
            } else {
                $data['txt_status'] = 'Не выбран адрес ОО';
                $data['status'] = '0';
            }

        }else{
            $data['ERROR'] = "Параметр не передан";
        }
        return json_encode($data);
    }

    public function deleteKlass(Request $request)
    {
        if (!is_null($request->spt_klass_id)) {
            //   $year_now = get_year_now();
            $klass_id = $request->spt_klass_id;
           // $userId = auth()->user()->spt_user_id;

            $ldate = date('Y-m-d');
            $Klass = spt_klass::where('spt_klass_id', $klass_id)->first();
            $Klass->spt_klass_status = 2;
            $Klass->spt_klass_block = 1;
            $Klass->spt_klass_update = $ldate;
            $Klass->update();

            $data['txt_status'] = 'Класс успешно удален';
            $data['status'] = '1';
        } else {
            $data['txt_status'] = 'Не передан параметр';
            $data['status'] = '0';

        }
        return json_encode($data);
    }

    public function getKlassRezultP(Request $request)
    {
        if (!is_null($request->spt_klass_id)) {

            $klass_id = $request->spt_klass_id;
            $klass_name = "-";
            $year_name = "-";
            $oo_name = "-";
            $oo_adres = "-";

            $klass_id = $request->spt_klass_id;

            $Klass = spt_klass::where('spt_klass_id', $klass_id)->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')->first();

            if ($Klass) {

                $klass_name = $Klass->spt_klass_num . " " . $Klass->spt_klass_liter . "; " . $Klass->spt_klass_comment;
                $year_name = $Klass->year_name;
                $oo_name = $Klass->msk_oo_name;
                $oo_adres = $Klass->spt_klass_oo_bd_id_adr_name;

                $datao['klass_name'] = $klass_name;
                $datao['year_name'] = $year_name;
                $datao['oo_name'] = $oo_name;
                $datao['oo_adres'] = $oo_adres;

            }else {

                $datao['ERROR'] = "Ошибка параметра!";

            }

        } else{
            $datao['ERROR'] = "Параметр не передан";
        }
        return json_encode($datao);

    }
    public function getKlassRezult(Request $request)
    {
        if (!is_null($request->spt_klass_id)) {
            //   $year_now = get_year_now();
            $klass_id = $request->spt_klass_id;
            $dr_1 = 0;
            $dr_2 = 0;
            $dr_3 = 0;
            $dr_4 = 0;
            $dr_5 = 0;
            $d_count = 0;
            $d_prin = 0;
            $d_otk = 0;
            $d_no13 = 0;
            $d_plan = 0;
            $klass_name ="-";
            $year_name ="-";
            $oo_name ="-";
            $oo_adres ="-";
            //рассчеты
            $klass_id = $request->spt_klass_id;
         //    $ldate = date('Y-m-d');
            $Klass = spt_klass::where('spt_klass_id', $klass_id)->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')->first();

            if($Klass) {

                $klass_name =  $Klass->spt_klass_num." ".$Klass->spt_klass_liter."; ".$Klass->spt_klass_comment;
                $year_name = $Klass->year_name;
                $oo_name = $Klass->msk_oo_name;
                $oo_adres =$Klass->spt_klass_oo_bd_id_adr_name;
//---------
                //Невозможно
                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '1')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    //->where('spt_klass_block', '0')
                    //->where('spt_klass_status', '1')
                    ->where('spt_klass_id', $klass_id)
                      ->distinct();
                $num_nopos = $data->count();

//Нет 13
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    //->where('spt_klass_block', '0')
                    //->where('spt_klass_status', '1')
                    ->where('spt_klass_id', $klass_id);
                $data = $data->distinct();
                $d_no13 = $data->count();

                //Не использовать
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '1')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_klass_id', $klass_id);
                $data = $data->distinct();
                $num_nouse= $data->count();

                $d_count = $Klass->spt_klass_kolvo -$num_nopos- $num_nouse;

                $data = spt_kod::select('spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '1')
                    ->where('spt_klass_id', $klass_id);
                $data = $data->distinct();
                $d_otk = $data->count();

                $data = spt_rezult::select('spt_rezult_id')
                    ->JOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', '=', 'spt_kod.spt_kod_id')
                    ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
               //     ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_klass_id', $klass_id);
                $data = $data->distinct();
                $d_prin = $data->count();

                $d_plan =  $d_count - $d_no13- $d_otk- $d_prin;
//расшифровка:
                $data2 = spt_rezult::select('spt_rezult_id')
                    ->JOIN('spt_rezult_decode', 'spt_rezult.spt_rezult_id', '=', 'spt_rezult_decode.spt_rezult_decode_rez_id')
                    ->where('spt_rezult_decode_rez', 'Низкая вероятность')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_rezult_klass_id', $klass_id)
                    ->distinct();
                $dr_2 = $data2->count();
                $data3 = spt_rezult::select('spt_rezult_id')
                    ->JOIN('spt_rezult_decode', 'spt_rezult.spt_rezult_id', '=', 'spt_rezult_decode.spt_rezult_decode_rez_id')
                    ->where('spt_rezult_decode_rez', 'Средняя вероятность')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_rezult_klass_id', $klass_id)
                    ->distinct();
                $dr_3 = $data3->count();

                $data4 = spt_rezult::select('spt_rezult_id')
                    ->JOIN('spt_rezult_decode', 'spt_rezult.spt_rezult_id', '=', 'spt_rezult_decode.spt_rezult_decode_rez_id')
                    ->where('spt_rezult_decode_rez', 'Высокая вероятность')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_rezult_klass_id', $klass_id)
                    ->distinct();
                $dr_4 = $data4->count();
                $data5 = spt_rezult::select('spt_rezult_id')
                    ->JOIN('spt_rezult_decode', 'spt_rezult.spt_rezult_id', '=', 'spt_rezult_decode.spt_rezult_decode_rez_id')
                    ->where('spt_rezult_decode_rez', 'Высочайшая вероятность')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_rezult_klass_id', $klass_id)
                    ->distinct();
                $dr_5 = $data5->count();

                $dr_1 = $dr_2 + $dr_3 +$dr_4 +$dr_5;
                //вывод
                $datao['klass_name'] = $klass_name;
                $datao['year_name'] = $year_name;
                $datao['oo_name'] = $oo_name;
                $datao['oo_adres'] = $oo_adres;
                $datao['d_count'] = $d_count;//+
                $datao['d_prin'] = $d_prin;//+
                $datao['d_otk'] = $d_otk;//+
                $datao['d_no13'] = $d_no13;//+
                $datao['d_plan'] = $d_plan;//*
                $datao['dr_1'] = $dr_1;
                $datao['dr_2'] = $dr_2;
                $datao['dr_3'] = $dr_3;
                $datao['dr_4'] = $dr_4;
                $datao['dr_5'] = $dr_5;
            }else {

                $datao['ERROR'] = "Ошибка параметра!";

            }

        } else{
            $datao['ERROR'] = "Параметр не передан";
    }
        return json_encode($datao);
    }

    public function UpdateKlassPMO(Request $request)
    {
        if (!is_null($request->klass_id)) {
            $klass_id = $request->klass_id;
            $date1 = $request->date1;
            $date2 = $request->date2;
            $rezk1 = spt_klass::where('spt_klass_status', 1)
                ->where('spt_klass_id', $klass_id)
                ->where(['deleted_at' => null])
                ->first();
            $rezk1->spt_klass_m_date1 = $date1;
            $rezk1->spt_klass_m_date2 = $date2;
            $rezk1->update();


            $data['status'] = 'Даты записаны';
        } else {
            $data['ERROR'] = 'запуск без параметра';
        }
        return json_encode($data);
    }

}

