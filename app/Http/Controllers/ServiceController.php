<?php

namespace App\Http\Controllers;
use App\Models\spt_has_scale;
use App\Models\spt_rezult_decode;
use App\Models\spt_rezult_decode2;
use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_monitoring;
use App\Models\spt_norma_daily;
use App\Models\spt_api_oo;
use App\Models\spt_rezult;
use Illuminate\Http\Request;
use App\Models\Msk_oo;
use App\Models\mrsd_info;
use App\Models\msk_okrug;
use App\Models\online_pars_oo_a;
use App\Models\spt_klass_test;
use App\Models\spt_kod_test;
use App\Models\spt_rezult_test;
use Illuminate\Support\Facades\DB;
use SoapClient;

class ServiceController extends Controller
{
    //
   public function myCmpS($a, $b)
    {
        if ($a['n6'] == $b['n6']) return 0;
        return $a['n6'] > $b['n6'] ? 1 : -1;
    }

  public function myCmpD($a, $b)
    {
        if ($a['n6'] == $b['n6']) return 0;
        return $a['n6'] < $b['n6'] ? 1 : -1;
    }
    public function Median($Array)
    {
        return ServiceController::Quartile_50($Array);
    }

    public static function Quartile_25($Array)
    {
        return ServiceController::Quartile($Array, 0.25);
    }

    public static function Quartile_50($Array)
    {
        return ServiceController::Quartile($Array, 0.5);
    }

    public static function Quartile_75($Array)
    {
        return ServiceController::Quartile($Array, 0.75);
    }

    public static function Quartile($Array, $Quartile)
    {
        sort($Array);
        $pos = (count($Array) - 1) * $Quartile;

        $base = floor($pos);
        //$base = round($pos, 2)
        $rest = $pos - $base;

        if (count($Array)<1) {
            return 0;// пустой массив
        }

        if (isset($Array[$base + 1])) {
            return $Array[$base] + $rest * ($Array[$base + 1] - $Array[$base]);
        } else {
            return $Array[$base];
        }
    }

    public function Average($Array)
    {
        return array_sum($Array) / count($Array);
    }

    public function StdDev($Array)
    {
        if (count($Array) < 2) {
            return 0;//убрать если ошибка
        }

        $avg = ServiceController::Average($Array);

        $sum = 0;
        foreach ($Array as $value) {
            $sum += pow($value - $avg, 2);
        }

        return sqrt((1 / (count($Array) - 1)) * $sum);
    }


    public function updateOOKodes(Request $request)
    {
        $reorg = '';
        if (!is_null($request->submit_kodes)) {
            $client = new SoapClient('http://st.educom.ru/soap/serv.php?wsdl');
            $response2 = $client->getActualEoId();
            $rrr = count($response2);
//            print "Активных организаций в ЕКИС: " . $rrr . "<br>";
            $data['info1'] = "Активных организаций в ЕКИС: " . $rrr;
            $ioi = 0;
            for ($io = 0; $io < $rrr; $io++) {
                $presentekis = online_pars_oo_a::WHERE('eo_id', '=', $response2[$io]);
                $presentekis_num = $presentekis->count();
                if ($presentekis_num < 1) {
                    $client = new SoapClient('http://st.educom.ru/soap/serv.php?wsdl');
                    if($response = $client->getCatalogItems(1, $response2[$io])) {
                    } else {
                        $data['error'] = "error parse on " . $io;
                        //echo "error parse on " . $io;
                        goto end1;
                    }

                    $Parse = new online_pars_oo_a;
                    $Parse->actual = '1';
                    $Parse->eo_id = $response['0']['eo_id'];
                    $Parse->eo_name = $response['0']['eo_name'];
                    $Parse->xa_short_name = $response['0']['xa_short_name'];
                    $Parse->eo_organiz_legal_id = $response['0']['eo_organiz_legal_id'];
                    $Parse->eo_organiz_legal = $response['0']['eo_organiz_legal'];
                    $Parse->eo_type_new_id = $response['0']['eo_type_new_id'];
                    $Parse->eo_type_new_name = $response['0']['eo_type_new_name'];
                    $Parse->eo_class_id = $response['0']['eo_class_id'];
                    $Parse->eo_class_name = $response['0']['eo_class_name'];
                    $Parse->get_eo_primary_address = $response['0']['get_eo_primary_address'];
                    $Parse->xa_email = $response['0']['xa_email'];
                    $Parse->xa_director = $response['0']['xa_director'];
                    $Parse->chief_position = $response['0']['chief_position'];
                    $Parse->eo_subordination_id = $response['0']['eo_subordination_id'];
                    $Parse->eo_subordination_name = $response['0']['eo_subordination_name'];
                    $Parse->eo_financing_id = $response['0']['eo_financing_id'];
                    $Parse->eo_financing_name = $response['0']['eo_financing_name'];
                    $Parse->eo_district_id = $response['0']['eo_district_id'];
                    $Parse->eo_district_name = $response['0']['eo_district_name'];
                    $Parse->eo_uprava_id = $response['0']['eo_uprava_id'];
                    $Parse->eo_uprava_name = $response['0']['eo_uprava_name'];
                    $Parse->xa_comments = $response['0']['xa_comments'];
                    $Parse->xa_is_active = $response['0']['xa_is_active'];
                    if (!$response['0']['bti']) {
                        $rb1 = '';
                    } else {
                        $rb1 = $response['0']['bti']['0']['is_main_building'];
                    }
                    $Parse->is_main_building = $rb1;//$response['0']['bti']['0']['is_main_building'];
                    $Parse->mrsd_ou = $response['0']['interdistrict_council_id'];
                    $Parse->mrsd = $response['0']['interdistrict_council'];
                    if (!$response['0']['bti']) {
                        $rb2 = '';
                    } else {
                        $rb2 = $response['0']['bti']['0']['xa_phone1'];
                    }
                    $Parse->xa_phone1 = $rb2;
                    if (!$response['0']['bti']) {
                        $rb3 = '';
                    } else {
                        $rb3 = $response['0']['bti']['0']['xa_own_phone1'];
                    }
                    $Parse->xa_own_phone1 = $rb3;
                    if (!$response['0']['bti']) {
                        $rb4 = '';
                    } else {
                        $rb4 = $response['0']['bti']['0']['xa_phone2'];
                    }
                    $Parse->xa_phone2 = $rb4;
                    if (!$response['0']['bti']) {
                        $rb5 = '';
                    } else {
                        $rb5 = $response['0']['bti']['0']['xa_own_phone2'];
                    }
                    $Parse->xa_own_phone2 = $rb5;
                    if (!$response['0']['bti']) {
                        $rb6 = '';
                    } else {
                        $rb6 = $response['0']['bti']['0']['xa_phone3'];
                    }
                    $Parse->xa_phone3 = $rb6;
                    if (!$response['0']['bti']) {
                        $rb7 = '';
                    } else {
                        $rb7 = $response['0']['bti']['0']['xa_own_phone3'];
                    }
                    $Parse->xa_own_phone3 = $rb7;
                    if (!$response['0']['bti']) {
                        $rb8 = '';
                    } else {
                        $rb8 = $response['0']['bti']['0']['metro1_station_simple_name'];
                    }
                    $Parse->metro1_station_simple_name = $rb8;
                    $Parse->save();
                    $ioi++;

                    //    echo "error on 1_ INSERT INTO online_pars_oo_a (actual, eo_id, eo_name, xa_short_name, eo_organiz_legal_id, eo_organiz_legal, eo_type_new_id, eo_type_new_name,  eo_class_id,  eo_class_name,   get_eo_primary_address, xa_email, xa_director, chief_position, eo_subordination_id, eo_subordination_name, eo_financing_id, eo_financing_name,eo_district_id, eo_district_name, eo_uprava_id, eo_uprava_name,	xa_comments, xa_is_active, is_main_building, mrsd_ou, mrsd, xa_phone1, xa_own_phone1,xa_phone2, xa_own_phone2, xa_phone3, xa_own_phone3, metro1_station_simple_name) VALUES ('1', '" . $response['0']['eo_id'] . "','" . $response['0']['eo_name'] . "','" . $response['0']['xa_short_name'] . "','" . $response['0']['eo_organiz_legal_id'] . "','" . $response['0']['eo_organiz_legal'] . "','" . $response['0']['eo_type_new_id'] . "','" . $response['0']['eo_type_new_name'] . "','" . $response['0']['eo_class_id'] . "','" . $response['0']['eo_class_name'] . "','" . $response['0']['get_eo_primary_address'] . "','" . $response['0']['xa_email'] . "','" . $response['0']['xa_director'] . "','" . $response['0']['chief_position'] . "','" . $response['0']['eo_subordination_id'] . "','" . $response['0']['eo_subordination_name'] . "','" . $response['0']['eo_financing_id'] . "','" . $response['0']['eo_financing_name'] . "','" . $response['0']['eo_district_id'] . "','" . $response['0']['eo_district_name'] . "','" . $response['0']['eo_uprava_id'] . "','" . $response['0']['eo_uprava_name'] . "','" . $response['0']['xa_comments'] . "','" . $response['0']['xa_is_active'] . "','" . $response['0']['bti']['0']['is_main_building'] . "','" . $response['0']['interdistrict_council_id'] . "','" . $response['0']['interdistrict_council'] . "','" . $response['0']['bti']['0']['xa_phone1'] . "','" . $response['0']['bti']['0']['xa_own_phone1'] . "','" . $response['0']['bti']['0']['xa_phone2'] . "','" . $response['0']['bti']['0']['xa_own_phone2'] . "','" . $response['0']['bti']['0']['xa_phone3'] . "','" . $response['0']['bti']['0']['xa_own_phone3'] . "','" . $response['0']['bti']['0']['metro1_station_simple_name'] . "')" . $io . mysqli_error($link);
                    $id_okrn = 15;
                    $datac3 = msk_okrug::select('id_okrn')->WHERE('block_o', '=', '1')->WHERE('ekis_okrug_id', '=', $response['0']['eo_district_id'])->first();
                    //       $okrug_true = mysqli_query($link, "SELECT * FROM msk_okrug WHERE block_o = '1' and ekis_okrug_id ='" . $response['0']['eo_district_id'] . "'");
                    //      $datac3 = mysqli_fetch_array($okrug_true);
                    if ($datac3) {
                        $num_resultok = $datac3->count();
                        //       $num_resultok = msk_okrug::WHERE('block_o','=','1')->WHERE('ekis_okrug_id','=',$response['0']['eo_district_id'])->count();

                        if ($num_resultok > 0) {
                            $id_okrn = $datac3->id_okrn;//    //  if(!is_null($datac3))
                        }
                    }
                    //else {
                    //$id_okrn =15;//$datac3->id_okrn

                    if (!$response['0']['interdistrict_council_id']) {
                        $c_id = 0;
                        $id_mrsd_num5 = '0';
                        goto no_mrsd;
                    } else {
                        $c_id = $response['0']['interdistrict_council_id'];
                    }
                    $mrsd_id_true = mrsd_info::WHERE('mrsd_inf_status', '=', '1')->WHERE('mrsd_inf_ekis_id', '=', $c_id)->first();
                    //    $mrsd_id_true = mysqli_query($link, "SELECT * FROM mrsd_info where mrsd_inf_status = '1' and mrsd_inf_ekis_id = '" . $response['0']['interdistrict_council_id'] . "' ");
                    $num_resultmi = $mrsd_id_true->count();
                    //  $num_resultmi = mysqli_num_rows($mrsd_id_true);
                    if ($num_resultmi > 0) {
                        // $datamrsd = mysqli_fetch_array($mrsd_id_true);
                        $id_mrsd_num5 = $mrsd_id_true->mrsd_id;

                        //$id_mrsd_num5 = $datamrsd['mrsd_id'];
                    } else {
                        $id_mrsd_num5 = '0';
                    }
                    no_mrsd:
                    $mskoo = new msk_oo;
                    $mskoo->msk_oo_block = '1';
                    $mskoo->id_mrsd_num = $id_mrsd_num5;
                    $mskoo->ekis_id = $response['0']['eo_id'];
                    $mskoo->msk_oo_adres = $response['0']['get_eo_primary_address'];
                    $mskoo->msk_oo_name = $response['0']['xa_short_name'];
                    $mskoo->id_msk_okrug = $id_okrn;
                    $mskoo->save();
                    //if (mysqli_query($link, "INSERT INTO msk_oo (msk_oo_block, id_mrsd_num, ekis_id, msk_oo_adres, msk_oo_name, id_msk_okrug) VALUES ('1', '" . $id_mrsd_num5 . "', '" . $response['0']['eo_id'] . "','" . $response['0']['get_eo_primary_address'] . "','" . $response['0']['xa_short_name'] . "','" . $datac3['id_okrn'] . "')")) {
                    // } else {
                    //    echo "error on 2_ " . $io . "ошибка запроса " . mysqli_error($link) . "INSERT INTO msk_oo (msk_oo_block, id_mrsd_num, ekis_id, msk_oo_adres, msk_oo_name, id_msk_okrug) VALUES ('1', '" . $id_mrsd_num5 . "', '" . $response['0']['eo_id'] . "','" . $response['0']['get_eo_primary_address'] . "','" . $response['0']['xa_short_name'] . "','" . $datac3['id_okrn'] . "')";
                    //    goto end1;
                    //}
                    $data['rezoo'] = "добавлено " . $response2[$io] . "; ";
                }

                if ($presentekis_num > 0) {
                    //обновление информации
                }
                end1:

//	Echo "Завершен импорт ".$ioi. " строк";
            }
//более не актуальны        $annulekis_num	$response2[$uio]
//$uio = 0;
            $annulekis = online_pars_oo_a::WHERE('actual', '=', '1');

//            $annulekis = mysqli_query($link, "SELECT * FROM online_pars_oo_a WHERE actual ='1'");
            //$annulekis_num = mysqli_num_rows($annulekis);
            $annulekis_num = $annulekis->count();
            $annnum = 0;
            foreach ($annulekis as $datac5) {
                //while ($datac5 = mysqli_fetch_array($annulekis)) {
                $trig_find = 0;

                for ($uio = 0; $uio < $rrr; $uio++) {

                    if ($datac5->eo_id == $response2[$uio]) {
                        $trig_find = 1;
                    }

                }
                if ($trig_find == 0) {
                    $id_ekoo = 0;
                    $id_ekoolink = 0;
                    $id_ekoo_name = '';
                    $id_ekoolink_name = '';
                    //$client = new SoapClient( 'http://st.educom.ru/soap/serv.php?wsdl');
                    $client1 = new SoapClient('http://st.educom.ru/soap/serv.php?wsdl');
                    if ($response5 = $client1->getEventsEoId($datac5->eo_id)) {

                        $outputlink = array_keys($response5['event_final_linked_eo']);
                        $id_ekoolink = $outputlink[0];
                        $output = array_keys($response5['event_final_target_eos']);
                        $id_ekoo = $output[0];
                        $reorg = $reorg . "Реорганизация " . $datac5->xa_short_name . " ID " . $datac5->eo_id . " в ID " . $output[0];
                        //echo"<br> ".$output[0];
                        $id_ekoo_name = $response5['event_final_target_eos'][($output[0])]['eo_name'];
                        //if ($id_ekoo > 0) {
                        //echo " ОО " . $response5['event_final_target_eos'][($output[0])]['eo_name'] . "<br>";
                        //}
                        $id_ekoolink_name = $response5['event_final_linked_eo'][($outputlink[0])]['eo_name'];
                        //if ($id_ekoolink > 0) {
                        //echo "<br><b>Связанный код " . $id_ekoolink . " Связанного ОО " . $id_ekoolink_name . "</b><br>";
                        //}
                    } else {
                        $data['ERROR'] = $data['ERROR'] . "error update_reorg on " . $datac5->eo_id . "; ";
                        goto end3;
                    }

                    $prec_upd = online_pars_oo_a::WHERE('eo_id', '=', $datac5->eo_id)->first();
                    $prec_upd->actual = '2';
                    $prec_upd->event_final_target_eos = '" . $id_ekoo . "';
                    $prec_upd->event_final_target_eos_name = '" . $id_ekoo_name . "';
                    $prec_upd->event_final_linked_eo = '" . $id_ekoolink . "';
                    $prec_upd->event_final_linked_eo_name = '" . $id_ekoolink_name . "';
                    $prec_upd->update();
                    //if (mysqli_query($link, "UPDATE online_pars_oo_a SET actual ='2', event_final_target_eos = '" . $id_ekoo . "', event_final_target_eos_name='" . $id_ekoo_name . "', event_final_linked_eo='" . $id_ekoolink . "',event_final_linked_eo_name='" . $id_ekoolink_name . "' WHERE eo_id = '" . $datac5->eo_id . "'")) {
                    //              print "Деактивирован ID EKIS " . $datac5->eo_id . "<br>";
                    $annnum++;
                    //        } else {
                    //          echo "error on unlink_ UPDATE online_pars_oo_a SET actual ='2', event_final_target_eos = '" . $id_ekoo . "', event_final_target_eos_name='" . $id_ekoo_name . "', event_final_linked_eo='" . $id_ekoolink . "',event_final_linked_eo_name='" . $id_ekoolink_name . "' WHERE eo_id = '" . $datac5->eo_id . "'" . $uio . mysqli_error($link);
                    //    }

                }
            }

            end3:
            $data['rez_import'] = "Завершен импорт " . $ioi . " строк" . "; ";
            $data['rez_deact'] = "Деактивировано " . $annnum . " кодов ЕКИС" . "; ";
            $data['rez_reorg'] = $reorg;
        }
        return json_encode($data);
    }

