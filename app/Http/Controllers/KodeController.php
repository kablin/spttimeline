<?php

namespace App\Http\Controllers;

use App\Models\spt_klass;
use App\Models\spt_rezult;
use App\Models\Msk_oo;
use App\Models\Spt_year;
use App\Models\spt_kod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use JWTAuth;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as HttpCodes;



class KodeController extends Controller
{

     /**
      * Return a key value array, containing any custom claims to be added to the JWT.
      *
      * @return array
      */




      public function testtoken(Request $request)
      {
                   echo  "you can read this becouse token is set"; die;
      }



      public function deletetoken(Request $request)
      {
        return (new Response(status: HttpCodes::HTTP_OK))->withCookie(
          Cookie::forget('testing')
        );
      }


    public function checkUserKode(Request $request)
    {

        if (!is_null($request->kod)) {
            $data = DB::table('spt_kod')
            ->LEFTJoin('spt_klass', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
              ->LEFTJoin('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
              // ->where('spt_kod.spt_kod_kod', '=',"'".$request->kod."'")
              //  ->where(['spt_kod.spt_kod_kod1'=> $request->kod])
              ->where('spt_kod.spt_kod_kod' , $request->kod)
                ->where('spt_kod.spt_kod_active', '=' ,'0')
                ->take(1)
               // ->toSql();
            //echo $data;
            //exit();
              ->get();
            //if ($data->count() > 0) {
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
                    $dataout['status'] = 'по коду: '. $request->kod. ' ранее установлен признак ОТКАЗ от участия!';
                }
                if ($datau->spt_kod_no13==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $request->kod. ' ранее установлен признак до 13 лет!';
                }
                if ($datau->spt_kod_nouse==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $request->kod. ' ранее установлен признак код не используется!';
                }
                if ($datau->spt_kod_nopos==1) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $request->kod. ' ранее установлен признак НЕВОЗМОЖНО!';
                }
                if ($datau->spt_year_test == 2) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $request->kod. ' прохождение теститования невозможно. Период тестирования завершен';
                }

                /*завершено
                 * */
                $datarez = DB::table('spt_rezult')
                    //->where(['spt_rezult.spt_rezult_id_test' => $request->kod],['spt_rezult.spt_rezult_status' => '2'])
                    ->where('spt_rezult.spt_rezult_id_test', '=', $request->kod)
                    ->where('spt_rezult.spt_rezult_status','=', '2')
                    ->take(1)
                    ->get();
                if ($datarez->count() > 0) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $request->kod. ' имеются завершенные тестирования в кол-ве: '.$datarez->count();
                    }
                /*в ходу
                                 * */
                $datarez2 = DB::table('spt_rezult')
                  //  ->where(['spt_rezult.spt_rezult_id_test' => $request->kod],['spt_rezult.spt_rezult_status' => '1'])
                    ->where('spt_rezult.spt_rezult_id_test', '=', $request->kod)
                    ->where('spt_rezult.spt_rezult_status','=', '1')
                    ->take(1)
                    ->get();
                if ($datarez2->count() > 0) {
                    $dataout['kod_status'] = '2';
                    //$dataout['status'] = 'по коду: '. $request->kod. ' имеются завершенные тестирования в кол-ве: '.$datarez->count();
                    $dataout['status'] = 'по коду: '. $request->kod. 'ранее начато тестирование' ;
                }



            }
        else {
            $dataout['kod_status'] = '0';
            $dataout['status'] = 'Неверный код! Попробуйте снова! >'.$request->kod.'<';
        }


        if  ($dataout['kod_status'] === '1')
        {
          $credentials = [
            'kod' => $request->input('kod')
          ];
          $factory = JWTFactory::customClaims($credentials);
          $payload = $factory->make();
          $token = JWTAuth::encode($payload);

          return (new Response(
            content: json_encode($dataout),
            status: HttpCodes::HTTP_OK
            ))->withCookie(cookie('testing', $token, 3 * 60));

          }
          else return json_encode($dataout);
        }


    }

    public static function checkUserKode2($kod)
    {
        if (!is_null($kod)) {
            /*$data = DB::table('spt_kod')
                ->LEFTJoin('spt_klass', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
                ->LEFTJoin('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
                ->where('spt_kod.spt_kod_kod' , $kod)
                ->where('spt_kod.spt_kod_active', '=' ,'0')
                ->take(1)
                ->get();
             $datau= $data->get(0);*/
            $datau = spt_kod::LEFTJoin('spt_klass', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
                ->LEFTJoin('spt_year', 'spt_year.spt_year_id', '=', 'spt_klass.spt_klass_u_year')
                ->where('spt_kod_kod', $kod)
                ->where('spt_kod_active', '=' ,'0')->first();
            if (!is_null($datau)) {
                $dataout['kod_status'] = '1';

                $dataout['kod_type'] = '1';   //BUG!!!!

                $dataout['kod_klassa'] = $datau->spt_kod_klass_id;
                $dataout['kod_koda'] = $datau->spt_kod_id;
                $dataout['klass_num'] = $datau->spt_klass_num;
                $dataout['klass_liter'] = $datau->spt_klass_liter;
                $dataout['kod_so'] = $datau->spt_kod_so;
                $dataout['spt_klass_rez_type'] = $datau->spt_klass_rez_type;
                $dataout['spt_test_go'] = $datau->spt_year_test;
                $dataout['spt_oo_id'] = $datau->spt_klass_oo_bd_id;
                $dataout['spt_kod_id'] = $datau->spt_kod_id;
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
                    //->where(['spt_rezult.spt_rezult_id_test' => $kod],['spt_rezult.spt_rezult_status' => '2'])
                    ->where('spt_rezult.spt_rezult_id_test', '=', $kod)
                    ->where('spt_rezult.spt_rezult_status','=', '2')
                    ->take(1)
                    ->get();
                if ($datarez->count() > 0) {
                    $dataout['kod_status'] = '2';
                    $dataout['status'] = 'по коду: '. $kod. '  имеются завершенные тестирования в кол-ве: '.$datarez->count();
                    //$dataout['status'] = 'по коду: '. $kod. 'ранее начато тестирование' ;

                }
                /*в ходу
                                 * */
                $datarez2 = DB::table('spt_rezult')
                    //->where(['spt_rezult.spt_rezult_id_test' => $kod],['spt_rezult.spt_rezult_status' => '1'])
                    ->where('spt_rezult.spt_rezult_id_test', '=', $kod)
                    ->where('spt_rezult.spt_rezult_status','=', '1')
                    ->take(1)
                    ->get();
                if ($datarez2->count() > 0) {
                    $dataout['kod_status'] = '2';
                    //$dataout['status'] = 'по коду: '. $kod. ' имеются завершенные тестирования в кол-ве: '.$datarez->count();
                    $dataout['status'] = 'по коду: '. $kod. 'ранее начато тестирование' ;
                }



            }
            else {
                $dataout['kod_status'] = '0';
                $dataout['status'] = 'Неверный код! Попробуйте снова! >'.$kod.'<';
            }

/*
            if  ($dataout['kod_status'] === '1')
            {
                $credentials = [
                    'kod' => $request->input('kod')
                ];
                $factory = JWTFactory::customClaims($credentials);
                $payload = $factory->make();
                $token = JWTAuth::encode($payload);

                return (new Response(
                    content: json_encode($dataout),
                    status: HttpCodes::HTTP_OK
                ))->withCookie(cookie('testing', $token, 3 * 60));

            }
            */
             return json_encode($dataout);
            //return  $dataout;
        }


    }



public function  addNewKode(Request $request)
{
    $klass_id = $request->spt_klass_id;

    if (!is_null($klass_id)) {
        $rez1k = spt_klass::where('spt_klass_id', $klass_id)
            ->select('spt_klass_u_year', 'offer', 'spt_klass_id', 'spt_klass_kolvo','spt_klass_oo_bd_id','spt_klass_num','spt_klass_liter')
            ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', '=', 'spt_year.spt_year_id')
            ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->first();
        //  ->take(1)
        //  ->get();
        $klassk = $rez1k->spt_klass_kolvo;
        $klassk++;
        $year_info = 0;
        $year_info1 = spt_year::where('spt_year_now', '1')->first()->spt_year_id;
        if (!is_null($year_info1)) {
            $year_info = $year_info1;
        }

        if ($year_info == $rez1k->spt_klass_u_year or $rez1k->offer == '1') {
            $id_klass_bd = $klass_id;
            $nowt = date('Y-m-d H:i:s');

            $rez1k->spt_klass_kolvo = $klassk;
            $rez1k->spt_klass_update = $nowt;
            $rez1k->update();
            $oo_id = $rez1k->spt_klass_oo_bd_id;
            //$rez2k = DB::table('msk_oo')->where('msk_oo_id', $oo_id)
                $rez2k = msk_oo::where('msk_oo_id', $oo_id)
               ->select('mrsd_inf_ekis_id', 'offer', 'ekis_okrug_id')
               ->LEFTJOIN('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
                ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
                    ->LEFTJOIN('online_pars_oo_a', 'msk_oo.ekis_id', '=', 'online_pars_oo_a.eo_id')
                  ->first();

            $mrsd_inf_bd = $rez2k->mrsd_inf_ekis_id;
            $ekis_okrug_bd = $rez2k->ekis_okrug_id;
            $kod_reg = $mrsd_inf_bd . $ekis_okrug_bd
                . $rez1k->spt_klass_num
                . $rez1k->spt_klass_liter . $id_klass_bd . $klassk
                . rand(0, 9);
            $Skode = new spt_kod;
            $Skode->spt_kod_kod = $kod_reg;
            $Skode->spt_kod_klass_id = $id_klass_bd;
            $Skode->save();


            $dataout['ERROR'] = 'Код добавлен. Класс успешно обновлен';


        } else {

            $dataout['ERROR'] = 'операции изменения доступны только в текущем учебном году!';
        }
        return json_encode($dataout);

    }
}

    public function  reNewKode(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $rezult_id = $request->spt_not_finished;

        if (!is_null($kod_id)) {

            $rez1k = spt_klass::where('spt_kod_id', $kod_id)
                ->select('spt_klass_u_year', 'offer', 'spt_klass_id', 'spt_kod_id')
                ->LEFTJOIN('spt_year', 'spt_klass.spt_klass_u_year', '=', 'spt_year.spt_year_id')
                ->LEFTJOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('spt_kod', 'spt_klass.spt_klass_id', '=', 'spt_kod.spt_kod_klass_id')
                ->first();

          /*       $year_info1 = spt_year::where('spt_year_now', '1')->first()->spt_year_id;
        if (!is_null($year_info1)) {
            $year_info = $year_info1;
        }
        */


        if (get_year_now() == $rez1k->spt_klass_u_year or $rez1k->offer == '1') {
            if ($rezult_id !='' and $rezult_id !='0'  and is_numeric($rezult_id)){}

            $rezk2 =  spt_rezult::where('spt_rezult_id','=',$rezult_id )->first();
                //->where(['deleted_at'=> null])
                //    ->where(['spt_klass_status'=> '1'])

            if (!is_null($rezk2)) {
                $datar =  spt_rezult::where('spt_rezult_id_test','=',$rezk2['spt_rezult_id_test'] )
                    ->where('spt_rezult_status','=','1')->get();
                foreach ($datar as $r) {
                    $r->spt_rezult_status = 3;
                    $r->update();
                }
                $dataout['SUCCESS'] = 'Код готов для повторного использования';
                }
            } else {

            $dataout['ERROR'] = 'операции изменения доступны только в текущем учебном году!';
        }
            $dataout['status'] = 'Код обновлен!Может быть использован повторно';

            }else {

            $dataout['ERROR'] = 'передайте код';
        }
return json_encode($dataout);
        }

    public function  checkUserKode_so(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
             if (!is_null($rezk2)) {

                $rezk2->spt_kod_so = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Признак установлен';
            } else {
                 $dataout['ERROR'] = 'Код не найден!';
             }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

return json_encode($dataout);
}
    public function  checkUserKode_otk(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {

                $rezk2->spt_kod_otkaz = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Признак установлен';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }
    public function  checkUserKode_no13(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {

                $rezk2->spt_kod_no13 = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Признак установлен';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }
    public function  checkUserKode_nouse(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {

                $rezk2->spt_kod_nouse = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Признак установлен';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }
    public function  checkUserKode_nopos(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {

                $rezk2->spt_kod_nopos = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Признак установлен';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }

    public function  checkUserKode_pmo(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if ($check_id == 0 OR $check_id == 1 and  !is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {
                $nowt = date('Y-m-d');
                $rezk2->spt_kod_m_status = $check_id;
                $rezk2->spt_kod_m_date =  $nowt;
                $rezk2->update();
                $dataout['ERROR'] = 'Осмотр пройден';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }

    public function  checkUserKode_pmo_otkaz(Request $request)
    {
        $kod_id = $request->spt_kod_id;
        $check_id = $request->check_id;

        if  (!is_null($kod_id)) {

            $rezk2 =  spt_kod::where('spt_kod_id',$kod_id)->first();
            if (!is_null($rezk2)) {
                $nowt = date('Y-m-d');
                $rezk2->spt_kod_m_otkaz = $check_id;
                $rezk2->update();
                $dataout['ERROR'] = 'Записано';
            } else {
                $dataout['ERROR'] = 'Код не найден!';
            }
        } else {

            $dataout['ERROR'] = 'Данные не представлены!';
        }

        return json_encode($dataout);
    }

}
