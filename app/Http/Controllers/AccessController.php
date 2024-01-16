<?php

namespace App\Http\Controllers;

use App\Models\spt_access;
use App\Models\spt_users_oo;
use App\Models\User;
use App\Models\spt_doljn;
use App\Models\spt_login;
use App\Notifications\GrandAccessNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewUserNotification;


class AccessController extends Controller
{

    public function generateCode($length=6) {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHI JKLMNOPRQSTUVWXYZ0123456789";
        $code = "";
        $clen = strlen($chars) - 1;
        while (strlen($code) < $length) {
            $code .= $chars[mt_rand(0,$clen)];
        }
        return $code;
    }
    public function generate_password($number)
    {
        $arr = array('a','b','c','d','e','f',
            'g','h','i','j','k','l',
            'm','n','o','p','r','s',
            't','u','v','x','y','z',
            'A','B','C','D','E','F',
            'G','H','I','J','K','L',
            'M','N','O','P','R','S',
            'T','U','V','X','Y','Z',
            '1','2','3','4','5','6',
            '7','8','9','0','.',',',
            '(',')','[',']','!','?',
            '&','^','%','@','*','$',
            '<','>','/','|','+','-',
            '{','}','`','~');
        // Генерируем пароль
        $pass = "";
        for($i = 0; $i < $number; $i++)
        {
            // Вычисляем случайный индекс массива
            $index = rand(0, count($arr) - 1);
            $pass .= $arr[$index];
        }
        return $pass;
    }
    /*
     * новая заявка
     * */
    public function storeNewRequest(Request $request) //Request $request): RedirectResponse
    {
        // Validate the request...
        // есть ли не обработанная заявка?
        $dataau = spt_access::where('spt_access_email','=', $request->email)
            ->where('spt_access_status','=', '1')
            ->first();

        if (is_null($dataau)) {


            //считать кол-во обращений по e-mail...
            $unic = "0";
            $z_access = new spt_access;
//       $sql = "INSERT INTO spt_access (spt_access_confirm, spt_access_unic, spt_access_status, spt_access_ip, spt_access_email, spt_access_name, spt_access_post, spt_access_date, spt_access_phone, spt_access_oo_id, spt_access_oo_not, spt_access_comment, spt_access_agreement".$file_app1.") VALUES
// ('0','".$_POST['unic']."','1','".$_SERVER["HTTP_X_REAL_IP"]."','".$_POST['email']."','".$_POST['name']."', '".$_POST['post']."', '".date('Y-m-d H:i:s')."', '".$_POST['phone']."','".$ooupd."', '".$_POST['no_oo_id']."','".$_POST['comment']."','".$agree."'".$file_app2.")";

            $z_access->spt_access_confirm = '0';
            $z_access->spt_access_unic = $unic;
            $z_access->spt_access_status = '1';
            $z_access->spt_access_ip = $request->ip();//$_SERVER["HTTP_X_REAL_IP"]
            $z_access->spt_access_email = $request->email;//+
            $z_access->spt_access_name = $request->name;//+
            $z_access->spt_access_post = $request->post;//+
            $z_access->spt_access_date = date('Y-m-d H:i:s');
            $z_access->spt_access_phone = $request->phone;//+
            $z_access->spt_access_oo_id = $request->oo_id;//+
            // $z_access->spt_access_oo_not = $request->no_oo_id;
            //  $z_access->spt_access_comment = $request->comment;
            $z_access->spt_access_agreement = $request->spt_access_agreement;//+
            //  $z_access->spt_access_file = $request->file_exist;
            //  $z_access->spt_access_file_name = $request->uploadfile_name;
            $z_access->save();

            Notification::route('mail', $request->email)->notify(new NewUserNotification($request->name));

            $data['status'] = 'Заявка успешно создана и будет рассмотрена в ближайшее время. По результатам вам будет отправлено письмо на почту указанную при регистрации';
        }else {
            $data['status'] = 'Ранее поданная заявка еще в обработке.Дождитесь рассмотрения.';
        }
        return json_encode($data);
        //return redirect('/spt-access');
    }