    public function updateannOOmsk(Request $request)
    {
        $reorg = '';
        if (!is_null($request->submit_ann_oomsk)) {
            $a = 0;
            $a1 = 0;
            $a2 = 0;
            $a3 = 0;
            $a5 = 0;

            /*

                        progress( 'start', 0, 1 );
                      $mskooann = mysqli_query($link, "SELECT * FROM spt_access left join msk_oo on msk_oo.msk_oo_id = spt_access.spt_access_oo_id WHERE msk_oo_block = '2'");$mskooann_num = mysqli_num_rows($mskooann);
                        $rrri = $mskooann_num;
                        if ($mskooann_num <1){
                            echo"	 <div class='alert alert-success'><a href='' class='uk-alert-close uk-close'></a>Нет заявок на доступ, в которых требуется изменение недействительных ОО.</b></div>";

                        }
                        else{
                            echo"	 <div class='alert alert-danger'><a href='' class='uk-alert-close uk-close'></a>Заявок на доступ, в которых требуется изменение недействительных ОО <b>".$rrri."</b></div>";

                            while($datann = mysqli_fetch_array($mskooann)){
                                print "Заявка ID <b>".$datann['spt_access_id']."</b> ID OO <b>".$datann['msk_oo_id']."</b><br>";
                                $a++;
                                progress( 'run', ($a/$rrri)*100, 1 );
                            }
                        }
                        progress( 'stop', 100, 1 );
                        end_ann:

                        progress( 'start', 0, 1 );
                        $mskooann1 = mysqli_query($link, "SELECT * FROM spt_klass left join msk_oo on msk_oo.msk_oo_id = spt_klass.spt_klass_oo_bd_id WHERE msk_oo_block = '2'");
                        $mskooann_num1 = mysqli_num_rows($mskooann1);
                        $rrri1 = $mskooann_num1;
                        if ($mskooann_num1 <1){
                            echo"	 <div class='alert alert-success'><a href='' class='uk-alert-close uk-close'></a>Нет тестов, в которых требуется изменение недействительных ОО.</b></div>";

                        }
                        else{
                            echo"	 <div class='alert alert-danger'><a href='' class='uk-alert-close uk-close'></a>Тестов, в которых требуется изменение недействительных ОО <b>".$rrri1."</b></div>";

                            while($datann1 = mysqli_fetch_array($mskooann1)){
                                print "Тест ID <b>".$datann1['spt_klass_id']."</b> ID OO <b>".$datann1['msk_oo_id']."</b><br>";
                                $a1++;
                                progress( 'run', ($a1/$rrri1)*100, 1 );
                            }
                        }
                        progress( 'stop', 100, 1 );
                        end_ann1:

                        progress( 'start', 0, 1 );
                        $mskooann2 = mysqli_query($link, "SELECT * FROM spt_rez left join msk_oo on msk_oo.msk_oo_id = spt_rez.spt_rez_oo_id WHERE msk_oo_block = '2'");
                        $mskooann_num2 = mysqli_num_rows($mskooann2);
                        $rrri1 = $mskooann_num2;
                        if ($mskooann_num2 <1){
                            echo"	 <div class='alert alert-success'><a href='' class='uk-alert-close uk-close'></a>Нет результатов, в которых требуется изменение недействительных ОО.</b></div>";

                        }
                        else{
                            echo"	 <div class='alert alert-danger'><a href='' class='uk-alert-close uk-close'></a>Результатов, в которых требуется изменение недействительных ОО <b>".$rrri2."</b></div>";

                            while($datann2 = mysqli_fetch_array($mskooann2)){
                                print "Результат ID <b>".$datann2['spt_rez_id']."</b> ID OO <b>".$datann2['msk_oo_id']."</b><br>";
                                $a2++;
                                progress( 'run', ($a2/$rrri2)*100, 1 );
                            }
                        }
                        progress( 'stop', 100, 1 );
                        end_ann2:

                        progress( 'start', 0, 1 );
                        $mskooann3 = mysqli_query($link, "SELECT * FROM spt_users left join msk_oo on msk_oo.msk_oo_id = spt_users.spt_oo_id WHERE msk_oo_block = '2'");
                        $mskooann_num3 = mysqli_num_rows($mskooann3);
                        $rrri3 = $mskooann_num3;
                        if ($mskooann_num3 <1){
                            echo"	 <div class='alert alert-success'><a href='' class='uk-alert-close uk-close'></a>Нет пользователей, у которых требуется изменение недействительных ОО.</b></div>";

                        }
                        else{
                            echo"	 <div class='alert alert-danger'><a href='' class='uk-alert-close uk-close'></a>Пользователей, у которых требуется изменение недействительных ОО <b>".$rrri3."</b></div>";

                            while($datann3 = mysqli_fetch_array($mskooann3)){
                                print "Пользователь ID <b>".$datann3['spt_user_id']."</b> ID OO <b>".$datann3['msk_oo_id']."</b><br>";
                                $a3++;
                                progress( 'run', ($a3/$rrri3)*100, 1 );
                            }
                        }
                        progress( 'stop', 100, 1 );
                        end_ann3:

                        progress( 'start', 0, 1 );
                        $mskooann5 = mysqli_query($link, "SELECT * FROM spt_users_oo left join msk_oo on msk_oo.msk_oo_id = spt_users_oo.spt_users_oo_bd_id WHERE msk_oo_block = '2'");
                        $mskooann_num5 = mysqli_num_rows($mskooann5);
                        $rrri5 = $mskooann_num5;
                        if ($mskooann_num5 <1){
                            echo"	 <div class='alert alert-success'><a href='' class='uk-alert-close uk-close'></a>Нет доступов пользователей к ОО, в которых требуется изменение недействительных ОО.</b></div>";

                        }
                        else{
                            echo"	 <div class='alert alert-danger'><a href='' class='uk-alert-close uk-close'></a>Доступов пользователей к ОО, в которых требуется изменение недействительных ОО <b>".$rrri5."</b></div>";

                            while($datann5 = mysqli_fetch_array($mskooann5)){
                                print "Доступ пользователей к ОО ID <b>".$datann5['spt_users_oo_id']."</b> ID OO <b>".$datann5['msk_oo_id']."</b><br>";
                                $a5++;
                                progress( 'run', ($a5/$rrri5)*100, 1 );
                            }
                        }
                        progress( 'stop', 100, 1 );
                        end_ann5:
                       */
        }
        // return json_encode($data);
    }


