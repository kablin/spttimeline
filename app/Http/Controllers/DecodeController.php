<?php

namespace App\Http\Controllers;
use App\Models\spt_has_scale;
use App\Models\spt_reports;
use App\Models\spt_reports_500;
use App\Models\spt_rezult;
use App\Models\spt_rezult_decode;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
//use Illuminate\Support\Facades\Log;


class DecodeController extends Controller
{
    public static function getAttrQ($id, $type)
    {
        $error_new = "";
        $data = DB::table('spt_q')
            ->Join('spt_spr_faktor', 'spt_q.spt_q_faktor', '=', 'spt_spr_faktor.spt_spr_faktor_id')
            ->Join('spt_scale', 'spt_q.spt_q_type', '=', 'spt_scale.spt_scale_id')
            ->where(['spt_q.spt_q_id_var' => $type, 'spt_q.spt_q_id_txt' => $id])
            ->where(['spt_spr_faktor.spt_spr_faktor_status' =>'1', 'spt_scale.spt_scale_status' => '1'])
            ->take(1)
            ->get();
        $dataro = $data->get('0');
        if (is_null($dataro)) {
            $error_new = " нет данных";
        } else {
            $output['scale'] = $dataro->spt_q_type;
            $output['scale_name'] = $dataro->spt_scale_name;
            $output['faktor'] = $dataro->spt_q_faktor;
            $output['faktor_name'] = $dataro->spt_spr_faktor_name;
        }
        $output['error'] = $error_new;
        return json_encode($output);
    }
    public static function getStan($id, $sex, $type, $val)
    {
        $error_new = "";
        $data_s = DB::table('spt_stan')
            //->where(['spt_stan.spt_stan_test_type' => $type, 'spt_stan.spt_stan_scale' => $id,'spt_stan.spt_stan_sex' => $sex],['spt_stan.spt_stan_low', '<=', $val], ['spt_stan.spt_stan_hi', '>=', $val], ['spt_stan.spt_stan_status', '=', 1])
          //  ->where(['spt_stan_test_type','=', $type], ['spt_stan_scale' ,'=', $id],['spt_stan_sex','=', $sex],['spt_stan_low', '<', $val], ['spt_stan_hi', '>', $val], ['spt_stan_status', '=', 1])
            ->where('spt_stan_test_type','=', $type)
            ->where('spt_stan_scale' ,'=', $id)
            ->where('spt_stan_sex','=', $sex)
            ->where('spt_stan_low', '<=', $val)
            ->where('spt_stan_hi', '>=', $val)
            ->where('spt_stan_status', '=', 1)
            ->take(1)
            ->get();
        $data_st = $data_s->get(0);
        if (is_null($data_st)) {
            $error_new = " нет данных";
            $output_s['stan']  = 0;
        } else {
            $output_s['stan'] = $data_st->spt_stan_name;
        //    $output['stan_id'] = $data_s->spt_stan_id;
        }
        $output_s['error'] = $error_new;
        return json_encode($output_s);
    }

public static function getStanTxt($scale, $stan)
         {
             $error_new = "";
             $data_stt = DB::table('spt_spr_stan_txt')
                 ->where('spt_spr_stan_txt_scale_id','=', $scale)
                 ->where('spt_spr_stan_txt_min' ,'<=', $stan)
                 ->where('spt_spr_stan_txt_max' ,'>=', $stan)
                 ->where('spt_spr_stan_txt_status', '=', 1)
                 ->first();
                 //->take(1)
                 //->get();
            // $data_stt = $data_st->get(0);
             if (is_null($data_stt)) {
                 $error_new = " нет данных";
                 $output_st['stan_txt']  = "Нет описания";// - шкала: ".$scale."стэн: ".$stan;
             } else {
                 $output_st['stan_txt'] = $data_stt->spt_spr_stan_txt_rez_txt;

             }
             $output_st['error'] = $error_new;
             return json_encode($output_st);

         }

