<?php

use App\Models\spt_api_oo;
use App\Models\spt_klass;
use App\Models\spt_users_oo;
use App\Models\Spt_year;
use App\Models\spt_users_type;
use App\Models\spt_kod;
use App\Models\spt_waters;
use App\Models\Msk_oo;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


if (! function_exists('get_year_now')) {
    function get_year_now()
    {

            $yid = 0;
            $spt_yid = Spt_year::where('spt_year_now', '1')->first();

            if (!is_null($spt_yid)) {
                $yid = $spt_yid->spt_year_id;
            }
            return $yid;
    }
}

if (! function_exists('check_null')) {
    function check_null($is)
    {

        $yid = 0;

        if (!is_null($is)) {
            $yid = $is;
        }
        return $yid;
    }
}

if (! function_exists('get_user_oo')) {
    function get_user_oo(int $uid)
    {
        if (!is_null($uid)) {
            $uooid = 0;

            //auth()->user()->spt_user_id;
            $spt_uo = spt_users_oo::where('spt_users_oo_uid',$uid )->where('spt_users_oo_status',1)->first();

            if (!is_null($spt_uo)) {
                $uooid = $spt_uo->spt_users_oo_bd_id;
            }


        }
        return $uooid;
    }
}

if (! function_exists('get_user_waters')) {
    function get_user_waters(int $uid)
    {
        if (!is_null($uid)) {
            $adrw = 0;
            $adr = 0;
            $waters = 0;

            //auth()->user()->spt_user_id;
            $spt_uo = spt_waters::where('spt_waters_year_id',get_year_now() )->where('spt_waters_oo_id',get_user_oo($uid) )->where('spt_waters_status',1)->first();

            if (!is_null($spt_uo)) {
                $adrw = $spt_uo->spt_waters_adres_txt;
                $adr = $spt_uo->spt_waters_adres;
                $waters = 1;
            }
            $rez['kod'] = $adr;
            $rez['adres'] = $adrw;
            $rez['access'] = $waters;

        }
        return json_encode($rez);
    }
}

if (! function_exists('get_user_kod_access')) {
    function get_user_kod_access(int $ooid, string $kod)
    {
        $access = 0;
        if (!is_null($ooid)) {
         //   $ooid = 0;

            //auth()->user()->spt_user_id;
            $spt_uo = spt_kod::where('spt_kod_kod',$kod )
                ->leftJOIN('spt_klass','spt_kod.spt_kod_klass_id','spt_klass.spt_klass_id')
                ->where('spt_klass_oo_bd_id',$ooid)->first();

            if (!is_null($spt_uo)) {
                $access = 1;
                //$uooid = $spt_uo->spt_users_oo_bd_id;
            }


        }
        return $access ;
    }
}


if (! function_exists('get_user_admin')) {
    function get_user_admin(int $uid)
    {
        $admin = 0;
        if (!is_null($uid)) {
            $admin = 0;


            $spt_ut = User::where('spt_user_id',$uid )->first()->spt_users_type;

            if (!is_null($spt_ut)) {
                $admin = spt_users_type::where('spt_users_type_id',$spt_ut )->first()->spt_users_type_admin;
            }

If ($admin == 2 || $admin == 3 || $admin == 4) {
    $admin = 1;
    }

        }
        return $admin ;
    }
}

if (! function_exists('get_user_alloo')) {
    function get_user_alloo(int $uid)
    {
        $admina = 0;
        if (!is_null($uid)) {
            $adminaa = 0;


            $spt_ut = User::where('spt_user_id',$uid )->first()->spt_users_type;

            if (!is_null($spt_ut)) {
                $admina = spt_users_type::where('spt_users_type_id',$spt_ut )->first()->spt_users_type_s11;
            }

            If ($admina == 2 || $admina == 3 || $admina == 4) {
                $adminaa = 1;
            }

        }
        return $adminaa ;
    }
}