    public function updateOOpretable(Request $request)
    {
        $reorg = '';
        if (!is_null($request->submit_updates)) {
            //не ищем изменения в актуальных ОО
            ini_set("default_socket_timeout", 10000);
            $client = new SoapClient('http://st.educom.ru/soap/serv.php?wsdl');
            ini_set("default_socket_timeout", 60);
            $response2 = $client->getActualEoId();
            $rrr = count($response2);
            $data['init_info'] = "Активных организаций в ЕКИС: " . $rrr . ";";
            $ioi = 0;
            $a = 0;
            $from_num = 0;//$_POST['online_edu_num_from'];
            $rrri = $rrr - $from_num;

            for ($io = $from_num; $io < $rrr; $io++) {
                $presentekis = online_pars_oo_a::WHERE('actual', '=', '1')->WHERE('eo_id', '=', $response2[$io])->first();
                //$presentekis = mysqli_query($link, "SELECT * FROM online_pars_oo_a WHERE actual = '1' and eo_id ='".$response2[$io]."'");
                $presentekis_num = $presentekis->count();
                //$presentekis_num= mysqli_num_rows($presentekis);
                if ($presentekis_num > 0) {
                    ini_set("default_socket_timeout", 10000);
                    $client8 = new SoapClient('http://st.educom.ru/soap/serv.php?wsdl');
                 //   ini_set("default_socket_timeout", 10000);
                    if ($response = $client8->getCatalogItems(1, $response2[$io])) {
                        //
                    } else {
                        $data['ERROR'] = $data['ERROR'] . "error update on " . $io . "; ";
                        goto end8;
                    }
                    ini_set("default_socket_timeout", 60);
                    $datew = date('Y-m-d H:i:s');
                    $Parse = online_pars_oo_a::WHERE('eo_id', '=', $response2[$io])->first();

                    //if(mysqli_query($link, "UPDATE online_pars_oo_a SET updated ='".$datew."', eo_name ='".$response['0']['eo_name']."', xa_short_name='".$response['0']['xa_short_name']."', eo_organiz_legal_id= '".$response['0']['eo_organiz_legal_id']."', eo_organiz_legal= '".$response['0']['eo_organiz_legal']."', eo_type_new_id= '".$response['0']['eo_type_new_id']."', eo_type_new_name= '".$response['0']['eo_type_new_name']."',  eo_class_id= '".$response['0']['eo_class_id']."',  eo_class_name= '".$response['0']['eo_class_name']."', get_eo_primary_address= '".$response['0']['get_eo_primary_address']."', xa_email= '".$response['0']['xa_email']."', xa_director= '".$response['0']['xa_director']."', chief_position= '".$response['0']['chief_position']."', eo_subordination_id= '".$response['0']['eo_subordination_id']."', eo_subordination_name= '".$response['0']['eo_subordination_name']."', eo_financing_id= '".$response['0']['eo_financing_id']."', eo_financing_name= '".$response['0']['eo_financing_name']."',eo_district_id= '".$response['0']['eo_district_id']."', eo_district_name= '".$response['0']['eo_district_name']."', eo_uprava_id= '".$response['0']['eo_uprava_id']."', eo_uprava_name= '".$response['0']['eo_uprava_name']."',	xa_comments= '".$response['0']['xa_comments']."', xa_is_active= '".$response['0']['xa_is_active']."', is_main_building= '".$response['0']['bti']['0']['is_main_building']."', mrsd_ou= '".$response['0']['interdistrict_council_id']."', mrsd= '".$response['0']['interdistrict_council']."', xa_phone1= '".$response['0']['bti']['0']['xa_phone1']."', xa_own_phone1= '".$response['0']['bti']['0']['xa_own_phone1']."',xa_phone2= '".$response['0']['bti']['0']['xa_phone2']."', xa_own_phone2= '".$response['0']['bti']['0']['xa_own_phone2']."', xa_phone3= '".$response['0']['bti']['0']['xa_phone3']."', xa_own_phone3= '".$response['0']['bti']['0']['xa_own_phone3']."', metro1_station_simple_name='".$response['0']['bti']['0']['metro1_station_simple_name']."' where eo_id ='".$response2[$io]."' ")){$ioi++;} else {echo "error on upd1_ ".$io;}
                    $Parse->updated = $datew;
                    $Parse->eo_name = $response['0']['eo_name'];
                    $Parse->xa_short_name = $response['0']['xa_short_name'];
                    $Parse->eo_organiz_legal_id = $response['0']['eo_organiz_legal_id'];
                    $Parse->eo_organiz_legal = $response['0']['eo_organiz_legal'];
                    $Parse->eo_type_new_id = $response['0']['eo_type_new_id'];
                    $Parse->eo_type_new_name = $response['0']['eo_type_new_name'];
                    $Parse->eo_class_id = $response['0']['eo_class_id'];
                    $Parse->eo_class_name = $response['0']['eo_class_name'];
                    $Parse->get_eo_primary_address = $response['0']['get_eo_primary_address'];
                    $Parse->xa_email = $response['0']['xa_email'];
                    $Parse->xa_director = $response['0']['xa_director'];
                    $Parse->chief_position = $response['0']['chief_position'];
                    $Parse->eo_subordination_id = $response['0']['eo_subordination_id'];
                    $Parse->eo_subordination_name = $response['0']['eo_subordination_name'];
                    $Parse->eo_financing_id = $response['0']['eo_financing_id'];
                    $Parse->eo_financing_name = $response['0']['eo_financing_name'];
                    $Parse->eo_district_id = $response['0']['eo_district_id'];
                    $Parse->eo_district_name = $response['0']['eo_district_name'];
                    $Parse->eo_uprava_id = $response['0']['eo_uprava_id'];
                    $Parse->eo_uprava_name = $response['0']['eo_uprava_name'];
                    $Parse->xa_comments = $response['0']['xa_comments'];
                    $Parse->xa_is_active = $response['0']['xa_is_active'];
                    if (!$response['0']['bti']) {
                        $rb1 = '';
                    } else {
                        $rb1 = $response['0']['bti']['0']['is_main_building'];
                    }
                    $Parse->is_main_building = $rb1;//$response['0']['bti']['0']['is_main_building'];
                    $Parse->mrsd_ou = $response['0']['interdistrict_council_id'];
                    $Parse->mrsd = $response['0']['interdistrict_council'];
                    if (!$response['0']['bti']) {
                        $rb2 = '';
                    } else {
                        $rb2 = $response['0']['bti']['0']['xa_phone1'];
                    }
                    $Parse->xa_phone1 = $rb2;
                    if (!$response['0']['bti']) {
                        $rb3 = '';
                    } else {
                        $rb3 = $response['0']['bti']['0']['xa_own_phone1'];
                    }
                    $Parse->xa_own_phone1 = $rb3;
                    if (!$response['0']['bti']) {
                        $rb4 = '';
                    } else {
                        $rb4 = $response['0']['bti']['0']['xa_phone2'];
                    }
                    $Parse->xa_phone2 = $rb4;
                    if (!$response['0']['bti']) {
                        $rb5 = '';
                    } else {
                        $rb5 = $response['0']['bti']['0']['xa_own_phone2'];
                    }
                    $Parse->xa_own_phone2 = $rb5;
                    if (!$response['0']['bti']) {
                        $rb6 = '';
                    } else {
                        $rb6 = $response['0']['bti']['0']['xa_phone3'];
                    }
                    $Parse->xa_phone3 = $rb6;
                    if (!$response['0']['bti']) {
                        $rb7 = '';
                    } else {
                        $rb7 = $response['0']['bti']['0']['xa_own_phone3'];
                    }
                    $Parse->xa_own_phone3 = $rb7;
                    if (!$response['0']['bti']) {
                        $rb8 = '';
                    } else {
                        $rb8 = $response['0']['bti']['0']['metro1_station_simple_name'];
                    }
                    $Parse->metro1_station_simple_name = $rb8;
                    $Parse->UPDATE();

                    $datac3 = msk_okrug::select('id_okrn')->WHERE('block_o', '=', '1')->WHERE('ekis_okrug_id', '=', $response['0']['eo_district_id'])->first();

                    if (!is_null($datac3)) {
                        $num_resultok = $datac3->count();
                    } else {
                        goto no_dc3;
                    }
                    $id_okrn = 15;
                    if ($num_resultok > 0) {
                        $id_okrn = $datac3->id_okrn;
                    }
                    no_dc3:
                    // $okrug_true = mysqli_query($link, "SELECT * FROM msk_okrug WHERE block_o = '1' and ekis_okrug_id ='".$response['0']['eo_district_id']."'");
                    //$datac8 = mysqli_fetch_array($okrug_true);
                    $mskoo = msk_oo::WHERE('ekis_id', '=', $response2[$io])->first();
                    if (!is_null($mskoo)) {
                        if (!$response['0']['get_eo_primary_address']) {
                            $pa = '';
                        } else {
                            $pa = $response['0']['get_eo_primary_address'];
                        }
                        $mskoo->msk_oo_adres = $pa;//response['0']['get_eo_primary_address'];
                        $mskoo->msk_oo_name = $response['0']['xa_short_name'];
                        $mskoo->id_msk_okrug = $id_okrn;
                        $mskoo->update();
                    }
                    //if(mysqli_query($link, "UPDATE msk_oo SET msk_oo_adres = '".$response['0']['get_eo_primary_address']."', msk_oo_name = '".$response['0']['xa_short_name']."', id_msk_okrug = '".$datac8['id_okrn']."' where ekis_id ='".$response2[$io]."' ")){} else {echo "error on upd2_ ".$io;  goto end8;}
                    ///         print "Обновлено ".$response2[$io]."<br>";

                }
                $a++;
                ///  progress( 'run', ($a/$rrri)*100, 1 );

            }

            ///}

            //progress( 'stop', 100, 1 );

            //обновляем информацию
            end8:
            $data['rez_upd'] = "Завершено обновление данных о " . $ioi . " ОО" . "; ";
        }
        return json_encode($data);
    }


    public function updateMonitoringTable(Request $request)
    {
        if ($request->run_it == '1') {
            $run_it = 1;
        ini_set("memory_limit", "1512M");
        ini_set("default_socket_timeout", 10000);
        $to = 0;
        $userId = auth()->user()->spt_user_id;
        $data =  json_decode(ServiceController::updateMonitoringTableF($run_it, $userId));

    }else {
            $data['ERROR'] = "Нет параметра для старта";
        }

 return json_encode($data);
    }

    public static function updateMonitoringTableF($run_it,$userId)
    {
        //if ($request->run_it=='1'){
        //$userId = auth()->user()->spt_user_id;
        if ($run_it=='1'){
            $jm1 = 0;
            $jm2 = 0;
            $jm3 = 0;
        $error_new = "";
        $year_id = get_year_now();
        if (!is_null($year_id)) {
            // Прошли тестирование
            $data = spt_rezult::select('spt_kod_id')
                ->JOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->JOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_rezult_status', '2')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id)
                ->distinct();

            $output['passed'] = $data->count();


            //отказ
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_kod_active', '0')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $otkaz = $data->count();
            $output['otkaz'] = $otkaz;
            //Невозможно
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '1')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $nopos = $data->count();
            $output['nopos'] = $nopos;

//Нет 13
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '1')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $no13 = $data->count();
            $output['no13'] = $no13;
            //Не использовать
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '1')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $nouse = $data->count();
            $output['nouse'] = $nouse;
            //В плане
            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $planned_all = $data->sum('spt_klass_kolvo');
            $output['planned'] = $planned_all - $otkaz - $no13 - $nopos - $nouse;
            $output['to_test'] = $planned_all - $no13 - $nopos - $nouse;
            $output['itog'] = $planned_all - $nouse;
            //Не запланировано-при наличии плана

            // Образовательных организаций
            $data = spt_klass::select('spt_klass_oo_bd_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_u_year', $year_id);
            $data->distinct();
            $oo_count = $data->count();
            $output['oo_count'] = $oo_count;

            //график справа
//пройден
            //1
            $data = spt_rezult::select('spt_kod_id')
                ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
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
            $data = $data->distinct();

            $output['passed_1'] = $data->count();

            //2
            $data = spt_rezult::select('spt_kod_id')
                ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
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
            $data = $data->distinct();

            $output['passed_2'] = $data->count();
            //3
            $data = spt_rezult::select('spt_kod_id')
                ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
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
            $data = $data->distinct();

            $output['passed_3'] = $data->count();

//отказ
//1
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $otkaz_1 = $data->count();
            $output['otkaz_1'] = $otkaz_1;
//2
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $otkaz_2 = $data->count();
            $output['otkaz_2'] = $otkaz_2;
//3
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_nopos', '0')
                ->where('spt_kod_no13', '0')
                ->where('spt_kod_nouse', '0')
                ->where('spt_kod_otkaz', '1')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $otkaz_3 = $data->count();
            $output['otkaz_3'] = $otkaz_3;
            //Не использовать + no13 + nopos _1
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();

            $no13noposnouse_1 = $data->count();
            $output['no13noposnouse_1'] = $no13noposnouse_1;