    public function getRequestList(Request $request)
    {

        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $q= $request->get('q');
     //   $data = DB::table('spt_access')
        $data = spt_access::select('spt_access_id', 'spt_access_name', 'spt_access_post','spt_doljn.spt_doljn_name as spt_access_post_txt', 'spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status','spt_spr_access_status_name as spt_access_status_txt','spt_access_confirm','msk_oo_name as spt_access_oo_id_txt','okrug_name',DB::raw('COALESCE(spt_access_oo_id,0) as spt_access_oo_id'),DB::raw('COALESCE(spt_access_user_id,0) as spt_access_user_id') ) // DB::raw('COALESCE(okrug_name, -) as okrug_name_txt')
            ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
            ->LEFTJOIN( 'msk_okrug',  'msk_oo.id_msk_okrug','msk_okrug.id_okrn')
            ->LEFTJOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
            ->LEFTJOIN('spt_doljn', 'spt_access.spt_access_post', '=', 'spt_doljn.spt_doljn_id');
           // ->where ('spt_access_id','!=', '')
               if (!is_null($q)) $data =$data ->where('spt_access_name','ILIKE',"%{$q}%")->orWhere('msk_oo_name','ILIKE',"%{$q}%")->orWhere('okrug_name','ILIKE',"%{$q}%");
           $data=$data ->orderby('spt_access_id','DESC')->paginate($perPage,['*'],null,$currentPage);
          //  ->limit($perPage)->offset($currentPage*$perPage)->get();

        return json_encode($data);

    }
    public function updateRequest(Request $request)
    {

        $Access = spt_access::find($request->input('spt_access_id'));
        $Access->spt_access_name = $request->input('spt_access_name');
        $Access->spt_access_comment = $request->input('spt_access_comment');
        $Access->spt_access_status = $request->input('spt_access_status');
        $Access->spt_access_post = $request->input('spt_access_post');
        $Access->spt_access_phone = $request->input('spt_access_phone');
        $Access->spt_access_oo_id = $request->input('spt_access_oo_id');
        $Access->spt_access_email = $request->input('spt_access_email');
        $Access->spt_access_oo_not = $request->input('spt_access_oo_not');
        $Access->update();
        $data['status'] = 'Заявка обновлена успешно';
        return json_encode($data);
    }