if (! function_exists('checkUserKode')) {

    function checkUserKode(string $kod)
    {


        if (!is_null($kod)) {
            $data = DB::table('spt_kod')
                ->LEFTJoin('spt_klass', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
                ->LEFTJoin('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
                ->where('spt_kod.spt_kod_kod' , $kod)
                ->take(1)
                ->get();
             $datau= $data->get(0);
            if (!is_null($datau)) {

                $dataout['kod_status'] = '1';
                $dataout['kod_klassa'] = $datau->spt_kod_klass_id;
                $dataout['kod_koda'] = $datau->spt_kod_id;
                $dataout['kod_so'] = $datau->spt_kod_so;
                $dataout['spt_klass_rez_type'] = $datau->spt_klass_rez_type;
                $dataout['spt_test_go'] = $datau->spt_year_test;
                $dataout['spt_oo_id'] = $datau->spt_klass_oo_bd_id;
                $dataout['status'] = 'Продолжаем тестирование';
                if ($datau->spt_year_test==2) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'Период прохождения теста завершен!';

                }

                if ($datau->spt_kod_otkaz==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' ранее установлен признак ОТКАЗ от участия!';
                }
                if ($datau->spt_kod_no13==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' ранее установлен признак до 13 лет!';
                }
                if ($datau->spt_kod_nouse==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' ранее установлен признак код не используется!';
                }
                if ($datau->spt_kod_nopos==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' ранее установлен признак НЕВОЗМОЖНО!';
                }
                if ($datau->spt_year_test == 2) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' прохождение теститования невозможно. Период тестирования завершен';
                }

                /*завершено
                 * */
                $datarez = DB::table('spt_rezult')
                    ->where(['spt_rezult.spt_rezult_id_test' => $kod],['spt_rezult.spt_rezult_status' => '2'])
                    ->take(1)
                    ->get();
                if ($datarez->count() > 0) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. 'ранее начато тестирование' ;

                }
                /*в ходу
                                 * */
                $datarez2 = DB::table('spt_rezult')
                    ->where(['spt_rezult.spt_rezult_id_test' => $kod],['spt_rezult.spt_rezult_status' => '1'])
                    ->take(1)
                    ->get();
                if ($datarez2->count() > 0) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. ' имеются завершенные тестирования в кол-ве: '.$datarez->count();

                }



            }
            else {
                $dataout['kod_status'] = '0';
                $dataout['status'] = 'Неверный код! Попробуйте снова! >'.$kod.'<';
            }

             return $dataout;
        }
    }


    if (! function_exists('get_user_kontingent')) {
        function get_user_kontingent(int $uid)
        {
            if (!is_null($uid)) {
                $uooid = 0;
                $ooFilter= 0;
                $F6 = 0;
              //  //auth()->user()->spt_user_id;
            $spt_uo = spt_users_oo::where('spt_users_oo_uid',$uid )->where('spt_users_oo_status',1)->first();
                if (!is_null($spt_uo)) {
                    $uooid = $spt_uo->spt_users_oo_bd_id;
                    $ooFilter = $uooid;
                }
                if(get_user_alloo($uid)==1){
                    $datari = spt_api_oo::SELECT( DB::raw('SUM(spt_api_oo_s1) as ss1i'),DB::raw('SUM(spt_api_oo_s2) as ss2i'),DB::raw('SUM(spt_api_oo_s3) as ss3i'),DB::raw('SUM(spt_api_oo_k1) as sk1i'),DB::raw('SUM(spt_api_oo_k2) as sk2i'),DB::raw('SUM(spt_api_oo_k3) as sk3i'),DB::raw('SUM(spt_api_oo_k4) as sk4i'),DB::raw('SUM(spt_api_oo_k5) as sk5i') )
                        ->JOIN('msk_oo', 'spt_api_oo.spt_api_oo_ekis_id', 'msk_oo.ekis_id')
                        ->where('spt_api_oo_year', '=', get_year_now())
                        ->where('no_spt','=' ,'2')
                        ->first();
                    $F6 = $datari['ss1i'] + $datari['ss2i'] + $datari['ss3i'] + $datari['sk1i'] + $datari['sk2i'] + $datari['sk3i'] + $datari['sk4i'] + $datari['sk5i'];


                }else {
                    //$ooFilter = null;
                    $datar = spt_klass::SELECT('mrsd_num', 'okrug_name', 'msk_oo_name', 'msk_oo_id',
                        'ekis_id', DB::raw('SUM(spt_klass_kolvo) as sum_pupil'), 'spt_year_id', 'spt_year_name',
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
                        ->where('spt_klass_block', '=', '0');
                    if ($ooFilter) $datar = $datar->where('spt_klass_oo_bd_id', $ooFilter);
                    //     if ($okrugFilter)   $datar = $datar->where('id_okrn', $okrugFilter);
                    //     if ($testFilter)   $datar = $datar->where('spt_klass_rez_type', $testFilter);
                    $datar = $datar->groupby('msk_oo_id', 'ekis_id', 'mrsd_num', 'okrug_name', 'spt_year_id', 'spt_api_oo_s1', 'spt_api_oo_s2', 'spt_api_oo_s3',
                        'spt_api_oo_k1', 'spt_api_oo_k2', 'spt_api_oo_k3', 'spt_api_oo_k4', 'spt_api_oo_k5')
                        ->orderby('msk_oo_name')->first();
                    if (!is_null($datar)) {
                        $F6 = $datar->ss1 + $datar->ss2 + $datar->ss3 + $datar->sk1 + $datar->sk2 + $datar->sk3 + $datar->sk4 + $datar->sk5;
                    }

                }

            }
            return $F6;
        }
    }



    }
