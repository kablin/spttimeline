<?php

namespace App\Http\Controllers;


use App\Models\msk_oo_adress_extra;
use App\Models\spt_klass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\spt_users_oo;
use App\Models\Msk_oo;


use SoapClient;
class OOController extends Controller
{
    public function UpdateSprOO(Request $request)
    {

        $OO = msk_oo::find($request->input('msk_oo_id'));
        $OO->msk_oo_name = $request->input('msk_oo_name');
        $OO->msk_oo_comment = $request->input('msk_oo_comment');
        $OO->msk_oo_block = $request->input('msk_oo_block');
        $OO->id_msk_okrug = $request->input('id_msk_okrug');
        $OO->id_mrsd_num = $request->input('id_mrsd_num');
        $OO->ekis_id = $request->input('ekis_id');
        $OO->msk_oo_phone = $request->input('msk_oo_phone');
        $OO->msk_oo_email = $request->input('msk_oo_email');
        $OO->msk_oo_adres = $request->input('msk_oo_adres');
        $OO->offer = $request->input('offer');
        $OO->update();
        $data['status'] = 'Данные ОО обновлены успешно';
        return json_encode($data);
    }
    public function getOOadrKlasses(Request $request)
    {
        $uid = auth()->user()->spt_user_id;
        $oo_bd_id =  get_user_oo($uid);
      $klassesadr = spt_klass::select('spt_klass_oo_bd_id_adr as id','spt_klass_oo_bd_id_adr_name as name')
          ->where('spt_klass_oo_bd_id','=', $oo_bd_id)
          ->distinct()
          ->orderby('spt_klass_oo_bd_id_adr_name')
          ->get();
        if (!is_null($klassesadr)) {
            $e_id = 0;
            $data = [];
            foreach ($klassesadr as $adr) {
                $dataadr['id'] = $adr->id;
                $dataadr['name'] = $adr->name;

                //классы
                $klasses = spt_klass::select('spt_klass_id as id','spt_klass_num as num','spt_klass_liter as liter','spt_klass_m_date1','spt_klass_m_date2')
                    ->where('spt_klass_oo_bd_id','=', $oo_bd_id)
                    ->where('spt_klass_oo_bd_id_adr','=', $adr->id)
                    ->where('spt_klass_m_pmo_acc', '1')//отметка о вхождении в список ПМО
                    ->where('spt_klass_block', '0')
                    ->where('spt_klass_status', '1')
                    ->distinct()
                    ->orderby('spt_klass_num')
                    ->orderby('spt_klass_liter')
                    ->get();
                $datakl = [];
                foreach ($klasses as $klass) {
                    $klassa['id'] = $klass->id;
                    $klassa['num'] = $klass->num. " ".$klass->liter;
                    $klassa['date1'] = $klass->spt_klass_m_date1;
                    $klassa['date2'] = $klass->spt_klass_m_date2;
                    //$klassa['liter'] = $klass->liter;
                    array_push($datakl, $klassa);

                }
                $dataadr['klasslist'] = $datakl;

                array_push($data, $dataadr);

            }
        }

        return json_encode($data);
    }
    public function getOOadr(Request $request)
    {
        $uid = auth()->user()->spt_user_id;
        $oo_bd_id =  get_user_oo($uid);
        //$oo_bd_id = $request->msk_oo_id;
        $msk_oo = msk_oo::where('msk_oo_id',$oo_bd_id )->first();
        $e_id = 0;
        $data = [];
        $data_ne = [];
        if (!is_null($msk_oo)) {
            $e_id = $msk_oo->ekis_id;
        }
        ini_set("default_socket_timeout", 10000);
        $client1 = new SoapClient( 'http://st.educom.ru/soap/serv.php?wsdl');

        $responsel = $client1->getCatalogItems(1, $e_id);

        $cadr=count($responsel['0']['bti']);
        //$body_new .= "Кол-во адресов: ".$cadr."<br>";

        if ($cadr>0){
            $ni= 1;
            foreach ($responsel['0']['bti'] as $array_adr) {
                $dataj['id'] = $array_adr['unique_address_id'];
                $dataj['name'] = $ni.". ".$array_adr['ADDRESS_ASUR'];


array_push($data,$dataj);
$ni++;
            }



            $data['error'] = '0'; //допустимый случай
            $data['txt_error'] = 'Найдены адреса в количестве'.$cadr;
        } else {
            $data['error'] = '1';
            $data['txt_error'] = 'Основные адреса не найдены';
        }
        $cadrd=count($responsel['0']['address_not_in_bti']);


        if ($cadrd>0) {

            foreach ($responsel['0']['address_not_in_bti'] as $array_adrd) {

                $datad['id'] = $array_adrd['unique_address_id'];
                $datad['name'] =  $ni.". ". $array_adrd['settlement'] . "," . $array_adrd['area'] . "," . $array_adrd['street'] . "," . $array_adrd['house'] . "," . $array_adrd['housing'] . "," . $array_adrd['building'] ;
                array_push($data,$datad);
               $ni++;
            }
            $data['txt_error'] .= ' Кол-во доп. адресов: ' . $cadrd;
        }

       //адреса вне  екис
        $data_ne = msk_oo_adress_extra::where('msk_oo_adress_extra_oo', $oo_bd_id)
            ->LEFTJOIN('msk_oo', 'msk_oo_adress_extra.msk_oo_adress_extra_oo', '=', 'msk_oo.msk_oo_id')
            ->where(['msk_oo_adress_extra_status'=> '1'])
            ->orderby('msk_oo_adress_extra_name')
            ->get();
        /*
        $datane = DB::table('msk_oo_adress_extra')
-
           ->LEFTJOIN('msk_oo', 'msk_oo_adress_extra.msk_oo_adress_extra_oo', '=', 'msk_oo.msk_oo_id')
           ->where(['msk_oo_adress_extra_status'=> '1'])
           ->orderby('msk_oo_adress_extra_name')
           ->get();
*/
        if ($data_ne->count()>0){
            foreach ($data_ne as $array_adrdn) {

                $dataf['id'] = $array_adrdn['msk_oo_adress_extra_id'];
                $dataf['name'] =  $ni.". ".$array_adrdn['msk_oo_adress_extra_name'];
                array_push($data, $dataf);
                $ni++;
            }
            $data['txt_error'] .= ' Кол-во адресов вне ЕКИС: ' . $data_ne->count();


}
        return json_encode($data);
    }
    public function getOOlist(Request $request)
    {
        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data = DB::table('msk_oo')
            ->select('msk_oo_name', 'msk_oo_id', 'msk_oo_block', 'msk_oo_adres','msk_oo_comment','ekis_id','offer','no_spt','pmo_acc','msk_oo_email','id_mrsd_num','id_msk_okrug','okrug_name as id_msk_okrug_txt','spt_spr_status_name as msk_oo_block_txt','mrsd_num as msk_oo_mrsd_txt' )
            ->Join('spt_spr_status', 'msk_oo.msk_oo_block', '=', 'spt_spr_status.spt_spr_status_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->where('msk_oo_block',1)
            ->orderby('msk_oo_id')->paginate($perPage,['*'],null,$currentPage);
            //->limit($perPage)->offset($currentPage*$perPage)->get();

        return json_encode($data);
    }

    public function getOOlistSpr(Request $request)
    {
        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $q= $request->get('q');
        $data = DB::table('msk_oo')
            ->select('msk_oo_name', 'msk_oo_id', 'msk_oo_block', 'msk_oo_adres','msk_oo_comment','ekis_id','offer','no_spt','pmo_acc','msk_oo_email','id_mrsd_num','id_msk_okrug','okrug_name as id_msk_okrug_txt','spt_spr_status_name as msk_oo_block_txt','mrsd_num as msk_oo_mrsd_txt','spt_check_status as no_spt_txt' )
            ->Join('spt_spr_status', 'msk_oo.msk_oo_block', '=', 'spt_spr_status.spt_spr_status_id')
            ->Join('spt_check_status', 'msk_oo.no_spt', '=', 'spt_check_status.spt_check_status_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->where('msk_oo_block',1);
        if (!is_null($q)) $data =$data ->where('msk_oo_name','ILIKE',"%{$q}%");
        $data=$data->orderby('msk_oo_id')
        ->paginate($perPage,['*'],null,$currentPage);
     //   ->limit($perPage)->offset($currentPage*$perPage)->get();

        return json_encode($data);
    }
    public function getSprOOList(Request $request)
    {
        $data = DB::table('msk_oo')
            ->select('msk_oo_name as name', 'msk_oo_id as id')
            ->where('msk_oo_block',1)
            ->orderby('msk_oo_name')
            ->get();
        return json_encode($data);
    }

    public function getSprOOAdrList(Request $request)
    {
        //$data = DB::table('msk_oo')
        $data = spt_klass::select('spt_klass_oo_bd_id_adr_name as name', 'spt_klass_oo_bd_id_adr as id')
            //->where('msk_oo_block',1)
            ->orderby('spt_klass_oo_bd_id_adr_name')
            ->distinct()
            ->get();
        return json_encode($data);
    }
    public function getSprOOUAdrList(Request $request)
    {
        //$data = DB::table('msk_oo')
        $uid = auth()->user()->spt_user_id;
        $oo_bd_id =  get_user_oo($uid);
        $data = spt_klass::select('spt_klass_oo_bd_id_adr_name as name', 'spt_klass_oo_bd_id_adr as id')
            //->where('msk_oo_block',1)
            ->where('spt_klass_oo_bd_id',$oo_bd_id)
            ->orderby('spt_klass_oo_bd_id_adr_name')
            ->distinct()
            ->get();
        return json_encode($data);
    }

    public function getOOuser(Request $request)
    {
        $userId = auth()->user()->spt_user_id;
        $spt_uo = spt_users_oo::where('spt_users_oo_uid',$userId )->where('spt_users_oo_status',1)->first();
        $user_oo = 0;
        if (!is_null($spt_uo)) {
            $user_oo = $spt_uo->spt_users_oo_bd_id;
        }
        $data['msk_oo_id'] = $user_oo;
        return json_encode($data);
    }

    public function updateOOuser(Request $request)
    {
        $USEROO = spt_users_oo::find($request->input('spt_users_oo_id'));
        $USEROO->spt_users_oo_uid = $request->input('spt_users_oo_uid');
        $USEROO->spt_users_oo_ekis = $request->input('spt_users_oo_ekis');
        $USEROO->spt_users_oo_status = $request->input('spt_users_oo_status');
        $USEROO->spt_users_oo_bd_id = $request->input('spt_users_oo_bd_id');
        $USEROO->update();
        $data['status'] = 'Доступ пользователя обновлен успешно';
        return json_encode($data);
    }

    public function storeOOuser(Request $request)
    {
        $USEROO = new spt_users_oo ; //::find($request->input('spt_users_oo_id'));
        $USEROO->spt_users_oo_uid = $request->input('spt_users_oo_uid');
      //  $USEROO->spt_users_oo_ekis = $request->input('spt_users_oo_ekis');
        $USEROO->spt_users_oo_status = $request->input('spt_users_oo_status');
        $USEROO->spt_users_oo_bd_id = $request->input('spt_users_oo_bd_id');
        $USEROO->save();
        $data['status'] = 'Доступ пользователя добавлен успешно';
        return json_encode($data);
    }
  //
    public function getUserOO(Request $request)
    {
        $q= $request->get('q');
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_users_oo')
            //->select('spt_user_id','srspt_users_type_name as name', 'spt_users_type_id as id', 'spt_users_type_status as status', 'spt_users_type_comment as comment', 'spt_users_type_posts as posts','spt_users_type_admin', 'spt_users_type_s1', 'spt_users_type_s2', 'spt_users_type_s3', 'spt_users_type_s4', 'spt_users_type_s5', 'spt_users_type_s6', 'spt_users_type_s7')
            ->select('spt_user_id','spt_users_oo_uid','spt_users.name as spt_users_oo_uid_txt', 'spt_users_oo_id','msk_oo_name as spt_users_oo_bd_id_txt', 'spt_users_oo_status', 'spt_spr_status_name as spt_users_oo_status_txt','ekis_id as spt_users_oo_ekis','spt_users_oo_bd_id' )
            ->leftJoin('spt_users', 'spt_users_oo.spt_users_oo_uid', '=', 'spt_users.spt_user_id')
            ->leftJoin('msk_oo', 'spt_users_oo.spt_users_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->leftJoin('spt_spr_status', 'spt_users_oo.spt_users_oo_status', '=', 'spt_spr_status.spt_spr_status_id');
             if (!is_null($q)) $data =$data ->where('name','ILIKE',"%{$q}%");
            $data =$data ->orderby('spt_users_oo_id')->paginate($perPage,['*'],null,$currentPage);
            //->limit($perPage)->offset($currentPage * $perPage)->get();
        return json_encode($data);
    }
  public function getOO(Request $request)
  {
    $body_new='';
     if (!is_null($request->main)) {
      $data = DB::table('spt_users_oo')
        ->Join('spt_users', 'spt_users_oo.spt_users_oo_uid', '=', 'spt_users.spt_user_id')
        ->Join('msk_oo', 'spt_users_oo.spt_users_oo_bd_id', '=', 'msk_oo.msk_oo_id')
        //->select('name','')
        ->where(['spt_users_oo.spt_users_oo_bd_id'=> $request->main])
        ->get();
      $body_new .= "Ответственный сотрудник ОО:<br>";
     // $querys=mysqli_query($link, "SELECT * FROM spt_users_oo left join spt_users on spt_users.spt_user_id = spt_users_oo.spt_users_oo_uid left join msk_oo on spt_users_oo.spt_users_oo_bd_id = msk_oo.msk_oo_id WHERE spt_users_oo.spt_users_oo_bd_id ='".$_POST['main']."'");

           if ($data->count()>0){
        $nps=1;

      //  while($datas = $data($item)){
          foreach($data as $party){
        //    $body_new .= $party->name;//getAttributes()['name'];

          $body_new .= $nps.". ";

          $body_new .= " ФИО: ".$party->spt_user_name."; ";

          $body_new .= " Должность: ".$party->spt_user_doljnost."; ";

          $body_new .= " Телефон: ".$party->spt_user_mobile."; ";

          $body_new .= " Почта: ".$party->spt_user_email.". ";

          $body_new .= "<br>";
        }

      }

      $body_new .= "<table><tbody><tr><td>";
      $datam = DB::table('msk_oo')
        ->Join('online_pars_oo_a', 'online_pars_oo_a.eo_id', '=', 'msk_oo.ekis_id')
        ->Join('mrsd_info', 'mrsd_info.mrsd_id', '=', 'msk_oo.id_mrsd_num')
        ->where(['msk_oo.msk_oo_id'=> $request->main])
        ->take(1)
        ->get();
    //  $queryc = mysqli_query($link, "SELECT * FROM msk_oo left join online_pars_oo_a on online_pars_oo_a.eo_id = msk_oo.ekis_id left join mrsd_info on mrsd_info.mrsd_id = msk_oo.id_mrsd_num WHERE msk_oo_id = '".$_POST['main']."' limit 1");

           $datau= $datam->get('0');//['spt_year_id'];

      $body_new .= "<div class='uk-overflow-container'>";
      $body_new .= $datau->eo_name;
      $body_new .= "<br>ОСНОВНЫЕ СВЕДЕНИЯ:";
      $body_new .= "<br><strong>ОКРУГ: </strong>". $datau->eo_district_name." ";
      $body_new .= "<strong>№ МРСД: </strong> ". $datau->mrsd_num." ";
      $body_new .= "<br><strong>Основной адрес: </strong>".$datau->get_eo_primary_address;
      $body_new .= "<br><strong>Руководитель: </strong>".$datau->xa_director." (должность - ".$datau->chief_position.") ";
      $body_new .= "<br>Телефон 1: ". $datau->xa_phone1."; ". $datau->xa_own_phone1;
      $body_new .= "<br>Телефон 2: ". $datau->xa_phone2."; ". $datau->xa_own_phone2;
      $body_new .= "<br>Телефон 3: ". $datau->xa_phone3."; ". $datau->xa_own_phone3;

      $datamr = DB::table('mrsd_info')
        ->Join('msk_oo', 'mrsd_info.mrsd_inf_opora', '=', 'msk_oo.msk_oo_id')
        ->where(['mrsd_info.mrsd_id'=> $datau->mrsd_id])
        ->select ('msk_oo_name','mrsd_inf_opora')
        ->take(1)
        ->get();
        $datar= $datamr->get('0');
        if (is_null($datar)) {
          $body_new .= " нет данных";
        }
        if ( is_null($datar)){$body_new .= " нет данных";} else {
          $body_new .= "<br><strong> Опорная школа: </strong>" . $datar->msk_oo_name . " (ID " . $datar->mrsd_inf_opora . ") ";
        }


     // $queryro=mysqli_query($link, "SELECT * FROM mrsd_info left join msk_oo on mrsd_info.mrsd_inf_resurs = msk_oo.msk_oo_id WHERE mrsd_info.mrsd_id ='".$datau['mrsd_id']."'LIMIT 1");
      //$dataro= mysqli_fetch_assoc($queryro);
      $datamrr = DB::table('mrsd_info')
        ->Join('msk_oo', 'mrsd_info.mrsd_inf_resurs', '=', 'msk_oo.msk_oo_id')
        ->where(['mrsd_info.mrsd_id'=> $datau->mrsd_id])
        ->select ('msk_oo_name','mrsd_inf_resurs')
        ->take(1)
        ->get();
      $dataro= $datamrr->get('0');
      if (is_null($dataro)) {
        $body_new .= " нет данных";
      }
      if ( is_null($dataro)){$body_new .= " нет данных";} else {
        $body_new .= "<br><strong> Ресурсная школа: </strong>" . $dataro->msk_oo_name . " (ID " . $dataro->mrsd_inf_resurs . ") ";
        //if ($dataro->msk_oo_name==''){$body_new .= " нет данных";}
      }
      $body_new .= "<br><strong>Подчинение: </strong>". $datau->eo_subordination_name;

      $body_new .= "</td><td>";
      $body_new .= "<strong>Комментарии: </strong>". $datau->xa_comments;
      $body_new .= "</td></tr><tr><td>";
      $body_new .= "<strong>Финансирование: </strong>".$datau->eo_organiz_legal;
      $body_new .= "</td><td>";

      $body_new .= "</td></tr><tr><td>";
      $body_new .= "<strong>ТИП ОО: </strong>".$datau->eo_type_new_name;
      $body_new .= "</td><td>";

      $body_new .= "EKIS ID: ".$datau->eo_id;
      $body_new .= "<br>Статус: ";
      if($datau->msk_oo_block=='1'){$body_new .= "Действует";}else{$body_new .= "Не действует";}
      $body_new .= "<br>Статус по системе ЕКИС: ";
      if($datau->xa_is_active=='1'){$body_new .= "Действует";}else{$body_new .= "Не действует";}


      $body_new .= "</td></tr></tbody></table>";


      $body_new.= '</div>';
    //  if ($_SESSION['am']=='1'){
         ini_set("default_socket_timeout", 10000);
        $client1 = new SoapClient( 'http://st.educom.ru/soap/serv.php?wsdl');
        $io = $datau->eo_id;

        $responsel = $client1->getCatalogItems(1, $io);

//var_dump($responsel);
//$response1 = $client->getEventsEoId($io);

        $cadr=count($responsel['0']['bti']);
        $body_new .= "Кол-во адресов: ".$cadr."<br>";

        if ($cadr>0){
          $ni= 1;
          foreach ($responsel['0']['bti'] as $array_adr) {

            $body_new .= $ni.". ".$array_adr['ADDRESS_ASUR']."<br>";;
            $ni++;

          }

        }
///-************************************

//$body_new .= var_dump($responsel);
    //  }

      $output['title']='Информация по ОО ID: '.$request->main;
      $output['body']=$body_new;
      return json_encode($output);
    } else {
      $output['title']='Информация по ОО  ID: '.$request->main;
      $output['body']='error: not eligible value $_POST[main]: '.$request->main;
      return json_encode($output);
    }
  }
}