            //Не использовать + no13 + nopos _2
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);

            $data = $data->distinct();
            $no13noposnouse_2 = $data->count();
            $output['no13noposnouse_2'] = $no13noposnouse_2;

            //Не использовать + no13 + nopos_3
            $data = spt_kod::select('spt_kod_id')
                ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_kod_active', '0')
                ->where('spt_kod_otkaz', '0')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                ->where(function ($q) {
                    $q->where('spt_kod_nopos', '1');
                    $q->orWhere('spt_kod_no13', '1');
                    $q->orwhere('spt_kod_nouse', '1');
                })
                ->where('spt_klass_u_year', $year_id);
            $data = $data->distinct();
            $no13noposnouse_3 = $data->count();
            $output['no13noposnouse_3'] = $no13noposnouse_3;

            //в плане_1

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '1')
                ->where('spt_klass_u_year', $year_id);

            $planned_all_1 = $data->sum('spt_klass_kolvo');
            $output['planned_1'] = $planned_all_1 - $otkaz_1 - $no13noposnouse_1;
            $output['podl_1'] = $planned_all_1 - $no13noposnouse_1;

            //в плане_2

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '2')
                ->where('spt_klass_u_year', $year_id);

            $planned_all_2 = $data->sum('spt_klass_kolvo');
            $output['planned_2'] = $planned_all_2 - $otkaz_2 - $no13noposnouse_2;
            $output['podl_2'] = $planned_all_2 - $no13noposnouse_2;
            //в плане_3

            $data = spt_klass::select('spt_klass_kolvo')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('no_spt', '=', '2')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('spt_klass_rez_type', '3')
                ->where('spt_klass_u_year', $year_id);

            $planned_all_3 = $data->sum('spt_klass_kolvo');
            $output['planned_3'] = $planned_all_3 - $otkaz_3 - $no13noposnouse_3;
            $output['podl_3'] = $planned_all_3 - $no13noposnouse_3;
            $output['planned_all'] = $output['planned_1'] + $output['planned_2'] + $output['planned_3'] - $output['passed'];

            /*
             * записываем в таблицу
             * */
            $tab_j1 = array();
            $tab_j2 = array();
            $tab_j3 = array();

            $output_pr = array();
            for ($i = 0; $i < 101; $i++) {
                $output_pr[$i] = 0;
            }
            $output_pro = array();
            $output_pl = array();
            for ($i = 0; $i < 101; $i++) {
                $output_pl[$i] = 0;
            }
            $output_plo = array();
            $output_otkaz = array();
            for ($i = 0; $i < 101; $i++) {
                $output_otkaz[$i] = 0;
            }

            $output_otkazo = array();

            $rez1kg = spt_klass::SELECT('msk_oo_id', 'ekis_id', 'spt_year_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'),
                'spt_api_oo_s1 as ss1', 'spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
                'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
                ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
                ->JOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
                ->JOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                ->JOIN('spt_api_oo', 'msk_oo.ekis_id', 'spt_api_oo.spt_api_oo_ekis_id')
                ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_api_oo_year', '=', get_year_now())
                ->where('spt_klass_status', '=', '1')
                ->where('spt_klass_block', '=', '0')
                ->where('no_spt', '=', '2')
                //->orderby('msk_oo_id', 'asc')
                ->groupby('msk_oo_id', 'ekis_id', 'spt_year_id', 'spt_api_oo_s1', 'spt_api_oo_s2', 'spt_api_oo_s3',
                    'spt_api_oo_k1', 'spt_api_oo_k2', 'spt_api_oo_k3', 'spt_api_oo_k4', 'spt_api_oo_k5')
            ->get();
            $output['rez1g'] =$rez1kg->count();

            foreach ($rez1kg as $gdata) {
//--подлежит
                $itog_pod7 = $gdata['ss1']  + $gdata['ss2']+ $gdata['ss3']+ $gdata['sk1']+ $gdata['sk2']+ $gdata['sk3']+ $gdata['sk4']+ $gdata['sk5'];
                //$itog_pod7 = $gdata->ss1 + $gdata->ss2 + $gdata->ss3 + $gdata->sk1 + $gdata->sk2 + $gdata->sk3 + $gdata->sk4 + $gdata->sk5;

//Невозможно
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('no_spt', '=', '2')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '1')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id'])
                    ->distinct();
                $num_noposp131 = $data->count(); //$nopos

//Нет 13
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('no_spt', '=', '2')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '1')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $num_noposp132 = $data->count();
                //$output['no13'] = $no13;
                //Не использовать
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('no_spt', '=', '2')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '1')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $num_knousei = $data->count(); //$nouse


                $num_noposp13 = $num_noposp132 + $num_noposp131;
                $sum_puli = $gdata['sum_pupil'] - $num_knousei;
                $num_podl = $sum_puli - $num_noposp13;
//--подлежит- конец
//- запланировано
                if ($itog_pod7 > 0) {
                    $dotpl = 100 * $gdata['sum_pupil'] / $itog_pod7;
                } else {
                    $dotpl = 0;
                }
                $dotplo = round($dotpl, 0);
                if (is_null($dotplo)) {
                    $dotplo = 0;
                }
                if ($dotplo > 100) {
                    $dotplo = 100;
                }
                if ($output_pl[$dotplo] == "" or $output_pl[$dotplo] == 0) {
                    $output_pl[$dotplo] = "1";
                } else {
                    $output_pl[$dotplo] = $output_pl[$dotplo] + 1;
                }
                array_push($output_plo, $dotplo);
                //- запланировано -конец
//отказы
                $data = spt_kod::select('spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('no_spt', '=', '2')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '1')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $num_otk = $data->count();//  $otkaz            //$output['otkaz'] = $otkaz;

                if ($num_podl > 0) {
                    $dotk = 100 * $num_otk / $num_podl;
                } else {
                    $dotk = 0;
                }
                $dotko = round($dotk, 0);
                if (is_null($dotko)) {
                    $dotko = 0;
                }
                if ($dotko > 100) {
                    $dotko = 100;
                }

                if ($output_otkaz[$dotko] == "" or $output_otkaz[$dotko] == 0) {
                    $output_otkaz[$dotko] = "1";
                } else {
                    $output_otkaz[$dotko] = $output_otkaz[$dotko] + 1;
                }

                array_push($output_otkazo, $dotko);

                skipr0:
//--приняли

                $data = spt_rezult::select('spt_rezult_id')
                    ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', '=', 'spt_kod.spt_kod_id')
                    ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
                    ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                    ->where('no_spt', '=', '2')
                    ->where('spt_kod_active', '0')
                    ->where('spt_kod_nopos', '0')
                    ->where('spt_kod_no13', '0')
                    ->where('spt_kod_nouse', '0')
                    ->where('spt_kod_otkaz', '0')
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->where('spt_rezult_status', '2')
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $itog_rez = $data->count();
                if ($num_podl > 0) {
                    $dotp = 100 * $itog_rez / $num_podl;
                } else {
                    $dotp = 0;
                }
                $dotpo = round($dotp, 0);
                if (is_null($dotpo)) {
                    $dotpo = 0;
                }
                if ($dotpo > 100) {
                    $dotpo = 100;
                }
                if ($itog_rez == 0) {
                    goto skippr;
                }
                if ($output_pr[$dotpo] == "" or $output_pr[$dotpo] == 0) {
                    $output_pr[$dotpo] = 1;
                } else {
                    $output_pr[$dotpo] = $output_pr[$dotpo] + 1;
                }
                array_push($output_pro, $dotpo);
                skippr:

            }

            $n_min_o = ServiceController::Quartile_25($output_otkazo);
            $n_mid_o = ServiceController::Quartile_50($output_otkazo);
            $n_max_o = ServiceController::Quartile_75($output_otkazo);

            $n_min_p = ServiceController::Quartile_25($output_pro);
            $n_mid_p = ServiceController::Quartile_50($output_pro);
            $n_max_p = ServiceController::Quartile_75($output_pro);

            $n_min_pl = ServiceController::Quartile_25($output_plo);
            $n_mid_pl = ServiceController::Quartile_50($output_plo);
            $n_max_pl = ServiceController::Quartile_75($output_plo);


            $f_o = json_encode($output_otkazo, JSON_UNESCAPED_UNICODE);
            $f_p = json_encode($output_pro, JSON_UNESCAPED_UNICODE);
            $f_pl = json_encode($output_plo, JSON_UNESCAPED_UNICODE);

            $otkaz_min = 0;
            $otkaz_max = 0;
            $otkaz_0 = 0;
            $otkaz_100 = 0;
            $pr_min = 0;
            $pr_max = 0;
            $pr_0 = 0;
            $pr_100 = 0;
            $pl_min = 0;
            $pl_max = 0;
            $pl_0 = 0;
            $pl_100 = 0;
//-конец цикла

            // Образовательных организаций
            $data = msk_oo::select('msk_oo_id')->where('no_spt', '2');
            $data=$data->distinct();
            $output_c = $data->get();
            $oo_count_all = $output_c->count();

            //активные
            $data = spt_klass::select('msk_oo_id')
                ->JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->where('spt_klass_block', '0')
                ->where('spt_klass_status', '1')
                ->where('no_spt', '2')
                ->where('spt_klass_u_year', $year_id);
            $data=$data->distinct();
            $output_c = $data->get();
            $oo_count = $output_c->count();

//подцикл 2

            $rez2kg = spt_klass::SELECT('mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id', 'ekis_id',DB::raw('SUM(spt_klass_kolvo) as sum_pupil'),  'spt_year_id', 'spt_year_name',
                'spt_api_oo_s1 as ss1', 'spt_api_oo_s2 as ss2', 'spt_api_oo_s3 as ss3', 'spt_api_oo_k1 as sk1',
                'spt_api_oo_k2 as sk2', 'spt_api_oo_k3 as sk3', 'spt_api_oo_k4 as sk4', 'spt_api_oo_k5 as sk5')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
                ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
                ->LEFTJOIN('spt_api_oo', 'msk_oo.ekis_id', 'spt_api_oo.spt_api_oo_ekis_id')
                ->where('no_spt', '=', '2')
               ->WHERE('spt_year_id', '=', get_year_now())
                ->WHERE('spt_api_oo_year', '=', get_year_now())
               ->where('spt_klass_status', '=', '1')
               ->where('spt_klass_block', '=', '0')
               ->groupby('mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id', 'ekis_id', 'spt_year_id', 'spt_year_name', 'spt_api_oo_s1', 'spt_api_oo_s2', 'spt_api_oo_s3',
               'spt_api_oo_k1', 'spt_api_oo_k2', 'spt_api_oo_k3', 'spt_api_oo_k4', 'spt_api_oo_k5')
                ->get();
               // ->orderby('msk_oo_id', 'asc');
            //$output['fr1_2c'] =  $rez2kg->count();
            //$output['fr1_1'] = 32;
          //  $output['fr1_1y'] =get_year_now();
            foreach ($rez2kg as $gdata) {
//--подлежит
              //  $output['fr1_1'] = $output['fr1_1'] + 1;
                //$itog_pod7 = $gdata->ss1 + $gdata->ss2 + $gdata->ss3 + $gdata->sk1 + $gdata->sk2 + $gdata->sk3 + $gdata->sk4 + $gdata->sk5;
                $itog_pod7 = $gdata['ss1']  + $gdata['ss2']+ $gdata['ss3']+ $gdata['sk1']+ $gdata['sk2']+ $gdata['sk3']+ $gdata['sk4']+ $gdata['sk5'];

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
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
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
                    ->where('spt_klass_u_year', $year_id)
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
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $num_knousei = $data->count(); //$nouse


                $num_noposp13 = $num_noposp132 + $num_noposp131;
                $sum_puli = $gdata['sum_pupil'] - $num_knousei;
                $num_podl = $sum_puli - $num_noposp13;
//--подлежит- конец

//отказы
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
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id']);
                $data = $data->distinct();
                $num_otk = $data->count();//  $otkaz            //$output['otkaz'] = $otkaz;


                if ($num_podl > 0) {
                    $dotk = 100 * $num_otk / $num_podl;
                } else {
                    $dotk = 0;
                }
                if (is_null($dotk)) {
                    $dotk = 0;
                }
                if ($dotk > 100) {
                    $dotk = 100;
                }
                $j3 = 0;
                if ($dotk < $n_min_o and $dotk <> 0) {
                    $otkaz_min++;
                }
                if ($dotk > $n_max_o and $dotk <> 100) {
                    $otkaz_max++;
                    $j3 = 1;
                }
                if ($dotk == 100) {
                    $otkaz_100++;
                    $j3 = 1;
                }
                if ($dotk == 0) {
                    $otkaz_0++;
                }

//--приняли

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
                    ->where('spt_klass_u_year', $year_id)
                    ->where('spt_klass_oo_bd_id', $gdata['msk_oo_id'])
                    ->distinct();
                $itog_rez = $data->count();


                $dotkr = 0;

                if (is_null($dotkr)) {
                    $dotkr = 0;
                }
                if ($dotkr > 100) {
                    $dotkr = 100;
                }
                //$j4=0;


//--приняли


                if ($num_podl > 0) {
                    $dotp = 100 * $itog_rez / $num_podl;
                } else {
                    $dotp = 0;
                }
                if (is_null($dotp)) {
                    $dotp = 0;
                }
                if ($dotp > 100) {
                    $dotp = 100;
                }
                $j2 = 0;
                if ($dotp < $n_min_p and $dotp <> 0) {
                    $pr_min++;
                    $j2 = 1;
                }
                if ($dotp > $n_max_p and $dotp <> 100) {
                    $pr_max++;
                }
                if ($dotp == 100) {
                    $pr_100++;
                }
                if ($dotp == 0) {
                    $pr_0++;
                    $j2 = 1;
                }
//- запланировано

                if ($itog_pod7 > 0) {
                    $dotpl = 100 * $gdata['sum_pupil'] / $itog_pod7;
                } else {
                    $dotpl = 0;
                }

                if (is_null($dotpl)) {
                    $dotpl = 0;
                }
                if ($dotpl > 100) {
                    $dotpl = 100;
                }
                $j1 = 0;
                if ($dotpl < $n_min_pl and $dotpl <> 0) {
                    $pl_min++;
                    $j1 = 1;
                }
                if ($dotpl > $n_max_pl and $dotpl <> 0) {
                    $pl_max++;
                }
                if ($dotpl == 100) {
                    $pl_100++;
                }
                if ($dotpl == 0) {
                    $pl_0++;
                    $j1 = 1;
                }

//---массив для таблицы
                $pl_p = round($dotpl, 2);
                $pl_po = round($dotp, 2);
                $pl_o = round($dotk, 2);
                //$pl_r = round($dotkr,2);
                //$output['j1_1'] = ['j1_1'] . "; " .$j1;
                //$data_j1 = ['n1' => $gdata['okrug_name'], 'n2' => $gdata['mrsd_num'], 'n3' => $gdata['msk_oo_name'], 'n4' => $itog_pod7, 'n5' => $gdata['sum_pupil'], 'n6' => $pl_p, 'n7' => $gdata['msk_oo_id'], 'n8' => $gdata['ekis_id']];
                //$output['j1_2'] =$output['j1_2'] . "; " .$data_j1. "; ";
                if ($j1 == 1) {
                    $data_j1 = ['n1' => $gdata['okrug_name'], 'n2' => $gdata['mrsd_num'], 'n3' => $gdata['msk_oo_name'], 'n4' => $itog_pod7, 'n5' => $gdata['sum_pupil'], 'n6' => $pl_p, 'n7' => $gdata['msk_oo_id'], 'n8' => $gdata['ekis_id']];

                    array_push($tab_j1, $data_j1);
                }
                if ($j2 == 1) {
                    $data_j2 = ['n1' => $gdata['okrug_name'], 'n2' => $gdata['mrsd_num'], 'n3' => $gdata['msk_oo_name'], 'n4' => $num_podl, 'n5' => $itog_rez, 'n6' => $pl_po, 'n7' => $gdata['msk_oo_id'], 'n8' => $gdata['ekis_id']];

                    array_push($tab_j2, $data_j2);
                }
                if ($j3 == 1) {
                    $data_j3 = ['n1' => $gdata['okrug_name'], 'n2' => $gdata['mrsd_num'], 'n3' => $gdata['msk_oo_name'], 'n4' => $num_podl, 'n5' => $num_otk, 'n6' => $pl_o, 'n7' => $gdata['msk_oo_id'], 'n8' => $gdata['ekis_id']];

                    array_push($tab_j3, $data_j3);
                }
                /*
                if ($j4==1){
                    $data_j4 = ['n1' =>  $gdata->okrug_name, 'n2' => $gdata->mrsd_num, 'n3' => $gdata->msk_oo_name, 'n4' => $num_podl, 'n5' => $num_rndo, 'n6' => $pl_r, 'n7' => $gdata->msk_oo_id, 'n8' => $gdata->ekis_id ];

                    array_push($tab_j4, $data_j4);
                }
                */

                //- запланировано -конец


            }