    public static function getIRPrez($sex, $type, $val)
    {
        $error_new = "";
        $data_i = DB::table('spt_irp_norm')
            ->where('spt_irp_norm_type','=', $type)
            ->where('spt_irp_norm_sex','=', $sex)
            ->where('spt_irp_norm_status', '=', 1)
            ->take(1)
            ->get();
        $data_ir = $data_i->get(0);
        if (is_null($data_ir)) {
            $error_new = " нет данных";
            $output_i['irp_rez']  = 0;
        } else {
            $output_i['spt_irp_norm_hi'] = $data_ir->spt_irp_norm_hi;
            $output_i['spt_irp_norm_low'] = $data_ir->spt_irp_norm_low;
            $output_i['spt_irp_norm_id'] = $data_ir->spt_irp_norm_id;
            //трактовка

           if ($val< $data_ir->spt_irp_norm_low)
           {
               $output_i['spt_irp_norm_rez'] = 'Меньше нормы';
               $output_i['spt_irp_norm_rez_id'] = 1;
           }
            if ($val> $data_ir->spt_irp_norm_hi)
            {
                $output_i['spt_irp_norm_rez'] = 'Больше нормы';
                $output_i['spt_irp_norm_rez_id'] = 3;
            }
            if ($val<= $data_ir->spt_irp_norm_hi and $val>= $data_ir->spt_irp_norm_low )
            {
                $output_i['spt_irp_norm_rez'] = 'Норма';
                $output_i['spt_irp_norm_rez_id'] = 2;
            }

        }



        $output_i['error'] = $error_new;
        return json_encode($output_i);
    }

    public static function getKVERIPOrez($sex, $type, $val)
    {
        $error_new = "";
        $data_k = DB::table('spt_kveripo_norm')
            ->where('spt_kveripo_norm_type','=', $type)
            ->where('spt_kveripo_norm_sex','=', $sex)
            ->where('spt_kveripo_norm_status', '=', 1)
            ->take(1)
            ->get();
        $data_kv = $data_k->get(0);
        if (is_null($data_kv)) {
            $error_new = " нет данных";
            $output_k['kveripo_rez']  = 0;
        } else {
            $output_k['spt_kveripo_norm_hi'] = $data_kv->spt_kveripo_norm_hi;
            $output_k['spt_kveripo_norm_low'] = $data_kv->spt_kveripo_norm_low;
            $output_k['spt_kveripo_norm_id'] = $data_kv->spt_kveripo_norm_id;
            //трактовка

            if ($val< $data_kv->spt_kveripo_norm_low)
            {
                $output_k['spt_kveripo_norm_rez'] = 'Меньше нормы';
                $output_k['spt_kveripo_norm_rez_id'] = 1;
            }
            if ($val> $data_kv->spt_kveripo_norm_hi and $val<=1)
            {
                $output_k['spt_kveripo_norm_rez'] = 'Больше нормы, но не более 1';
                $output_k['spt_kveripo_norm_rez_id'] = 3;
            }
            if ($val<= $data_kv->spt_kveripo_norm_hi and $val>= $data_kv->spt_kveripo_norm_low )
            {
                $output_k['spt_kveripo_norm_rez'] = 'Норма';
                $output_k['spt_kveripo_norm_rez_id'] = 2;
            }
            if ($val>1)
            {
                $output_k['spt_kveripo_norm_rez'] = 'Более 1';
                $output_k['spt_kveripo_norm_rez_id'] = 4;
            }

        }

        $output_k['error'] = $error_new;
        return json_encode($output_k);
    }