    public function getAccessRequest(Request $request)
    {

        //выдать доступ
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){

            $dataa = spt_access::select('xa_email','spt_access_ip','spt_doljn_access','spt_access_phone','spt_access_user_id','spt_access_agreement','spt_access_id','spt_access_name', 'spt_access_post', 'spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status','spt_spr_access_status_name as spt_access_status_txt','spt_access_confirm','spt_access_oo_id','msk_oo_name' )
                ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('online_pars_oo_a', 'msk_oo.ekis_id', '=', 'online_pars_oo_a.eo_id')
                ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
                ->JOIN('spt_doljn', 'spt_access.spt_access_post', '=', 'spt_doljn.spt_doljn_id')
                ->where ('spt_access_id','=', $a_id)
                ->where('actual', '=', '1')
            //;                $dataa-> where(function ($dataa)  {
//                    return $dataa->where('actual', '=', '1')
  //                      ->orWhere('offer', '=', '1');
             //   });
            ->first();

            $a1 = $dataa->spt_access_name;
            $a2 = $dataa->spt_access_email;
            $a3 = $dataa->spt_access_oo_id;
            $a4 = $dataa->spt_access_user_id;
            $a5 = $dataa->spt_access_status;
            $a6 = $dataa->spt_access_post;
            $a7 = $dataa->spt_access_phone;
            $a8 = $dataa->msk_oo_name;
            $a9 = $dataa->spt_access_comment;
            $a10 = $dataa->spt_access_ip;
            $a11 = $dataa->spt_access_agreement;
            $a13 = $dataa->xa_email;
            $a14 = $dataa->spt_doljn_access;


        $user_salt = mt_rand(100, 999);
        $user_hash= AccessController::generateCode(10);
        $user_reg_date = date('Y-m-d H:i:s');

        $password = AccessController::generate_password(8);
       // $e_pswd=$password ;
      //  $password = md5(md5($password).$user_salt);
        $login = htmlspecialchars($a2);

            // проверка наличия учетки
          //  $dataau = User::where('email','=', $a2)
             $dataau = User::where(DB::raw('lower(email)'), strtolower($a2))
             //whereRaw('LOWER(`email`) = ',[trim(strtolower($a2)).']);
            //    ->where('spt_users_status','=', '1')
                ->first();


            if (!is_null($dataau)){
                $data['ERROR'] = 'Пользователь с таким е-майл уже зарегистрирован.';

            } else {

                $date = date('Y-m-d H:i:s');
                $z_access = new User;
                $z_access->spt_user_doljnost = $a6;
                $z_access->spt_user_mobile = $a7;
                $z_access->spt_user_reg_date = $date;
                $z_access->spt_users_type = $a14;//'1';
                $z_access->name = $a1;
                $z_access->spt_user_login = $login;
                $z_access->spt_user_salt = $user_salt;
                $z_access->password = bcrypt($password);
                $z_access->email = $a2;
                $z_access->spt_user_comment = $a9;
                $z_access->spt_users_rass = '1';
                $z_access->spt_user_hash = $user_hash;
                $z_access->spt_oo_id = $a3;
                $z_access->spt_user_ip_reg = $a10;
                $z_access->save();
                $id_user = $z_access->spt_user_id;

                $Access3 = spt_access::find($a_id);
                $Access3->spt_access_status = '3';
                $Access3->spt_access_rez = '1';
                $Access3->spt_access_user_id = $id_user;
                $Access3->update();


                $Access4 = new spt_users_oo;
                $Access4->spt_users_oo_uid = $id_user;
                $Access4->spt_users_oo_status = '1';
                $Access4->spt_users_oo_bd_id = $a3;
                $Access4->save();
                $data['status'] = 'Добавлен пользователь, доступ к ОО';
                Notification::route('mail', $a2)->notify(new GrandAccessNotification($password));
                //отправить письмо с паролем на почту доступ предоставлен + пароль
                //infomail(1,$_POST['mainu'],$e_pswd);
                //if ($a13 !=''){		infomail(4,$_POST['mainu'],'0');} else {
                //  updateSweet('danger', 'Не отправляем оповещение в ОО', 'В ЕКИС нет адреса почты ОО в параметре XA_EMAIL');

            }
        }else{
            $data['ERROR'] = 'Не передан параметр';
        }
        return json_encode($data);
    }

    public function UpdAccessRequest(Request $request)
    {

        //восстановить доступ по заявке
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){

            $dataa = spt_access::select('xa_email','spt_access_ip','spt_doljn_access','spt_access_phone','spt_access_user_id','spt_access_agreement','spt_access_id','spt_access_name', 'spt_access_post', 'spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status','spt_spr_access_status_name as spt_access_status_txt','spt_access_confirm','spt_access_oo_id','msk_oo_name' )
                ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('online_pars_oo_a', 'msk_oo.ekis_id', '=', 'online_pars_oo_a.eo_id')
                ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
                ->JOIN('spt_doljn', 'spt_access.spt_access_post', '=', 'spt_doljn.spt_doljn_id')
                ->where ('spt_access_id','=', $a_id)
                ->where('actual', '=', '1')
                ->first();

            $a1 = $dataa->spt_access_name;
            $a2 = $dataa->spt_access_email;
            $a3 = $dataa->spt_access_oo_id;
            $a4 = $dataa->spt_access_user_id;
            $a5 = $dataa->spt_access_status;
            $a6 = $dataa->spt_access_post;
            $a7 = $dataa->spt_access_phone;
            $a8 = $dataa->msk_oo_name;
            $a9 = $dataa->spt_access_comment;
            $a10 = $dataa->spt_access_ip;
            $a11 = $dataa->spt_access_agreement;
            $a13 = $dataa->xa_email;
            $a14 = $dataa->spt_doljn_access;


            $user_salt = mt_rand(100, 999);
            $user_hash= AccessController::generateCode(10);
            $user_reg_date = date('Y-m-d H:i:s');

            $password = AccessController::generate_password(8);
            // $e_pswd=$password ;
            //  $password = md5(md5($password).$user_salt);
            $login = htmlspecialchars($a2);

            // проверка наличия учетки
        //    $dataau = User::where('email','=', $a2)
                 $dataau = User::where(DB::raw('lower(email)'), strtolower($a2))
                //    ->where('spt_users_status','=', '1')
                ->first();


            if (is_null($dataau)){
                $data['ERROR'] = 'Пользователя с таким е-майл нет.';

            } else {

                $date = date('Y-m-d H:i:s');
                //$z_access = new User;
                $dataau->spt_user_doljnost = $a6;
                $dataau->spt_user_mobile = $a7;
                $dataau->spt_user_reg_date = $date;
                $dataau->spt_users_type = $a14;//'1';
                $dataau->name = $a1;
                $dataau->spt_user_login = $login;
                $dataau->spt_user_salt = $user_salt;
                $dataau->password = bcrypt($password);
                $dataau->email = $a2;
                $dataau->spt_user_comment = $a9;
                $dataau->spt_users_rass = '1';
                $dataau->spt_user_hash = $user_hash;
                $dataau->spt_oo_id = $a3;
                $dataau->spt_user_ip_reg = $a10;
                $dataau->update();
                $id_user = $dataau->spt_user_id;

                $Access3 = spt_access::find($a_id);
                $Access3->spt_access_status = '3';
                $Access3->spt_access_rez = '1';
                $Access3->spt_access_user_id = $id_user;
                $Access3->update();


                $dataauo = spt_users_oo::where('spt_users_oo_uid','=',$id_user)
                  ->where ('spt_users_oo_status','=','1')
                    ->first();

// проверка наличия записи
                if (is_null($dataauo)){
                    //$data['ERROR'] = 'Пользователя с таким е-майл нет.';
                    $Access4 = new spt_users_oo;
                    $Access4->spt_users_oo_uid = $id_user;
                    $Access4->spt_users_oo_status = '1';
                    $Access4->spt_users_oo_bd_id = $a3;
                    $Access4->save();
                    $data['status'] = 'Добавлен пользователь, доступ к ОО';
                    Notification::route('mail', $a2)->notify(new GrandAccessNotification($password));
                } else {

                    $dataauo->spt_users_oo_uid = $id_user;
                    $dataauo->spt_users_oo_status = '1';
                    $dataauo->spt_users_oo_bd_id = $a3;
                    $dataauo->update();
                    $data['status'] = 'Добавлен доступ к ОО';
                    Notification::route('mail', $a2)->notify(new GrandAccessNotification($password));
                }
            }
        }else{
            $data['ERROR'] = 'Не передан параметр';
        }
        return json_encode($data);
    }

    public function nullAccessRequest(Request $request)
    {
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){
        //аннулировать доступ
        $dataa = spt_access::select('spt_access_id', 'spt_access_name', 'spt_access_email', 'spt_access_oo_id','spt_access_user_id' )
            ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
            ->LEFTJOIN('spt_users', 'spt_access.spt_access_user_id', '=', 'spt_users.spt_user_id')
            ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
            ->where ('spt_access_id','=', $a_id)
            ->first();

        $a1 = $dataa->spt_access_name;
        $a2 = $dataa->spt_access_email;
        $a3 = $dataa->spt_access_oo_id;
        $a4 = $dataa->spt_access_user_id;

        $Access1 = spt_access::where('spt_access_id', $a_id)->first();

        $Access1->spt_access_status = '4';
        $Access1->update();

        $data['status1'] = 'Доступ аннулирован';
            Notification::route('mail',  $a2)->notify(new NullUserNotification($a1));
        //отправить письмо с паролем на почту доступ аннулирован.
        //        infomail(2,$_POST['mainu'],'');


if (!is_null($a4)) {
    $Access =  User::where('spt_user_id',$a4 )->first();

            //$Access = spt_users::find($request->spt_access_id);  ->where(['deleted_at'=> null])
            $Access->spt_users_status = '2';
            $Access->spt_user_block = '1';
            $Access->update();
            $data['status1'] = 'Пользователь заблокирован';
} else {
    $data['status2'] = 'Записей для аннулирования Доступа нет';
}



    } else {
            $data['ERROR'] = 'Не передан параметр';
        }
        return json_encode($data);
    }
    public function getAccessRezultsRequest(Request $request)
    {
        //выдать доступ к результатам
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){
            $Accessr = spt_access::where('spt_access_id', $a_id)->first();
        if ($Accessr->spt_access_rez = 1){$spt_access_rez = 0;} else {$spt_access_rez = 1; }
        //условия!!!!!

            //$Access = spt_users::find($request->spt_access_id);  ->where(['deleted_at'=> null])
            $Accessr->spt_access_rez = $spt_access_rez;
            $Accessr->update();

            $data['status'] = 'Доступ предоставлен';

        } else {
            $data['ERROR'] = 'Не передан параметр';
        }
        }
    public function sendNewAccessPass(Request $request)
    {
        //выслать новый пароль
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){

            $dataa = spt_access::select('xa_email','spt_access_phone','spt_access_agreement','spt_access_ip','spt_access_id', 'spt_access_name', 'spt_access_post', 'spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status','spt_spr_access_status_name as spt_access_status_txt','spt_access_confirm','spt_access_oo_id','spt_access_user_id','msk_oo_name' )
                ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('online_pars_oo_a', 'msk_oo.ekis_id', '=', 'online_pars_oo_a.eo_id')
                ->LEFTJOIN('spt_users', 'spt_access.spt_access_user_id', '=', 'spt_users.spt_user_id')
                ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
                ->where ('spt_access_id','=', $a_id)
                ->where ('actual','=', '1')
                ->first();

            $a1 = $dataa->spt_access_name;
            $a2 = $dataa->spt_access_email;
            $a3 = $dataa->spt_access_oo_id;
            $a4 = $dataa->spt_access_user_id;
            $a5 = $dataa->spt_access_status;
            $a6 = $dataa->spt_access_post;
            $a7 = $dataa->spt_access_phone;
            $a8 = $dataa->msk_oo_name;
            $a9 = $dataa->spt_access_comment;
            $a10 = $dataa->spt_access_ip;
            $a11 = $dataa->spt_access_agreement;
            $a13 = $dataa->xa_email;

            $user_salt = mt_rand(100, 999);
            $user_hash= generateCode(10);
            $user_reg_date = date('Y-m-d H:i:s');

            $password = generate_password(8);

            $login = htmlspecialchars($a2);

            $z_access = spt_users::where('spt_user_id', $a4)->first();
            $z_access->spt_user_doljnost=$a6;
            $z_access->spt_user_mobile=$a7;
            $z_access->spt_user_reg_date= $user_reg_date;
            $z_access->spt_users_type='1';
            $z_access->name=$a1;
            $z_access->spt_user_login=$login;
            $z_access->spt_user_salt=$user_salt;
            $z_access->password=bcrypt($password);
            $z_access->email=$a2;
            $z_access->spt_user_comment=$a9;
            $z_access->spt_users_rass='1';
            $z_access->spt_user_hash=$user_hash;
            $z_access->spt_oo_id=$a3;
            $z_access->spt_user_ip_reg=$a10;
            $z_access->spt_user_block = '0';
            $z_access->spt_users_status = '1';
            $z_access->update();


            $Access5 = spt_access::find($a_id);
            $Access5->spt_access_status = '3';
            $Access5->spt_access_rez = '1';
            $Access5->spt_access_user_id =  $a4;
            $Access5->update();

            Notification::route('mail', $a2)->notify(new GrandAccessNotification($password));
                //отправить письмо с паролем на почту доступ предоставлен + пароль
    //            infomail(1,$_POST['mainu'],$e_pswd);
//                if ($a13 !=''){		infomail(4,$_POST['mainu'],'0');} else {

  //                  updateSweet('danger', 'Не отправляем оповещение в ОО', 'В ЕКИС нет адреса почты ОО в параметре XA_EMAIL');


           $data['status'] = 'Данные пользователя успешно обновлены';

        } else {
            $data['ERROR'] = 'Не передан параметр';
        }


    }
    public function rejectAccessRequest(Request $request)
    {
        //отклонить заявку

        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){
        //аннулировать доступ
        $dataa = spt_access::select('spt_access_id', 'spt_access_name', 'spt_access_email', 'spt_access_oo_id', 'spt_access_user_id' )
            ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
            ->LEFTJOIN('spt_users', 'spt_access.spt_access_user_id', '=', 'spt_users.spt_user_id')
            ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
            ->where ('spt_access_id','=', $a_id)
            ->first();

        $a1 = $dataa->spt_access_name;
        $a2 = $dataa->spt_access_email;
        $a3 = $dataa->spt_access_oo_id;
        $a4 = $dataa->spt_access_user_id;

        $Access1 = spt_access::where('spt_access_id', $a_id)->first();

        $Access1->spt_access_status = '2';
        $Access1->update();
        $data['status1'] = 'В доступе отказано';

            Notification::route('mail',  $a2)->notify(new RejectUserNotification($a1));
           //отправить письмо на почту в доступе отказано.
//            infomail(3,$_POST['mainu'],'0');

        }else{
            $data['ERROR'] = 'Не передан параметр';
        }
        return json_encode($data);
    }

    public function getModalAccess(Request $request)
    {
        $a_id=$request->spt_access_id;
        if(!is_null($a_id)){
            $dataa = spt_access::select('spt_access_id','spt_access_agreement', 'spt_access_ip', 'spt_access_phone','spt_access_name', 'spt_access_post', 'spt_doljn.spt_doljn_name as spt_access_post_txt','spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status','spt_spr_access_status_name as spt_access_status_txt','spt_access_confirm','spt_access_user_id','spt_access_oo_id','msk_oo_name','name' )
                ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
                ->LEFTJOIN('spt_users', 'spt_access.spt_access_user_id', '=', 'spt_users.spt_user_id')
                ->LEFTJOIN('spt_doljn', 'spt_access.spt_access_post', '=', 'spt_doljn.spt_doljn_id')
                ->JOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
                ->where ('spt_access_id','=', $a_id)
                ->first();
            $a1 = $dataa->spt_access_name;
            $a2 = $dataa->spt_access_email;
            $a3 = $dataa->spt_access_oo_id;
            $a4 = $dataa->spt_access_user_id;
            $a4n = $dataa->name;
            $a5 = $dataa->spt_access_status;
            $a6 = $dataa->spt_access_post;
            $a6t = $dataa->spt_access_post_txt;
            $a7 = $dataa->spt_access_phone;
            $a8 = $dataa->msk_oo_name;
            $a9 = $dataa->spt_access_comment;
            $a10 = $dataa->spt_access_ip;
            $a11 = $dataa->spt_access_agreement;
            $a14 = $dataa->spt_access_confirm;

            $go_next='0';
            $stop='0';
            $body_alarm = '';
            $body_new = '';
//1 - статус 1 - создано, 2 - отклонено, 3- доступ предоставлен, 4 - доступ аннулирован

            if($a14=='0'){
           //     $body_alarm.= '<a style="color:red;"> ВНИМАНИЕ: АДРЕС ЭЛЕКТРОННОЙ ПОЧТЫ НЕ ПОДТВЕРЖДЕН!</a>';
            }
            if($a14=='1'){
                $body_alarm.= '<a style="color:green;">  АДРЕС ЭЛЕКТРОННОЙ ПОЧТЫ ПОДТВЕРЖДЕН!</a>';
            }
            if($a5=='1'){
                $go_next='1';
            }
            if($a5=='2'){
                $body_alarm.= '<a style="color:red;"> По данной заявке в доступе ранее было отказано</a>';
                $go_next='1';
            }
            if($a5=='4'){
                $body_alarm.= ' <a style="color:red;"> По данной заявке доступ ранее Аннулирован</a>';
                $go_next='2';
            }

//2 - наличие прользователя
            if(($a4<>'0' and  $a4<>'' and $a4 <> null )or($a5=='3')){
                $body_alarm.= '<a style="color:red;">  По данной заявке доступ ранее предоставлен Пользователю:  '.$a4n.'</a>';
                $go_next='0';
            }
//3 - наличие е-майл
            //$dataau = User::where('email','=', $a2)
           $dataau = User::where(DB::raw('lower(email)'), strtolower($a2))
                ->where('spt_users_status','=', '1')
                ->first();


            if (!is_null($dataau)){
                $body_alarm.= '<a style="color:red;">  Пользователь с таким е-майл уже зарегистрирован.</a>';//активирован
                $go_next='0';
            }

            if($a5=='4'){
                $body_alarm.= '<a style="color:red;">  По данной заявке доступ ранее Аннулирован</a>';
                $go_next='2';
            }

            $body_new.= ' Проверьте данные пользователя перед формированием учетной записи:<br>';
            $body_new.= ' - ФИО: '.$a1.'<br>';
            $body_new.= ' - Должность: '.$a6t.'<br>';
            $body_new.= ' - Телефон: '.$a7.'<br>';
            $body_new.= ' - ОО: '.$a8.'<br>';
            $body_new.= ' - e-mail: '.$a2.'<br>';
            $body_new.= ' - Комментарий: '.$a9.'<br>';
            $body_new.= ' - Статус заявки: ';//1 - В работе/создано, 2 - отклонено, 3- доступ предоставлен, 4 - доступ аннулирован
            if ($dataa->spt_access_status =='1'){ $body_new.='В работе<br>';}
            if ($dataa->spt_access_status =='2'){ $body_new.='Отклонено<br>';}
            if ($dataa->spt_access_status =='3'){ $body_new.='Доступ предоставлен<br>';}
            if ($dataa->spt_access_status =='4'){ $body_new.='Доступ аннулирован<br>';}
            $body_new.= ' - IP: '.$a10.'<br>';
            $body_new.= ' - Согласие на обработку персональных данных: ';
            if ($a11=='1'){
                $body_new.='<a href="#" style="color: Green;" class="btn btn-outline-success"><b>Получено</b></a>';

            } else {
                $body_new.='<a href="#" style="color: red;" class="btn btn-outline-warning"><b>Не получено</b></a>';
                $stop='1';
            }
            $datab=[];
            $button=[];
            if($go_next=='1' and $stop=='0') {
$button['name'] = 'submit_add_access';
$button['txt'] = 'Выдать доступ';
$button['route'] = '/apps/access/getAccessRequest';
$button['parametr'] = 'spt_access_id';
array_push($datab,$button);
            }
            if(($go_next=='2' or $go_next=='1')  and $stop=='0') {
                $button['name'] = 'submit_renew_access';
                $button['txt'] = 'Восстановить доступ';
                $button['route'] = '/apps/access/getAccessRequest';
                $button['parametr'] = 'spt_access_id';
                array_push($datab,$button);
            }
            if($go_next=='0' or  $dataa->spt_access_status =='3') {
                $button['name'] = 'submit_null_access';
                $button['txt'] = 'Аннулировать доступ';
                $button['route'] = '/apps/access/nullAccessRequest';
                $button['parametr'] = 'spt_access_id';
                array_push($datab,$button);
                $button['name'] = 'submit_renew_access';
                $button['txt'] = 'Восстановить доступ';
                $button['route'] = '/apps/access/UpdAccessRequest';///apps/access/getAccessRequest
                $button['parametr'] = 'spt_access_id';
                array_push($datab,$button);

            }
            if ($dataa->spt_access_status =='1'){
                $button['name'] = 'submit_reject_access';
                $button['txt'] = 'Отклонить доступ';
                $button['route'] = '/apps/access/rejectAccessRequest';
                $button['parametr'] = 'spt_access_id';
                array_push($datab,$button);
            }


        }else{
            $output['ERROR'] = 'Не передан параметр';
}
        $output['alarm'] =  $body_alarm;
        $output['body'] = $body_new;
        $output['buttons'] = $datab;
return json_encode($output);
    }

    public function getLoginLog(Request $request)
    {
       $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $q = $request->get('q');

            $data = spt_login::orderby('id_login','desc');
            if (!is_null($q)) $data = $data->where('login_log', 'ILIKE', "%{$q}%");
            // if ($ooFilter) $data = $data->where('F5spt_klass_oo_bd_id', $ooFilter);
            //if ($okrugFilter) $data = $data->where('F4', $okrugFilter);
            $data = $data->paginate($perPage, ['*'], null, $currentPage);

        return json_encode($data);
    }
}