//--подсчет школ по нормам
//отказ
            $Nday = new spt_norma_daily;
            $Nday->spt_norma_daily_mid = $n_mid_o;
            $Nday->spt_norma_daily_min = $n_min_o;
            $Nday->spt_norma_daily_max = $n_max_o;
            $Nday->spt_norma_daily_type_id = '3';
            $Nday->spt_norma_daily_date = date('Y-m-d');
            $Nday->spt_norma_daily_n1 = $otkaz_min;
            $Nday->spt_norma_daily_n2 = $otkaz_max;
            $Nday->spt_norma_daily_n0 = $otkaz_0;
            $Nday->spt_norma_daily_n100 = $otkaz_100;
            $Nday->spt_norma_daily_json = $f_o;
            $Nday->save();

//приняло
            $Nday = new spt_norma_daily;
            $Nday->spt_norma_daily_mid = $n_mid_p;
            $Nday->spt_norma_daily_min = $n_min_p;
            $Nday->spt_norma_daily_max = $n_max_p;
            $Nday->spt_norma_daily_type_id = '2';
            $Nday->spt_norma_daily_date = date('Y-m-d');
            $Nday->spt_norma_daily_n1 = $pr_min;
            $Nday->spt_norma_daily_n2 = $pr_max;
            $Nday->spt_norma_daily_n0 = $pr_0;
            $Nday->spt_norma_daily_n100 = $pr_100;
            $Nday->spt_norma_daily_json = $f_p;
            $Nday->save();
//планирование
            $Nday = new spt_norma_daily;
            $Nday->spt_norma_daily_mid = $n_mid_pl;
            $Nday->spt_norma_daily_min = $n_min_pl;
            $Nday->spt_norma_daily_max = $n_max_pl;
            $Nday->spt_norma_daily_type_id = '1';
            $Nday->spt_norma_daily_date = date('Y-m-d');
            $Nday->spt_norma_daily_n1 = $pl_min;
            $Nday->spt_norma_daily_n2 = $pl_max;
            $Nday->spt_norma_daily_n0 = $pl_0;
            $Nday->spt_norma_daily_n100 = $pl_100;
            $Nday->spt_norma_daily_json = $f_pl;
            $Nday->save();
//      }

//-----общие показатели
//--oo
        $data = spt_api_oo::select('spt_api_oo_id')
            ->LEFTJOIN('msk_oo', 'spt_api_oo.spt_api_oo_id', '=', 'msk_oo.ekis_id')
            ->where('spt_api_oo_year', $year_id)
            ->where('no_spt', '=', '2')
            ->distinct();
        $itog_num_ooa = $data->count();

//--подлежит


//Невозможно
        $data = spt_kod::select('spt_kod_id')
            ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('no_spt', '=', '2')
            ->where('spt_kod_active', '0')
            ->where('spt_kod_nopos', '1')
            ->where('spt_kod_no13', '0')
            ->where('spt_kod_nouse', '0')
            ->where('spt_kod_otkaz', '0')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('spt_klass_u_year', $year_id);
        //  ->where('spt_klass_oo_bd_id', $gdata->msk_oo_id);
        $data = $data->distinct();
        $num_noposp131 = $data->count(); //$nopos

//Нет 13
        $data = spt_kod::select('spt_kod_id')
            ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('no_spt', '=', '2')
            ->where('spt_kod_active', '0')
            ->where('spt_kod_nopos', '0')
            ->where('spt_kod_no13', '1')
            ->where('spt_kod_nouse', '0')
            ->where('spt_kod_otkaz', '0')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('spt_klass_u_year', $year_id);
        //    ->where('spt_klass_oo_bd_id', $gdata->msk_oo_id);
        $data = $data->distinct();
        $num_noposp132 = $data->count();
        $num_noposp13 = $num_noposp132 + $num_noposp131;
        //$output['no13'] = $no13;
        //Не использовать
        $data = spt_kod::select('spt_kod_id')
            ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('no_spt', '=', '2')
            ->where('spt_kod_active', '0')
            ->where('spt_kod_nopos', '0')
            ->where('spt_kod_no13', '0')
            ->where('spt_kod_nouse', '1')
            ->where('spt_kod_otkaz', '0')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('spt_klass_u_year', $year_id);
        //->where('spt_klass_oo_bd_id', $gdata->msk_oo_id);
        $data = $data->distinct();
        $num_knousei = $data->count(); //$nouse


        //$itog_data_kolvoa = spt_klass::SELECT( DB::raw('SUM(spt_klass_kolvo) as sum_pupil'))
        $itog_num_kolvoa = spt_klass::LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
            ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', 'mrsd_info.mrsd_id')
            ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
            ->where('no_spt', '=', '2')
            ->WHERE('spt_year_id', '=', get_year_now())
            ->where('spt_klass_status', '=', '1')
            ->where('spt_klass_block', '=', '0')
            ->sum('spt_klass_kolvo');
        //      ->groupby('mrsd_num', 'okrug_name', 'msk_oo_name','msk_oo_id', 'ekis_id','spt_year_id','spt_year_name', 'spt_api_oo_s1' ,'spt_api_oo_s2' , 'spt_api_oo_s3' ,
        //               'spt_api_oo_k1' , 'spt_api_oo_k2' , 'spt_api_oo_k3' , 'spt_api_oo_k4' , 'spt_api_oo_k5');


        //$itog_data_kolvoa = mysqli_query($link, "SELECT SUM(spt_klass_kolvo) as sum_pupil from spt_klass LEFT JOIN spt_year ON spt_klass.spt_klass_u_year = spt_year.spt_year_id left join spt_cat on spt_cat.spt_cat_id = spt_klass.spt_klass_status left join msk_oo on msk_oo.msk_oo_id = spt_klass.spt_klass_oo_bd_id left join mrsd_info on mrsd_info.mrsd_id = msk_oo.id_mrsd_num where spt_klass_status='1' and spt_klass_block='0' $fy $nooffer and msk_oo.ekis_id not in(".$fnis.") ");//$filtra $dfiltk
        //  $itog_data_kolvoa->sum('spt_klass_kolvo')
        //$itog_num_kolvoa= mysqli_fetch_array($itog_data_kolvoa);
        $itog_pup = $itog_num_kolvoa - $num_knousei;
        $num_podla = $itog_pup - $num_noposp13;


        //отказы
        $data = spt_kod::select('spt_kod_id')
            ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('no_spt', '=', '2')
            ->where('spt_kod_active', '0')
            ->where('spt_kod_nopos', '0')
            ->where('spt_kod_no13', '0')
            ->where('spt_kod_nouse', '0')
            ->where('spt_kod_otkaz', '1')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('spt_klass_u_year', $year_id);
//            ->where('spt_klass_oo_bd_id', $gdata->msk_oo_id);
        $data = $data->distinct();
        $num_otka = $data->count();//  $otkaz            //$output['otkaz'] = $otkaz;