    public static function getIKrez($irp_id, $kveripo_id)
    {
        $error_new = "";
        $data_v = DB::table('spt_spr_irp')
            ->where('spt_spr_irp_rez_norm','=', $irp_id)
            ->where('spt_spr_irp_rez_kveripo','=', $kveripo_id)
            ->where('spt_spr_irp_status', '=', 1)
            ->take(1)
            ->get();
        $data_vi = $data_v->get(0);
        if (is_null($data_vi)) {
            $error_new = " нет данных";
            $output_v['ik_rez']  = 0;
        } else {
            $output_v['group'] = $data_vi->spt_spr_irp_group_num;
            $output_v['prob'] = $data_vi->spt_spr_irp_probability;
            $output_v['txt'] = $data_vi->spt_spr_irp_txt;
            $output_v['rez'] = $data_vi->spt_spr_irp_rez;

        }

        $output_v['error'] = $error_new;
        return json_encode($output_v);
    }
    public static function getCorrect2($type,$sex, $lie)
    {
        $output['kt'] = 1;
        $output['kt_on'] = 0;
        $error_new = "";
        $msg_new = "";
        if ($type != 1 and $type != 2 and $type != 3){
            $error_new .= " нет данных типа теста";
            $output['kt'] = 0;
            goto stop_exit;
        }
        if ($sex != 1 and $sex != 2 ){
            $error_new .= " нет данных пола";
            $output['kt'] = 0;
            goto stop_exit;
        }
        if (is_null($lie)){
            $error_new .= " нет данных Шкалы лжи";
            $output['kt'] = 0;
            goto stop_exit;
        }
       /* $n1m =68;
        $n1d=73;
        $n2m =60;
        $n2d=64;
        $n3m =60;
        $n3d=64;*/
        if ( $type == 1 )
        {
            if ( $sex == 1 and $lie > 68)
            {
                $output['kt'] = 0.50;
                $output['kt_on'] = 1;
            }
            if ( $sex == 2 and $lie > 73)
            {
                $output['kt'] = 0.52;
                $output['kt_on'] = 1;
            }

        }
        if ( $type == 2 )
        {
            if ( $sex == 1 and $lie > 60)
            {
                $output['kt'] = 0.50;
                $output['kt_on'] = 1;
            }
            if ( $sex == 2 and $lie > 64)
            {
                $output['kt'] = 0.50;
                $output['kt_on'] = 1;
            }

        }
        if ( $type == 3 )
        {
            if ( $sex == 1 and $lie > 60)
            {
                $output['kt'] = 0.50;
                $output['kt_on'] = 1;
            }
            if ( $sex == 2 and $lie > 64)
            {
                $output['kt'] = 0.50;
                $output['kt_on'] = 1;
            }

        }
        stop_exit:

        $output['error'] = $error_new;
        $output['message'] = $msg_new;
        return json_encode($output);
    }
    public static function getCorrect($type,$sex, $lie)
    {
        $output['kt'] = 1;
        $output['kt_on'] = 0;
        $error_new = "";
        $msg_new = "";
        if ($type != 1 and $type != 2 and $type != 3){
            $error_new .= " нет данных типа теста";
            $output['kt'] = 0;
            goto stop_exit;
        }
        if ($sex != 1 and $sex != 2 ){
            $error_new .= " нет данных пола";
            $output['kt'] = 0;
            goto stop_exit;
        }
        if (is_null($lie)){
            $error_new .= " нет данных Шкалы лжи";
            $output['kt'] = 0;
            goto stop_exit;
        }

        if ( $type == 1 )
        {
            if ( $lie > 65 )
            {
                $msg_new .=  "Шкала лжи более 65 - корректировка !";
                if ( $sex == 1)
                {
                    $output['kt'] = 0.50;
                    $output['kt_on'] = 1;
                }
                if ( $sex == 2)
                {
                    $output['kt'] = 0.52;
                    $output['kt_on'] = 1;
                }
            }
        }
        if ( $type == 2 )
        {
            if ( $lie > 58 )
            {
                $msg_new .=  "Шкала лжи более 58 - корректировка !";
                if ( $sex == 1)
                {
                    $output['kt'] = 0.50;
                    $output['kt_on'] = 1;
                }
                if ( $sex == 2)
                {
                    $output['kt'] = 0.50;
                    $output['kt_on'] = 1;
                }
            }
        }
        if ( $type == 3 )
        {
            if ( $lie > 80 )
            {
                $msg_new .=  "Шкала лжи более 80 - корректировка !";
                if ( $sex == 1)
                {
                    $output['kt'] = 0.50;
                    $output['kt_on'] = 1;
                }
                if ( $sex == 2)
                {
                    $output['kt'] = 0.50;
                    $output['kt_on'] = 1;
                }
            }
        }
        stop_exit:

        $output['error'] = $error_new;
        $output['message'] = $msg_new;
        return json_encode($output);
    }
    public static function getRezDecoded($id)
    {
        /*
         *Исключение из подсчета данных по шкале "Принятие родителей" при включенном признаке s/o.
         * 9 шкала -  В результатах выводим как 0 баллов с отметкой о признаке s/o
         * */
        $decode =   array();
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
        $decode_f =   array();
        $decode_f[1]['sum'] = 0;
        $decode_f[2]['sum'] = 0;
        $decode_f[3]['sum'] = 0;
        $rez = spt_rezult::find($id);
        $jrez = $rez->spt_rezult_array_finish;
        $trez = $rez->spt_rezult_type;
        $srez = $rez->spt_rezult_sex;
        $area = json_decode($jrez, true);

        foreach ($area['results'] as $i => $v) {
            echo $v['id'] . ' / ';
            echo $v['value'] . ' / фактор: ';
            $faktor = json_decode(DecodeController::getAttrQ($v['id'], $trez))->faktor;
            echo $faktor . ' / ';
            $scale = json_decode(DecodeController::getAttrQ($v['id'], $trez))->scale;
            echo '* шкала: '. $scale . '* / - ';
            $request_q = $decode[$scale]['sum']  ?? null;
            if ($request_q)
            {
                $decode[$scale]['sum'] = $decode[$scale]['sum'] + $v['value'];
            }
            else
            {
                $decode[$scale]['sum'] =  $v['value'];
            }

            $request_f = $decode_f[$faktor]['sum']  ?? null;
            if ($request_f)
            {
                $decode_f[$faktor]['sum'] = $decode_f[$faktor]['sum'] + $v['value'];
            }
            else
            {
               $decode_f[$faktor]['sum'] = $v['value'];
            }


            echo $decode[$scale]['sum'] . "По фактору: " . $decode_f[$faktor]['sum'].'<br/>';

        }
        $npp = 1;

      //  dump($decode);

        echo "Суммы по шкалам". '<br/>';
        foreach ($decode as $key => $r)
        {
        $request_t = $r['sum']  ?? null;
       if ($request_t)
        {
            echo $key.' * '.$r['sum'].' + '.$npp;//. '<br/>';
/*
 * СТЭНЫ
 *
 * */
 echo 'СТЭН: '. json_decode(DecodeController::getStan($key, $srez, $trez, $r['sum']))->stan. '<br/>';


        } else
       {
           echo $npp . ' нет шкалы /'. '<br/>';
       }
       $npp = $npp+1;
        }
        $nppf = 1;

        //  dump($decode_f);

        echo "Суммы по факторам". '<br/>';
        foreach ($decode_f as $keyf => $f)
        {

            $request_f = $f['sum']  ?? null;
            if ($request_f)
            {
                echo $keyf." * ".$f['sum']." + ".$nppf. '<br/>';

            } else
            {
                echo $nppf . ' нет ключа /';
            }
            $nppf = $nppf+1;
        }
/*
шкала лжи - из факторов защиты коррекция
нормы по шкале ЛЖИ (в случае превышения «Сумму ФР» умножаем на коэфициент)
 */

echo "шкала лжи - из факторов защиты коррекция - ". $decode_f[3]['sum']. ' - КТ: ';

$correct_kt = json_decode(DecodeController::getCorrect($trez,$srez, $decode[17]['sum']))->kt;
if ( $correct_kt == 0)
{
echo  json_decode(DecodeController::getCorrect($trez,$srez, $decode[17]['sum']))->error. '<br/>';
}
echo  json_decode(DecodeController::getCorrect($trez,$srez, $decode[17]['sum']))->message. " - ".$correct_kt.'<br/>';

   /*
    * ФР - сумма
    * */
       // echo "ФР - сумма ".  $decode_f[1]['sum']. '<br/>';
        $fr_sum  = $decode_f[1]['sum'];
        $fr_sum_k  = $decode_f[1]['sum'] * $correct_kt;
        echo "ФР - сумма ".   $fr_sum . '<br/>';
        echo "ФР - сумма с коррекцией ".   $fr_sum_k . '<br/>';
        /*
   * ФЗ - сумма
   * */
        $fz_sum = $decode_f[2]['sum'];
        echo "ФЗ - сумма ".  $decode_f[2]['sum']. '<br/>';
        /*
         КВЕРИПО
         */
        $kveripo = $fr_sum_k / $fz_sum;
        echo "КВЕРИПО ".  $kveripo . '<br/>';
        echo "Нижняя граница нормы ". json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo ))->spt_kveripo_norm_low. '<br/>';
        echo "Верхняя граница нормы ". json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo ))->spt_kveripo_norm_hi. '<br/>';

        echo "Трактовка ". json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo ))->spt_kveripo_norm_rez. '<br/>';
        $kveripo_id =json_decode(DecodeController::getKVERIPOrez($srez, $trez, $kveripo ))->spt_kveripo_norm_rez_id;
            /*
            ИРП
            */
        $irp = 100* $fr_sum_k / ($fr_sum + $fz_sum);
        echo "ИРП ".  $irp . '<br/>';

        echo "Нижняя граница нормы ". json_decode(DecodeController::getIRPrez($srez, $trez, $irp ))->spt_irp_norm_low. '<br/>';
        echo "Верхняя граница нормы ". json_decode(DecodeController::getIRPrez($srez, $trez, $irp ))->spt_irp_norm_hi. '<br/>';

        echo "Трактовка ". json_decode(DecodeController::getIRPrez($srez, $trez, $irp ))->spt_irp_norm_rez. '<br/>';
        $irp_id = json_decode(DecodeController::getIRPrez($srez, $trez, $irp ))->spt_irp_norm_rez_id;

        echo "Общая Трактовка результата ".'<br/>';
        echo "Вероятность ". json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->prob. '<br/>';
        echo "Текст ". json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->txt. '<br/>';
        echo "Группа ". json_decode(DecodeController::getIKrez($irp_id, $kveripo_id))->group. '<br/>';


   }

    public function getRezDecodedArray(Request $request)//($kod)
    {
        if (!is_null(auth()->user()->spt_user_id)) {

            if (!is_null($request->kod)) {
                $kod = $request->kod;
                $to = 0;
                return DecodeController::getRezDecodedArrayF($kod, $to);
            } else {
                $output['ERROR'] = "Запуск без параметра kod_";
                return json_encode($output);

            }
        }
        else {
            $output['ERROR']="Запуск без авторизации";
            return json_encode($output);

        }
    }

    public function getRezDecodedArrayBlade(Request $request)//($kod)
    {
        if (!is_null(auth()->user()->spt_user_id)) {

            if (!is_null($request->kod)) {
                $kod = $request->kod;
                $to = 0;
                $data = json_decode(DecodeController::getRezDecodedArrayF($kod, $to)); 
                return view('exports.personalresult', compact('data') );
            } else {
                $output['ERROR'] = "Запуск без параметра kod_";
                return json_encode($output);
            }
        }
        else {
            $output['ERROR']="Запуск без авторизации";
            return json_encode($output);
        }
    }



        public static function getRezDecodedArrayF($kod,$tot,$id_rezw = 0)
    {
        $to=$tot;
        $id_rez=$id_rezw;
        //$u_oo ="";
        $mrsd=0;
        $year=0;
        $okrug=0;
        $offer =0;
        $oo_adres = 0;
        if (!is_null(auth()->user()->spt_user_id)) {
            $uid = auth()->user()->spt_user_id;
            $u_oo =  get_user_oo($uid);
       $admin =  get_user_admin($uid);

            $output['tst_u_oo'] = $u_oo;



       //код/оо
      // if (!is_null($request->kod) ) {
            if (!is_null($kod) ) {
                //$kod = $request->kod;
                $output['tst_acc'] = get_user_kod_access($u_oo, $kod);
           $output['tst_admin'] =  get_user_admin($uid);
                $output['tst_kod'] = $kod;
           if ((get_user_kod_access($u_oo, $kod) ==1) or ($admin ==1)){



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
                   $oo_id = $klass->spt_klass_oo_bd_id;

                   $output['sex']=$rez->spt_rezult_sex;
                   $output['type']=$rez->spt_rezult_type;
                   $output['oo_adres']=$klass->spt_klass_oo_bd_id_adr_name;
                   $output['klass_id']=$klass_id;
                   $output['klass_name']=$klass->spt_klass_num." ".$klass->spt_klass_liter;
                   $output['oo_name']=$klass->msk_oo_name;
                   $output['year_name']=$klass->spt_year_name;
                   $output['kodt']= $kodt ;
               }


                $jrez = $rez->spt_rezult_array_finish;
                $trez = $rez->spt_rezult_type;
                $srez = $rez->spt_rezult_sex;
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


        }else {
               $output['error'] = '5';
               $output['error_txt'] = 'У Вас отсутствует доступ к результату';
           }
       } else {
           $output['error'] = '1';
           $output['error_txt'] = 'Нет кода';
       }

        } else {
            $output['error'] = '3';
            $output['error_txt'] = 'Не авторизован';
        }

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
			$DecodeRez->spt_rezult_decode_oo = $oo_id;//$output['tst_u_oo'];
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
    public static function getRez500($start)
    {
        $rep = new Collection;
        $types = [1,2,3];

        ini_set("memory_limit", "10512M");
        ini_set("default_socket_timeout", 10000);
        if($start==1) {
            $id_i = 1;
            foreach ($types as $t) {
                $datar = spt_rezult_decode::SELECT('spt_rezult_decode_kod as kod')
                    ->where('spt_rezult_decode_status', '=', '1')
                    ->where('spt_rezult_decode_type', '=', $t)
                    ->where('spt_rezult_decode_year', '=', get_year_now())
                    ->take(500)->get();

                foreach ($datar as $data) {

                    $to = 0;
                    $kod = $data['kod'];
                    $datak = [];
                    $datak = DecodeController::getRezDecodedArrayF2($kod, $to);
                    $F1 = $kod;
                    $F2 = $datak['decode']['common_rezult_prob'];
                    $F3 = $datak['decode']['common_rezult_txt'];
                    $F4 = $datak['decode']['irp_rezult'];
                    $F5 = $datak['type'];
                    $F6 = $datak['klass_name'];
                    $F7 = $datak['oo_name'];
                    $F8 = $datak['sex'];
                    $F9 = $datak['decode']['1']['scale_name_full'] ?? null;
                    $F10 = $datak['decode']['1']['sum'] ?? null;
                    $F11 = $datak['decode']['1']['stan_rez_txt'] ?? null;
                    $F12 = $datak['decode']['1']['stan'] ?? null;
                    $F13 = $datak['decode']['2']['scale_name_full'] ?? null;
                    $F14 = $datak['decode']['2']['sum'] ?? null;
                    $F15 = $datak['decode']['2']['stan_rez_txt'] ?? null;
                    $F16 = $datak['decode']['2']['stan'] ?? null;
                    $F17 = $datak['decode']['3']['scale_name_full'] ?? null;
                    $F18 = $datak['decode']['3']['sum'] ?? null;
                    $F19 = $datak['decode']['3']['stan_rez_txt'] ?? null;
                    $F20 = $datak['decode']['3']['stan'] ?? null;
                    $F21 = $datak['decode']['4']['scale_name_full'] ?? null;
                    $F22 = $datak['decode']['4']['sum'] ?? null;
                    $F23 = $datak['decode']['4']['stan_rez_txt'] ?? null;
                    $F24 = $datak['decode']['4']['stan'] ?? null;
                    $F25 = $datak['decode']['5']['scale_name_full'] ?? null;
                    $F26 = $datak['decode']['5']['sum'] ?? null;
                    $F27 = $datak['decode']['5']['stan_rez_txt'] ?? null;
                    $F28 = $datak['decode']['5']['stan'] ?? null;
                    $F29 = $datak['decode']['6']['scale_name_full'] ?? null;
                    $F30 = $datak['decode']['6']['sum'] ?? null;
                    $F31 = $datak['decode']['6']['stan_rez_txt'] ?? null;
                    $F32 = $datak['decode']['6']['stan'] ?? null;
                    $F33 = $datak['decode']['7']['scale_name_full'] ?? null;
                    $F34 = $datak['decode']['7']['sum'] ?? null;
                    $F35 = $datak['decode']['7']['stan_rez_txt'] ?? null;
                    $F36 = $datak['decode']['7']['stan'] ?? null;
                    $F37 = $datak['decode']['8']['scale_name_full'] ?? null;
                    $F38 = $datak['decode']['8']['sum'] ?? null;
                    $F39 = $datak['decode']['8']['stan_rez_txt'] ?? null;
                    $F40 = $datak['decode']['8']['stan'] ?? null;
                    $F41 = $datak['decode']['9']['scale_name_full'] ?? null;
                    $F42 = $datak['decode']['9']['sum'] ?? null;
                    $F43 = $datak['decode']['9']['stan_rez_txt'] ?? null;
                    $F44 = $datak['decode']['9']['stan'] ?? null;
                    $F45 = $datak['decode']['10']['scale_name_full'] ?? null;
                    $F46 = $datak['decode']['10']['sum'] ?? null;
                    $F47 = $datak['decode']['10']['stan_rez_txt'] ?? null;
                    $F48 = $datak['decode']['10']['stan'] ?? null;
                    $F49 = $datak['decode']['11']['scale_name_full'] ?? null;
                    $F50 = $datak['decode']['11']['sum'] ?? null;
                    $F51 = $datak['decode']['11']['stan_rez_txt'] ?? null;
                    $F52 = $datak['decode']['11']['stan'] ?? null;
                    $F53 = $datak['decode']['12']['scale_name_full'] ?? null;
                    $F54 = $datak['decode']['12']['sum'] ?? null;
                    $F55 = $datak['decode']['12']['stan_rez_txt'] ?? null;
                    $F56 = $datak['decode']['12']['stan'] ?? null;
                    $F57 = $datak['decode']['13']['scale_name_full'] ?? null;
                    $F58 = $datak['decode']['13']['sum'] ?? null;
                    $F59 = $datak['decode']['13']['stan_rez_txt'] ?? null;
                    $F60 = $datak['decode']['13']['stan'] ?? null;
                    $F61 = $datak['decode']['14']['scale_name_full'] ?? null;
                    $F62 = $datak['decode']['14']['sum'] ?? null;
                    $F63 = $datak['decode']['14']['stan_rez_txt'] ?? null;
                    $F64 = $datak['decode']['14']['stan'] ?? null;
                    $F65 = $datak['decode']['15']['scale_name_full'] ?? null;
                    $F66 = $datak['decode']['15']['sum'] ?? null;
                    $F67 = $datak['decode']['15']['stan_rez_txt'] ?? null;
                    $F68 = $datak['decode']['15']['stan'] ?? null;
                    $F69 = $datak['decode']['16']['scale_name_full'] ?? null;
                    $F70 = $datak['decode']['16']['sum'] ?? null;
                    $F71 = $datak['decode']['16']['stan_rez_txt'] ?? null;
                    $F72 = $datak['decode']['16']['stan'] ?? null;
                    $F73 = "";
                    $F74 = "";
                    $F75 = "";
                    $SPT_REPORTS = new spt_reports_500;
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
                    $SPT_REPORTS->F35 = $F35;
                    $SPT_REPORTS->F36 = $F36;
                    $SPT_REPORTS->F37 = $F37;
                    $SPT_REPORTS->F38 = $F38;
                    $SPT_REPORTS->F39 = $F39;
                    $SPT_REPORTS->F40 = $F40;
                    $SPT_REPORTS->F41 = $F41;
                    $SPT_REPORTS->F42 = $F42;
                    $SPT_REPORTS->F43 = $F43;
                    $SPT_REPORTS->F44 = $F44;
                    $SPT_REPORTS->F45 = $F45;
                    $SPT_REPORTS->F46 = $F46;
                    $SPT_REPORTS->F47 = $F47;
                    $SPT_REPORTS->F48 = $F48;
                    $SPT_REPORTS->F49 = $F49;
                    $SPT_REPORTS->F50 = $F50;
                    $SPT_REPORTS->F51 = $F51;
                    $SPT_REPORTS->F52 = $F52;
                    $SPT_REPORTS->F53 = $F53;
                    $SPT_REPORTS->F54 = $F54;
                    $SPT_REPORTS->F55 = $F55;
                    $SPT_REPORTS->F56 = $F56;
                    $SPT_REPORTS->F57 = $F57;
                    $SPT_REPORTS->F58 = $F58;
                    $SPT_REPORTS->F59 = $F59;
                    $SPT_REPORTS->F60 = $F60;
                    $SPT_REPORTS->F61 = $F61;
                    $SPT_REPORTS->F62 = $F62;
                    $SPT_REPORTS->F63 = $F63;
                    $SPT_REPORTS->F64 = $F64;
                    $SPT_REPORTS->F65 = $F65;
                    $SPT_REPORTS->F66 = $F66;
                    $SPT_REPORTS->F67 = $F67;
                    $SPT_REPORTS->F68 = $F68;
                    $SPT_REPORTS->F69 = $F69;
                    $SPT_REPORTS->F70 = $F70;
                    $SPT_REPORTS->F71 = $F71;
                    $SPT_REPORTS->F72 = $F72;
                    $SPT_REPORTS->F73 = $F73;
                    $SPT_REPORTS->F74 = $F74;
                    $SPT_REPORTS->F75 = $F75;

                    $SPT_REPORTS->save();

                    $id_i = $id_i + 1;
                }
            }
            $output['rez'] =$id_i-1;
    } else {
            $output['rez'] ="Без параметра";
        }
        return json_encode($output);
        }

    public static function getRezDecodedArrayF2($kod,$tot,$id_rezw = 0)
    {
        $to=$tot;
        $id_rez=$id_rezw;
        //$u_oo ="";
        $mrsd=0;
        $year=0;
        $okrug=0;
        $offer =0;
        $oo_adres = 0;
      //  if (!is_null(auth()->user()->spt_user_id)) {
      //      $uid = auth()->user()->spt_user_id;
       //     $u_oo =  get_user_oo($uid);
            $admin = 1;// get_user_admin($uid);

            $output['tst_u_oo'] = 0;//$u_oo;



            //код/оо
            // if (!is_null($request->kod) ) {
            if (!is_null($kod) ) {
                //$kod = $request->kod;
                //$output['tst_acc'] = get_user_kod_access($u_oo, $kod);
                $output['tst_admin'] = 1;// get_user_admin($uid);
                $output['tst_kod'] = $kod;
                if ($admin ==1){



                    $decode = array();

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
                            $oo_id = $klass->spt_klass_oo_bd_id;

                            $output['sex']=$rez->spt_rezult_sex;
                            $output['type']=$rez->spt_rezult_type;
                            $output['oo_adres']=$klass->spt_klass_oo_bd_id_adr_name;
                            $output['klass_id']=$klass_id;
                            $output['klass_name']=$klass->spt_klass_num." ".$klass->spt_klass_liter;
                            $output['oo_name']=$klass->msk_oo_name;
                            $output['year_name']=$klass->spt_year_name;
                            $output['kodt']= $kodt ;
                        }


                        $jrez = $rez->spt_rezult_array_finish;
                        $trez = $rez->spt_rezult_type;
                        $srez = $rez->spt_rezult_sex;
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


                }else {
                    $output['error'] = '5';
                    $output['error_txt'] = 'У Вас отсутствует доступ к результату';
                }
            } else {
                $output['error'] = '1';
                $output['error_txt'] = 'Нет кода';
            }



        $output['r'] = 1;
        return $output;
    }
}