//--приняли

        $data = spt_rezult::select('spt_rezult_id')
            ->LEFTJOIN('spt_kod', 'spt_rezult.spt_rezult_kod_id', '=', 'spt_kod.spt_kod_id')
            ->LEFTJOIN('spt_klass', 'spt_kod.spt_kod_klass_id', 'spt_klass.spt_klass_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('no_spt', '=', '2')
            ->where('spt_kod_active', '0')
            ->where('spt_kod_nopos', '0')
            ->where('spt_kod_no13', '0')
            ->where('spt_kod_nouse', '0')
            ->where('spt_kod_otkaz', '0')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('spt_rezult_status', '2')
            ->where('spt_klass_u_year', $year_id);
        //->where('spt_klass_oo_bd_id', $gdata->msk_oo_id);
        $data = $data->distinct();
        $num_prina = $data->count();
        $all_vyp = $data->count();
// -не приступили
        $num_n = $num_podla - $num_otka - $num_prina;


//-----общие показатели-конец

        //    usort($tab_j1, "myCmpS");
        //    usort($tab_j2,  "myCmpS");
        //    usort($tab_j3,  "myCmpD");
        //usort($tab_j1, array($this, 'myCmpS'));
       //usort($tab_j2, array($this, 'myCmpS'));
       //usort($tab_j3, array($this, 'myCmpD'));

            $tab_j1 = array_reverse(collect($tab_j1)->sortBy('n6')->toArray());
            $tab_j2 = array_reverse(collect($tab_j2)->sortBy('n6')->toArray());
            $tab_j3 = array_reverse(collect($tab_j3)->sortBy('n6')->toArray());//collect($tab_j3)->sortBy('n6')->reverse()->toArray();

        $f_j1 = json_encode($tab_j1, JSON_UNESCAPED_UNICODE);
        $f_j2 = json_encode($tab_j2, JSON_UNESCAPED_UNICODE);
        $f_j3 = json_encode($tab_j3, JSON_UNESCAPED_UNICODE);

        //$f_j1 = str_replace('\"', '', $f_j1);
        //$f_j2 = str_replace('\"', '', $f_j2);
        //$f_j3 = str_replace('\"', '', $f_j3);

        $Mon = new spt_monitoring;
        $Mon->spt_monitoring_oo = $itog_num_ooa;
        $Mon->spt_monitoring_podl = $num_podla;
        $Mon->spt_monitoring_otkaz = $num_otka;
        $Mon->spt_monitoring_complete = $all_vyp;
        $Mon->spt_monitoring_no_action = $num_n;
            $oo_count_off = $oo_count_all - $oo_count;
        $Mon->spt_monitoring_oo_pl_np = $oo_count_off;//$pl_0;
        $Mon->spt_monitoring_oo_pl_low = $pl_min;
        $Mon->spt_monitoring_oo_pl_ended = $pl_100;
        $Mon->spt_monitoring_oo_np = $pr_0;
        $Mon->spt_monitoring_oo_low = $pr_min;
        $Mon->spt_monitoring_oo_ended = $pr_100;
        $Mon->spt_monitoring_oo_otkaz_low = $otkaz_min;
        $Mon->spt_monitoring_oo_otkaz_hi = $otkaz_max;
        $Mon->spt_monitoring_date = date('Y-m-d H:m:i');
        $Mon->spt_monitoring_oo_j1 = $f_j1;
        $Mon->spt_monitoring_oo_j2 = $f_j2;
        $Mon->spt_monitoring_oo_j3 = $f_j3;
     //       $Mon->spt_monitoring_n_min_pl = $n_min_pl ;
      //      $Mon->spt_monitoring_n_max_pl = $n_max_pl ;
     //       $Mon->spt_monitoring_n_min_p = $n_min_p ;
     //       $Mon->spt_monitoring_n_max_p = $n_max_p ;
     //       $Mon->spt_monitoring_n_min_o = $n_min_o ;
     //       $Mon->spt_monitoring_n_max_o = $n_max_o ;



        $Mon->save();

    } else
{
$error_new = " нет данных";
$output['error'] = $error_new;
}

        } else
        {
            $error_new = " ошибка параметра запуска";
            $output['error'] = $error_new;
        }

    return json_encode($output);
}

    public static function decodeRezultSaveS2($start)
    {

        $to=0;
        if (!is_null($start)) {


            $to=1;
            $n1m =68;
            $n1d=73;
            $n2m =60;
            $n2d=64;
            $n3m =60;
            $n3d=64;


            ini_set("memory_limit", "8512M");
            $list = spt_rezult_decode::where('spt_rezult_decode_go', '0')
                //->where('spt_rezult_status','=', '2')->orderby('spt_rezult_id','desc')
                ->take(10000)->get();
            if (!is_null($list)) {
                foreach ($list as $row) {
                    $trez = $row['spt_rezult_decode_type'];
                    $srez = $row['spt_rezult_decode_sex'];
                    $lierez = $row['spt_rezult_decode_fk3'];

                    $correct_kt = json_decode(DecodeController::getCorrect2($trez, $srez, $lierez))->kt;
                    //$decode['correct_kt'] = $correct_kt;
                    $fr_sum = $row['spt_rezult_decode_fr_sum'];
                    $fr_sum_k = $fr_sum * $correct_kt;
                    $fz_sum= $row['spt_rezult_decode_fz_sum'] ;
                    $kveripo = $fr_sum_k / $fz_sum;
                   // $decode['kveripo'] = $kveripo;


                 //   $kveripo_min = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_low;
                 //   $kveripo_max = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_hi;

                  //  $kveripo_rezult = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_rez;

                    $kveripo_id = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_rez_id;
                    //$decode['kveripo_rezult_id'] = $kveripo_id;
                    /*
                    ИРП
                    */
                    $irp = 100 * $fr_sum_k / ($fr_sum + $fz_sum);
                   // $decode['irp'] = $irp;

                   // $irp_min = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_low;
                   // $irp_max = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_hi;
                    $irp_id = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_rez_id;
                    $irp_rezult = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_rez;
                    //$irp_rezult_id = $irp_id;

                    $decode['common_rezult_prob'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->prob;

                    $decode['common_rezult_txt'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->txt;

                    $common_rezult_group = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->group;

                    $common_rezult_rez = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->rez;


                    $DecodeRez = new spt_rezult_decode2;

                    $DecodeRez->spt_rezult_decode_fr_sum_k = $fr_sum_k;//['correct_kt'];
                    $DecodeRez->spt_rezult_decode_fz_sum= $fz_sum;
                    $DecodeRez->spt_rezult_decode_kveripo = $kveripo;
                    $DecodeRez->spt_rezult_decode_irp = $irp;
                    $DecodeRez->spt_rezult_decode_kveripo_id = $kveripo_id;
                    $DecodeRez->spt_rezult_decode_irp_id = $irp_id;
                    $DecodeRez->spt_rezult_decode_group = $common_rezult_group;
                    $DecodeRez->spt_rezult_decode_rez = $common_rezult_rez;
                    $DecodeRez->spt_rezult_decode_kod = $row['spt_rezult_decode_kod'] ;
                    $DecodeRez->spt_rezult_decode_kod_id = $row['spt_rezult_decode_kod_id'] ;

                    $DecodeRez->spt_rezult_decode_rez_id = $row['spt_rezult_decode_rez_id'] ;
                    $DecodeRez->spt_rezult_decode_s1 = $row['spt_rezult_decode_s1'] ;
                    $DecodeRez->spt_rezult_decode_s2 = $row['spt_rezult_decode_s2'] ;
                    $DecodeRez->spt_rezult_decode_s3 = $row['spt_rezult_decode_s3'] ;
                    $DecodeRez->spt_rezult_decode_s4 = $row['spt_rezult_decode_s4'] ;
                    $DecodeRez->spt_rezult_decode_s5 = $row['spt_rezult_decode_s5'] ;
                    $DecodeRez->spt_rezult_decode_s6 = $row['spt_rezult_decode_s6'] ;
                    $DecodeRez->spt_rezult_decode_s7 = $row['spt_rezult_decode_s7'] ;
                    $DecodeRez->spt_rezult_decode_s8 = $row['spt_rezult_decode_s8'] ;
                    $DecodeRez->spt_rezult_decode_s9 = $row['spt_rezult_decode_s9'] ;
                    $DecodeRez->spt_rezult_decode_s10 = $row['spt_rezult_decode_s10'] ;
                    $DecodeRez->spt_rezult_decode_s11 = $row['spt_rezult_decode_s11'] ;
                    $DecodeRez->spt_rezult_decode_s12 = $row['spt_rezult_decode_s12'] ;
                    $DecodeRez->spt_rezult_decode_s13 = $row['spt_rezult_decode_s13'] ;
                    $DecodeRez->spt_rezult_decode_s14 = $row['spt_rezult_decode_s14'] ;
                    $DecodeRez->spt_rezult_decode_s15 = $row['spt_rezult_decode_s15'] ;
                    $DecodeRez->spt_rezult_decode_s16 = $row['spt_rezult_decode_s16'] ;
                    $DecodeRez->spt_rezult_decode_s17 = $row['spt_rezult_decode_s17'] ;
                    $DecodeRez->spt_rezult_decode_st1 = $row['spt_rezult_decode_st1'] ;
                    $DecodeRez->spt_rezult_decode_st2 = $row['spt_rezult_decode_st2'] ;
                    $DecodeRez->spt_rezult_decode_st3 = $row['spt_rezult_decode_st3'] ;
                    $DecodeRez->spt_rezult_decode_st4 = $row['spt_rezult_decode_st4'] ;
                    $DecodeRez->spt_rezult_decode_st5 = $row['spt_rezult_decode_st5'] ;
                    $DecodeRez->spt_rezult_decode_st6 = $row['spt_rezult_decode_st6'] ;
                    $DecodeRez->spt_rezult_decode_st7 = $row['spt_rezult_decode_st7'] ;
                    $DecodeRez->spt_rezult_decode_st8 = $row['spt_rezult_decode_st8'] ;
                    $DecodeRez->spt_rezult_decode_st9 = $row['spt_rezult_decode_st9'] ;
                    $DecodeRez->spt_rezult_decode_st10 = $row['spt_rezult_decode_st10'] ;
                    $DecodeRez->spt_rezult_decode_st11 = $row['spt_rezult_decode_st11'] ;
                    $DecodeRez->spt_rezult_decode_st12 = $row['spt_rezult_decode_st12'] ;
                    $DecodeRez->spt_rezult_decode_st13 = $row['spt_rezult_decode_st13'] ;
                    $DecodeRez->spt_rezult_decode_st14 = $row['spt_rezult_decode_st14'] ;
                    $DecodeRez->spt_rezult_decode_st15 = $row['spt_rezult_decode_st15'] ;
                    $DecodeRez->spt_rezult_decode_st16 = $row['spt_rezult_decode_st16'] ;
                    $DecodeRez->spt_rezult_decode_st17 = $row['spt_rezult_decode_st17'] ;
                    $DecodeRez->spt_rezult_decode_fk1  =$row['spt_rezult_decode_fk1'];
                    $DecodeRez->spt_rezult_decode_fk2  =$row['spt_rezult_decode_fk2'];
                    $DecodeRez->spt_rezult_decode_fk3  =$row['spt_rezult_decode_fk3'];
                    $DecodeRez->spt_rezult_decode_type = $row['spt_rezult_decode_type'];
                    $DecodeRez->spt_rezult_decode_sex = $row['spt_rezult_decode_sex'];
                    $DecodeRez->spt_rezult_decode_status = 1;
                    $DecodeRez->spt_rezult_decode_mrsd = $row['spt_rezult_decode_mrsd'];
                    $DecodeRez->spt_rezult_decode_offer = $row['spt_rezult_decode_offer'];
                    $DecodeRez->spt_rezult_decode_year = $row['spt_rezult_decode_year'];
                    $DecodeRez->spt_rezult_decode_okrug = $row['spt_rezult_decode_okrug'];
                    $DecodeRez->spt_rezult_decode_oo = $row['spt_rezult_decode_oo'];
                    $DecodeRez->spt_rezult_decode_oo_adres = $row['spt_rezult_decode_oo_adres'];
                    $DecodeRez->spt_rezult_decode_klass_id = $row['spt_rezult_decode_klass_id'];
                    $DecodeRez->spt_rezult_decode_fr_sum = $row['spt_rezult_decode_fr_sum'];

                    $DecodeRez->save();

                    $row->spt_rezult_decode_go = "1";
                    $row->update();
                }
            }

            $data['status'] = 'Обновление завершено';

        } else {
            $data['ERROR'] = 'запуск без параметра start_';
        }
        return json_encode($data);
    }
    public static function decodeRezultSaveS($start)
    {

        $to=0;
        if (!is_null($start)) {


            $to=1;


            /*
            *$list = spt_rezult::take(100)->whereNotIn('spt_rezult_id', spt_rezult_decode::where('spt_rezult_decode_status', '1')
                ->distinct()
                ->pluck('spt_rezult_decode_rez_id'))
                ->where('spt_rezult_status', '2')
                ->orderby('spt_rezult_id')->get();
            */
            ini_set("memory_limit", "8512M");
              $list = spt_rezult::where('spt_rezult_client_id', null)->where('spt_rezult_status','=', '2')->orderby('spt_rezult_id','desc')->take(1000)->get();
            if (!is_null($list)) {
                foreach ($list as $row) {

                    $rezd = spt_rezult_decode::where('spt_rezult_decode_status', '1')
                        ->where('spt_rezult_decode_rez_id', '=', $row->spt_rezult_id)->first();
                    if (!is_null($rezd)) {
                        $row->spt_rezult_client_id = "1";
                        $row->update();

                    } else {
                        $data['ucount'] = $list->count();


              $data['r'] = json_decode(ServiceController::getRezDecodedArrayFS($row['spt_rezult_id_test'], $to, $row['spt_rezult_id']))->r;

                        $row->spt_rezult_client_id = "1";
                        $row->update();
                    }
                }
            }

            $data['status'] = 'Обновление завершено';

        } else {
            $data['ERROR'] = 'запуск без параметра start_';
        }
        return json_encode($data);
    }
    public function decodeRezultDel(Request $request)
    {
        ini_set("memory_limit", "1512M");
        ini_set("default_socket_timeout", 10000);
        $list = spt_rezult_decode::get();
        $i = 0;
        if (!is_null($list)) {
            foreach ($list as $row) {
       spt_rezult_decode::where('spt_rezult_decode_rez_id','=',$row['spt_rezult_decode_rez_id'])->where('spt_rezult_decode_id','!=',$row['spt_rezult_decode_id'])->delete();//->first()
                $i= $i + 1;
            }
         //   $row->spt_rezult_client_id = "1";
         //   $row->update();

        }
        return $i;
    }

    public function decodeRezultSave(Request $request)
    {
        ini_set("memory_limit", "1512M");
        ini_set("default_socket_timeout", 10000);
        $to=0;
        if (!is_null($request->start)) {
            if (!is_null($request->new)) {
            if ($request->new==1) {
                $to=1;
                $list = spt_rezult::where('spt_rezult_client_id', null)->where('spt_rezult_status','=', '2')->orderby('spt_rezult_id','desc')->take(2500)->get();
                if (!is_null($list)) {
                    foreach ($list as $row) {

                        $rezd = spt_rezult_decode::where('spt_rezult_decode_status', '1')
                            ->where('spt_rezult_decode_rez_id', '=', $row['spt_rezult_id'])->first();
                        if (!is_null($rezd)) {
                            $row->spt_rezult_client_id = "1";
                            $row->update();

                        } else {
                            $data['r'] = json_decode(ServiceController::getRezDecodedArrayFS($row['spt_rezult_id_test'], $to, $row['spt_rezult_id']))->r;
                            $row->spt_rezult_client_id = "1";
                            $row->update();
                            //$list = spt_rezult::take(200)->whereNotIn('spt_rezult_id', spt_rezult_decode::where('spt_rezult_decode_status', '1')
                            //  ->distinct()
                            // ->pluck('spt_rezult_decode_rez_id'))
                            //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                            //   ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
                            //   ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
                            //   ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','=', 'spt_api_oo.spt_api_oo_ekis_id' )
                            //  ->where('spt_rezult_status', '2')
                            //  ->orderby('spt_rezult_id')->get();

                            $data['ucount'] = $list->count();
                            //  goto testw;
                        }
                        if ($request->new == 2) {
                            //запись/обновление
                            /*$list = spt_rezult::whereNotIn('spt_rezult_id', spt_rezult_decode::where('spt_rezult_status', '2')
                                ->distinct()
                                ->pluck('spt_rezult_decode_rez_id'))
                                //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                                //   ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
                                //   ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
                                //   ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','=', 'spt_api_oo.spt_api_oo_ekis_id' )
                                ->where('spt_rezult_status', '2')
                                ->orderby('spt_rezult_id')->get();
                            $data['ucount'] = $list->count();
                            */
                        }

                        //   if (!is_null($list)) {
                        //     foreach ($list as $row) {
                        //$scale = json_decode(DecodeController::getAttrQ($v['id'], $trez))->
                        //$data['r'] = json_decode(ServiceController::getRezDecodedArrayFS($row['spt_rezult_id_test'], $to, $row['spt_rezult_id']))->r;


                    }

                }    }

            /*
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
            }*/
                testw:
            $data['status'] = 'Обновление завершено';
            } else {
                $data['ERROR'] = 'запуск без параметра new_';
            }
        } else {
            $data['ERROR'] = 'запуск без параметра start_';
        }
        return json_encode($data);
    }

    public static function getRezDecodedArrayFS($kod,$tot,$id_rezw = 0)
    {
        $to=$tot;
        $id_rez=$id_rezw;
        //$u_oo ="";
        $mrsd=0;
        $year=0;
        $okrug=0;
        $offer =0;
        $oo_adres = 0;
      /*  if (!is_null(auth()->user()->spt_user_id)) {
            $uid = auth()->user()->spt_user_id;
            $u_oo =  get_user_oo($uid);
            $admin =  get_user_admin($uid);

            $output['tst_u_oo'] = $u_oo;
*/


            //код/оо
            // if (!is_null($request->kod) ) {
            if (!is_null($kod) ) {
                //$kod = $request->kod;
             //   $output['tst_acc'] = get_user_kod_access($u_oo, $kod);
              //  $output['tst_admin'] =  get_user_admin($uid);
                $output['tst_kod'] = $kod;

           //     if ((get_user_kod_access($u_oo, $kod) ==1) or ($admin ==1)){



                    $decode = array();

                    //  $decode['okrug']=0;
                    //  $decode['offer']=0;
                    //  $decode['mrsd']=0;
                    //  $decode['sex']=0;
                    //   $decode['type']=0;
                    //  $decode['oo_adres']="";
                    //   $decode['klass_id']=0;
                    //--------------
                    $decode[1]['sum'] = 0;
                    $decode[2]['sum'] = 0;
                    $decode[3]['sum'] = 0;
                    $decode[4]['sum'] = 0;
                    $decode[5]['sum'] = 0;
                    $decode[6]['sum'] = 0;
                    $decode[7]['sum'] = 0;
                    $decode[8]['sum'] = 0;
                    $decode[9]['sum'] = 0;
                    $decode[10]['sum'] = 0;
                    $decode[11]['sum'] = 0;
                    $decode[12]['sum'] = 0;
                    $decode[13]['sum'] = 0;
                    $decode[14]['sum'] = 0;
                    $decode[15]['sum'] = 0;
                    $decode[16]['sum'] = 0;
                    $decode[17]['sum'] = 0;
                    $decode_f = array();
                    $decode_f[1]['sum'] = 0;
                    $decode_f[2]['sum'] = 0;
                    $decode_f[3]['sum'] = 0;
                    if ($id_rez==0){
                        $rez = spt_rezult::where('spt_rezult_id_test',$kod )
                            ->where(['spt_rezult_status'=> '2'])
                            ->first();}
                    if ($id_rez<>0){
                        $rez = spt_rezult::where('spt_rezult_id',$id_rez )
                            ->where(['spt_rezult_status'=> '2'])
                            ->first();}
                    if (!is_null($rez)) {

                        $klass_id =$rez->spt_rezult_klass_id;
                        $kodt =$rez->spt_rezult_id_test;
                        $kodt_id =$rez->spt_rezult_kod_id;
                        $klass = spt_klass::where('spt_klass_id',$klass_id )
                            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                            ->JOIN('spt_year', 'spt_klass.spt_klass_u_year', 'spt_year.spt_year_id')
                            //->where(['spt_rezult_status'=> '2'])
                            ->first();///
                        if (!is_null($klass)) {

                            $mrsd=$klass['id_mrsd_num'];
                            $year=$klass['spt_klass_u_year'];
                            $okrug=$klass->id_msk_okrug;
                            $offer =$klass->offer;
                            $oo_adres = $klass->spt_klass_oo_bd_id_adr;
                            $u_oo= $klass->spt_klass_oo_bd_id;

                            $output['sex']=$rez->spt_rezult_sex;
                            $output['type']=$rez->spt_rezult_type;
                            $output['oo_adres']=$klass->spt_klass_oo_bd_id_adr_name;
                            $output['klass_id']=$klass_id;
                            $output['klass_name']=$klass->spt_klass_num." ".$klass->spt_klass_liter;
                            $output['oo_name']=$klass->msk_oo_name;
                            $output['year_name']=$klass->spt_year_name;

                        }


                        $jrez = $rez->spt_rezult_array_finish;
                        $trez = $rez->spt_rezult_type;
                        $srez = $rez->spt_rezult_sex;
                        if (!json_decode($jrez, true)) {
                            $output['error'] = 3;
                            $output['error_txt'] = "Ошибка расшифровки массива-".$id_rez;
                            return json_encode($output);
                        }
                        $area = json_decode($jrez, true);

                        foreach ($area as $i => $v) {

                            $faktor = json_decode(DecodeController::getAttrQ($v['id'], $trez))->faktor;

                            $scale = json_decode(DecodeController::getAttrQ($v['id'], $trez))->scale;

                            $faktor_name = json_decode(DecodeController::getAttrQ($v['id'], $trez))->faktor_name;
                            $scale_name = json_decode(DecodeController::getAttrQ($v['id'], $trez))->scale_name;

                            $request_q = $decode[$scale]['sum'] ?? null;
                            if ($request_q) {
                                $decode[$scale]['sum'] = $decode[$scale]['sum'] + $v['value'];
                            } else {
                                $decode[$scale]['sum'] = $v['value'];
                            }

                            $request_f = $decode_f[$faktor]['sum'] ?? null;
                            if ($request_f) {
                                $decode_f[$faktor]['sum'] = $decode_f[$faktor]['sum'] + $v['value'];
                            } else {
                                $decode_f[$faktor]['sum'] = $v['value'];
                            }
                            $decode[$scale]['faktor_name'] = $faktor_name;
                            $decode[$scale]['scale_name'] = $scale_name;


                        }
                        if(!$decode[1]['sum']) $decode[1]['sum']= 0;
                        if(!$decode[2]['sum']) $decode[2]['sum']= 0;
                        if(!$decode[3]['sum']) $decode[3]['sum']= 0;
                        if(!$decode[4]['sum']) $decode[4]['sum']= 0;
                        if(!$decode[5]['sum']) $decode[5]['sum']= 0;
                        if(!$decode[6]['sum']) $decode[6]['sum']= 0;
                        if(!$decode[7]['sum']) $decode[7]['sum']= 0;
                        if(!$decode[8]['sum']) $decode[8]['sum']= 0;
                        if(!$decode[9]['sum']) $decode[9]['sum']= 0;
                        if(!$decode[10]['sum']) $decode[10]['sum']= 0;
                        if(!$decode[11]['sum']) $decode[11]['sum']= 0;
                        if(!$decode[12]['sum']) $decode[12]['sum']= 0;
                        if(!$decode[13]['sum']) $decode[13]['sum']= 0;
                        if(!$decode[14]['sum']) $decode[14]['sum']= 0;
                        if(!$decode[15]['sum']) $decode[15]['sum']= 0;
                        if(!$decode[16]['sum']) $decode[16]['sum']= 0;
                        if(!$decode[17]['sum']) $decode[17]['sum']= 0;
                        $npp = 1;

                        foreach ($decode as $key => $r) {
                            $request_t = $r['sum'] ?? null;
                            if ($request_t) {

                                $decode[$key]['stan'] = json_decode(DecodeController::getStan($key, $srez, $trez, $r['sum']))->stan;

                            } else {
                                $decode[$key]= array();
                                $decode[$key]['stan'] = 0;
                            }
                            $npp = $npp + 1;
                        }

                        $decode['lie_scale'] = $decode_f[3]['sum'];
                        $correct_kt = json_decode(DecodeController::getCorrect($trez, $srez, $decode[17]['sum']))->kt;
                        $decode['correct_kt'] = $correct_kt;
                        if ($correct_kt == 0) {
                            $decode['error'] = json_decode(DecodeController::getCorrect($trez, $srez, $decode[17]['sum']))->error;
                        }
                        $decode['message'] = json_decode(DecodeController::getCorrect($trez, $srez, $decode[17]['sum']))->message;

                        $fr_sum = $decode_f[1]['sum'];
                        $fr_sum_k = $decode_f[1]['sum'] * $correct_kt;
                        $decode['fr_sum'] = $fr_sum;
                        $decode['correct_kt'] = $fr_sum_k;

                        $fz_sum = $decode_f[2]['sum'];
                        $decode['fz_sum'] = $fz_sum;
                        /*
             КВЕРИПО
             */
                        $kveripo = $fr_sum_k / $fz_sum;
                        $decode['kveripo'] = $kveripo;


                        $decode['kveripo_min'] = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_low;
                        $decode['kveripo_max'] = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_hi;

                        $decode['kveripo_rezult'] = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_rez;

                        $kveripo_id = json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo))->spt_kveripo_norm_rez_id;
                        $decode['kveripo_rezult_id'] = $kveripo_id;
                        /*
                        ИРП
                        */
                        $irp = 100 * $fr_sum_k / ($fr_sum + $fz_sum);
                        $decode['irp'] = $irp;

                        $decode['irp_min'] = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_low;
                        $decode['irp_max'] = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_hi;
                        $irp_id = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_rez_id;
                        $decode['irp_rezult'] = json_decode(DecodeController::getIRPrez($srez, $trez, $irp))->spt_irp_norm_rez;
                        $decode['irp_rezult_id'] = $irp_id;

                        $decode['common_rezult_prob'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->prob;

                        $decode['common_rezult_txt'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->txt;

                        $decode['common_rezult_group'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->group;

                        $decode['common_rezult_rez'] = json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->rez;

                        $rezk1 =  spt_has_scale::where('spt_has_scale_test_type',$trez)
                            ->LEFTJoin('spt_scale', 'spt_has_scale.spt_has_scale_id_scale', '=', 'spt_scale.spt_scale_id')
                            ->where(['spt_has_scale_status'=> '1'])
                            ->where(['spt_scale_status'=> '1'])
                            ->where(['spt_scale_faktor'=> '1'])
                            ->get();
                        if (!is_null($rezk1)) {
                            foreach ($rezk1 as $row1) {
                                $decode[($row1['spt_scale_id'])]['scale_name_full'] = $row1['spt_scale_name_full'];
                                $decode[($row1['spt_scale_id'])]['stan_rez_txt'] = json_decode(DecodeController::getStanTxt($row1['spt_scale_id'], $decode[($row1['spt_scale_id'])]['stan']))->stan_txt;


                            }
                        }
                        $rezk2 =  spt_has_scale::where('spt_has_scale_test_type',$trez)
                            ->LEFTJoin('spt_scale', 'spt_has_scale.spt_has_scale_id_scale', '=', 'spt_scale.spt_scale_id')
                            ->where(['spt_has_scale_status'=> '1'])
                            ->where(['spt_scale_status'=> '1'])
                            ->where(['spt_scale_faktor'=> '2'])
                            ->get();
                        if (!is_null($rezk2)) {
                            foreach ($rezk2 as $row2) {
                                $decode[($row2['spt_scale_id'])]['scale_name_full'] = $row2['spt_scale_name_full'];
                                $decode[($row2['spt_scale_id'])]['stan_rez_txt'] = json_decode(DecodeController::getStanTxt($row2['spt_scale_id'], $decode[($row2['spt_scale_id'])]['stan']))->stan_txt;


                            }
                        }



                        $output['decode'] = $decode;//основной массив
                        $output['decode_f'] = $decode_f;//по факторам
                        $output['error'] = '0';
                    }else {
                        $output['error'] = '2';
                        $output['error_txt'] = 'Нет завершенных результатов по коду';
                    }


             /*   }else {
                    $output['error'] = '5';
                    $output['error_txt'] = 'У Вас отсутствует доступ к результату';
                }
                */
            } else {
                $output['error'] = '1';
                $output['error_txt'] = 'Нет кода';
            }

    /*    } else {
            $output['error'] = '3';
            $output['error_txt'] = 'Не авторизован';
        }
        */

        if($to=='1'){
            //save
            $DecodeRez = new spt_rezult_decode;
            $DecodeRez->spt_rezult_decode_rez_id = $id_rez ;
            $DecodeRez->spt_rezult_decode_s1 = $output['decode'][1]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s2 = $output['decode'][2]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s3 = $output['decode'][3]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s4 = $output['decode'][4]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s5 = $output['decode'][5]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s6 = $output['decode'][6]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s7 = $output['decode'][7]['sum'] ?? 0;
            $DecodeRez->spt_rezult_decode_s8 = $output['decode'][8]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s9 = $output['decode'][9]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s10 = $output['decode'][10]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s11 = $output['decode'][11]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s12 = $output['decode'][12]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s13 = $output['decode'][13]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s14 = $output['decode'][14]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s15 = $output['decode'][15]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s16 = $output['decode'][16]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_s17 = $output['decode'][17]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_st1 = $output['decode'][1]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st2 = $output['decode'][2]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st3 = $output['decode'][3]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st4 = $output['decode'][4]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st5 = $output['decode'][5]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st6 = $output['decode'][6]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st7 = $output['decode'][7]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st8 = $output['decode'][8]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st9 = $output['decode'][9]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st10 = $output['decode'][10]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st11 = $output['decode'][11]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st12 = $output['decode'][12]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st13 = $output['decode'][13]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st14 = $output['decode'][14]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st15 = $output['decode'][15]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st16 = $output['decode'][16]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_st17 = $output['decode'][17]['stan']?? 0;
            $DecodeRez->spt_rezult_decode_fk1  =$output['decode_f'][1]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_fk2  =$output['decode_f'][2]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_fk3  =$output['decode_f'][3]['sum']?? 0;
            $DecodeRez->spt_rezult_decode_type = $trez;//spt_rezult_sex;//type;
            $DecodeRez->spt_rezult_decode_sex = $srez;//spt_rezult_sex;//sex
            $DecodeRez->spt_rezult_decode_status = 1;
            $DecodeRez->spt_rezult_decode_mrsd = $mrsd;
            $DecodeRez->spt_rezult_decode_offer = $offer;
            $DecodeRez->spt_rezult_decode_year = $year;
            $DecodeRez->spt_rezult_decode_okrug = $okrug;
            $DecodeRez->spt_rezult_decode_oo = $u_oo ?? 0;//$output['tst_u_oo'];
            $DecodeRez->spt_rezult_decode_oo_adres = $oo_adres;
            $DecodeRez->spt_rezult_decode_klass_id = $klass_id;
            $DecodeRez->spt_rezult_decode_fr_sum = $fr_sum;
            $DecodeRez->spt_rezult_decode_fr_sum_k = $fr_sum_k;//['correct_kt'];
            $DecodeRez->spt_rezult_decode_fz_sum= $fz_sum;
            $DecodeRez->spt_rezult_decode_kveripo = $output['decode']['kveripo'];
            $DecodeRez->spt_rezult_decode_irp = $output['decode']['irp'];
            $DecodeRez->spt_rezult_decode_kveripo_id = $output['decode']['kveripo_rezult_id'];
            $DecodeRez->spt_rezult_decode_irp_id = $output['decode']['irp_rezult_id'];
            $DecodeRez->spt_rezult_decode_group = $output['decode']['common_rezult_group'];
            $DecodeRez->spt_rezult_decode_rez = $output['decode']['common_rezult_rez'];
            $DecodeRez->spt_rezult_decode_kod = $kodt;
            $DecodeRez->spt_rezult_decode_kod_id = $kodt_id;
            $DecodeRez->save();


        } else {

            return json_encode($output);

        }
        //return var_dump($output);
        $output['r'] = 1;
        return json_encode($output);
    }

    public static function UpdateKlassProgressF($start)
    {
        ini_set("memory_limit", "8512M");
        ini_set("default_socket_timeout", 10000);
        if (!is_null($start) and $start===1) {
            $rezk1 = spt_klass::where('spt_klass_status', 1)
                ->where(['deleted_at' => null])
                ->orderby('spt_klass_update')//updated_at
                ->take(100)
                ->get();
            if (!is_null($rezk1)) {
                foreach ($rezk1 as $row1) {
                    $percent = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->percent;
                    if (!is_null($percent)) {
                    $row1->spt_klass_progress = $percent;
                    }
                    $otkaz = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->spt_kod_otkaz;
                    if (!is_null($otkaz)) {
                        $row1->spt_klass_otkaz = $otkaz;
                    }

                    $nouse = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->spt_kod_nouse;
                    if (!is_null($nouse)) {
                        $row1->spt_klass_nouse = $nouse;
                    }
                    $no13 = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->spt_kod_no13;
                    if (!is_null($no13)) {
                        $row1->spt_klass_no13 = $no13;
                    }
                    $nopos = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->spt_kod_nopos;
                    if (!is_null($nopos)) {
                       $row1->spt_klass_nopos = $nopos;
                    }
                    $all_count = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->all_count;
                    if (!is_null($all_count)) {
                        $row1->spt_klass_kod_count = $all_count;
                    }
                    $passed_count = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->passed_count;
                    if (!is_null($passed_count)) {
                        $row1->spt_klass_pass = $passed_count;
                    }
                    $podl = json_decode(KlassController::getKlassProgress($row1->spt_klass_id))->podl;
                    if (!is_null($podl)) {
                        $row1->spt_klass_podl = $podl;
                    }
                    $row1->spt_klass_update = date('Y-m-d H:i:s');

                    $row1->update();

                }
            }
            $data['status'] = 'Обновление завершено';
        } else {
            $data['ERROR'] = 'запуск без параметра';
        }
        return json_encode($data);
    }

    public function addFromTest(request $request)
{
    if ($request->st==1){

        $rezk1 = spt_klass_test::where('spt_klass_status', 1)
            ->get();
        if (!is_null($rezk1)) {
            foreach ($rezk1 as $row1) {
                $Nday = new spt_klass;
                $Nday->spt_klass_block = $row1['spt_klass_block'];
                $Nday->spt_klass_u_year = $row1['spt_klass_u_year'];
                $Nday->spt_klass_num = $row1['spt_klass_num'];
                $Nday->spt_klass_liter = $row1['spt_klass_liter'];
                $Nday->spt_klass_status = $row1['spt_klass_status'];
                $Nday->spt_klass_comment = $row1['spt_klass_comment'];
                $Nday->spt_klass_t_kp = $row1['spt_klass_t_kp'];
                $Nday->spt_klass_date_create = $row1['spt_klass_date_create'];
                $Nday->spt_klass_date = $row1['spt_klass_date'];
                $Nday->spt_klass_m_date1 = $row1['spt_klass_m_date1'];
                $Nday->spt_klass_m_date2 = $row1['spt_klass_m_date2'];
                $Nday->spt_klass_t_date1 = $row1['spt_klass_t_date1'];
                $Nday->spt_klass_t_date2 = $row1['spt_klass_t_date2'];
                $Nday->spt_klass_test_type = $row1['spt_klass_test_type'];
                $Nday->spt_klass_oo_bd_id = $row1['spt_klass_oo_bd_id'];
                $Nday->spt_klass_unic = $row1['spt_klass_unic'];
                $Nday->spt_klass_oo_bd_id_adr = $row1['spt_klass_oo_bd_id_adr'];
                $Nday->spt_klass_oo_bd_id_adr_name = $row1['spt_klass_oo_bd_id_adr_name'];
                $Nday->spt_klass_rez_type = $row1['spt_klass_rez_type'];
                $Nday->spt_klass_statistic = $row1['spt_klass_statistic'];
                $Nday->spt_klass_m_statistic = $row1['spt_klass_m_statistic'];
                $Nday->spt_klass_m_pmo_acc = $row1['spt_klass_m_pmo_acc'];
                $Nday->spt_klass_t_acc = $row1['spt_klass_t_acc'];
                $Nday->spt_klass_update = $row1['spt_klass_update'];
                $Nday->spt_klass_pay = $row1['spt_klass_pay'];
                $Nday->spt_klass_kolvo = $row1['spt_klass_kolvo'];
                $Nday->save();
                $id_klass_a = $Nday->spt_klass_id;

               // $row2 = spt_klass_test::where('spt_klass_id_old', $row1['spt_klass_id_old'])
                //   ->first();
                $row1->spt_klass_id = $id_klass_a;
                $row1->update();
                }

            }
    }


}
    public function addFromTestk(request $request)
    {
        if ($request->st==1){

            $rezk1 = spt_kod_test::JOIN("spt_klass_test","spt_kod_test.spt_kod_klass_id_old","spt_klass_test.spt_klass_id_old")
               ->get();
            if (!is_null($rezk1)) {
                foreach ($rezk1 as $row1) {
                    $Nday = new spt_kod;
                    $Nday->spt_kod_kod = $row1['spt_kod_kod'];
                    $Nday->spt_kod_so = $row1['spt_kod_so'];
                    $Nday->spt_kod_active = $row1['spt_kod_active'];
                    $Nday->spt_kod_klass_id = $row1['spt_klass_id'];
                    $Nday->spt_kod_rez_id = $row1['spt_kod_rez_id'];
                    $Nday->spt_kod_otkaz = $row1['spt_kod_otkaz'];
                    $Nday->spt_kod_nouse = $row1['spt_kod_nouse'];
                    $Nday->spt_kod_no13 = $row1['spt_kod_no13'];
                    $Nday->spt_kod_nopos = $row1['spt_kod_nopos'];
                    $Nday->spt_kod_m_status = $row1['spt_kod_m_status'];
                    $Nday->spt_kod_m_otkaz = $row1['spt_kod_m_otkaz'];
                    $Nday->spt_kod_t_otkaz = $row1['spt_kod_t_otkaz'];
                    $Nday->spt_kod_m_date = $row1['spt_kod_m_date'];
                    $Nday->save();
                    //$id_klass_a = $Nday->spt_klass_id;
                    $id_kod_a = $Nday->spt_kod_id;

                    $row2 = spt_kod_test::where('spt_kod_id_old', $row1['spt_kod_id_old'])
                       ->first();
                    $row2->spt_kod_klass_id = $row1['spt_klass_id'];
                    $row2->spt_kod_id = $id_kod_a;

                    $row2->update();
                }

            }
        }


    }
    public function addFromTestr(request $request)
    {
        if ($request->st==1){
            $rezk1 = spt_rezult_test::JOIN("spt_kod_test","spt_rezult_test.spt_rezult_kod_id_old","spt_kod_test.spt_kod_id_old")
             ->get();
            if (!is_null($rezk1)) {
                foreach ($rezk1 as $row1) {
                    $Nday = new spt_rezult;
                    $Nday->spt_rezult_id_test = $row1['spt_rezult_id_test'];
                    $Nday->spt_rezult_type = $row1['spt_rezult_type'];
                    $Nday->spt_rezult_status= $row1['spt_rezult_status'];

                    $Nday->spt_rezult_kod_id= $row1['spt_kod_id'];
                    $Nday->spt_rezult_klass_id= $row1['spt_kod_klass_id'];

                    $Nday->spt_rezult_client_id= $row1['spt_rezult_client_id'];
                    $Nday->spt_rezult_test_date = $row1['spt_rezult_test_date'];
                    $Nday->spt_rezult_method = $row1['spt_rezult_method'];
                    $Nday->spt_rezult_staff_id = $row1['spt_rezult_staff_id'];
                    $Nday->spt_rezult_vozrast = $row1['spt_rezult_vozrast'];
                    $Nday->spt_rezult_sex = $row1['spt_rezult_sex'];
                    $Nday->spt_rezult_klass = $row1['spt_rezult_klass'];
                    $Nday->spt_rezult_array_start = $row1['spt_rezult_array_start'];
                    $Nday->spt_rezult_array_finish = $row1['spt_rezult_array_finish'];
                    $Nday->save();
                    //$id_klass_a = $Nday->spt_klass_id;
                    $id_rezult_a = $Nday->spt_rezult_id;

                    $row2 = spt_rezult_test::where('spt_rezult_id_old', $row1['spt_rezult_id_old'])
                        ->first();
                    $row2->spt_rezult_klass_id = $row1['spt_kod_klass_id'];
                    $row2->spt_rezult_kod_id = $row1['spt_kod_id'];
                    $row2->spt_rezult_id  = $id_rezult_a;

                    $row2->update();
                }

            }
        }


    }
}
