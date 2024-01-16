<?php

namespace App\Http\Controllers;

use App\Models\spt_doljn;
use App\Models\spt_users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\DataTables\UsersDataTable;
use Yajra\DataTables\DataTables;
use App\Models\spt_users_type;
use App\Models\User;

class UserController extends Controller
{
    public function types(UsersDataTable $dataTable)
    {
        return $dataTable->render('users.types');
    }
    //
    public function index()
    {
//поставь как надо
        return view('content.users');
    }

    public function getUserTypes(Request $request)
    {

        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_users_type')
        //->select('spt_users_type_name as name', 'spt_users_type_id as id', 'spt_users_type_status as status', 'spt_users_type_comment as comment', 'spt_users_type_posts as posts','spt_users_type_admin', 'spt_users_type_s1', 'spt_users_type_s2', 'spt_users_type_s3', 'spt_users_type_s4', 'spt_users_type_s5', 'spt_users_type_s6', 'spt_users_type_s7')
        ->select('spt_users_type_name', 'spt_users_type_id', 'spt_users_type_status','spt_spr_status_name as spt_users_type_status_txt', 'spt_users_type_comment', 'spt_users_type_posts','spt_users_type_admin', 'spt_users_type_s1', 'spt_users_type_s2', 'spt_users_type_s3', 'spt_users_type_s4', 'spt_users_type_s5', 'spt_users_type_s6', 'spt_users_type_s7', 'spt_users_type_s8', 'spt_users_type_s9', 'spt_users_type_s10', 'spt_users_type_s11')
        ->Join('spt_spr_status', 'spt_users_type.spt_users_type_status', '=', 'spt_spr_status.spt_spr_status_id')
        ->orderby('spt_users_type_id')->paginate($perPage,['*'],null,$currentPage);
         //->limit($perPage)->offset($currentPage*$perPage)->get();
               return json_encode($data);



      }
    public function storeUserTypes(Request $request)
    {
        $UserType = new spt_users_type;
        $UserType->spt_users_type_name = $request->input('spt_users_type_name');
        $UserType->spt_users_type_status = $request->input('spt_users_type_status');
        $UserType->spt_users_type_comment = $request->input('spt_users_type_comment');
        $UserType->spt_users_type_posts = $request->input('spt_users_type_posts');
        $UserType->spt_users_type_admin = $request->input('spt_users_type_admin');
        $UserType->spt_users_type_s1 = $request->input('spt_users_type_s1');
        $UserType->spt_users_type_s2 = $request->input('spt_users_type_s2');
        $UserType->spt_users_type_s3 = $request->input('spt_users_type_s3');
        $UserType->spt_users_type_s4 = $request->input('spt_users_type_s4');
        $UserType->spt_users_type_s5 = $request->input('spt_users_type_s5');
        $UserType->spt_users_type_s6 = $request->input('spt_users_type_s6');
        $UserType->spt_users_type_s7 = $request->input('spt_users_type_s7');
        $UserType->spt_users_type_s8 = $request->input('spt_users_type_s8');
        $UserType->spt_users_type_s9 = $request->input('spt_users_type_s9');
        $UserType->spt_users_type_s10 = $request->input('spt_users_type_s10');
        $UserType->spt_users_type_s11 = $request->input('spt_users_type_s11');
        $UserType->save();
        $data['status'] = 'Новый тип пользователя добавлен успешно';
        return json_encode($data);

    }
    public function UpdateUserTypes(Request $request)//, $id
    {
        $UserType = spt_users_type::find($request->input('spt_users_type_id'));
        $UserType->spt_users_type_name = $request->input('spt_users_type_name');
        $UserType->spt_users_type_status = $request->input('spt_users_type_status');
        $UserType->spt_users_type_comment = $request->input('spt_users_type_comment');
        $UserType->spt_users_type_posts = $request->input('spt_users_type_posts');
        $UserType->spt_users_type_admin = $request->input('spt_users_type_admin');
        $UserType->spt_users_type_s1 = $request->input('spt_users_type_s1');
        $UserType->spt_users_type_s2 = $request->input('spt_users_type_s2');
        $UserType->spt_users_type_s3 = $request->input('spt_users_type_s3');
        $UserType->spt_users_type_s4 = $request->input('spt_users_type_s4');
        $UserType->spt_users_type_s5 = $request->input('spt_users_type_s5');
        $UserType->spt_users_type_s6 = $request->input('spt_users_type_s6');
        $UserType->spt_users_type_s7 = $request->input('spt_users_type_s7');
        $UserType->spt_users_type_s8 = $request->input('spt_users_type_s8');
        $UserType->spt_users_type_s9 = $request->input('spt_users_type_s9');
        $UserType->spt_users_type_s10 = $request->input('spt_users_type_s10');
        $UserType->spt_users_type_s11 = $request->input('spt_users_type_s11');
        $UserType->update();
        $data['status'] = 'Тип пользователя обновлен успешно';
        return json_encode($data);
    }

    public function EditUserTypes($id)
    {
        $UserType = spt_users_type::find($id);
        return view('UserType.edit', compact('UserType'));
    }

    public function DeleteUserTypes(Request $request)
    {
        $UserType = spt_users_type::find($request->input('spt_users_type_id'));
        $UserType->delete();
        $data['status'] = 'Тип пользователя удален успешно';
        return json_encode($data);
          }

    public function UpdateUserPosts(Request $request)//, $id
    {
        $UserPost = spt_doljn::find($request->input('spt_doljn_id'));
        $UserPost->spt_doljn_name = $request->input('spt_doljn_name');
        $UserPost->spt_doljn_status = $request->input('spt_doljn_status');
        $UserPost->spt_doljn_comment = $request->input('spt_doljn_comment');


        $UserPost->update();
        $data['status'] = 'Данные о должности обновлены успешно';
        return json_encode($data);
    }
    public function DeleteUserPosts(Request $request)
    {
        $UserPost = spt_doljn::find($request->input('spt_doljn_id'));
        $UserPost->delete();
        $data['status'] = 'Должность успешно удалена';
        return json_encode($data);
    }
    public function storeUserPosts(Request $request)
    {
        $UserPost = new spt_doljn;
        $UserPost->spt_doljn_name = $request->input('spt_doljn_name');
        $UserPost->spt_doljn_status = $request->input('spt_doljn_status');
        $UserPost->spt_doljn_comment = $request->input('spt_doljn_comment');
        $UserPost->save();
        $data['status'] = 'Новая должность добавлена успешно';
        return json_encode($data);

    }

    public function getUserList(Request $request)
    {

        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');

        $data = User::select('name', 'spt_user_id as id')
        //DB::table('users')
             ->orderby('name')
            ->get()->paginate($perPage,['*'],null,$currentPage);;
        return json_encode($data);
    }
    public function getUserListSel(Request $request)
    {

     //   $currentPage = $request->get('currentPage') ;
     //   $perPage = $request->get('perPage');

        $data = User::select('name', 'spt_user_id as id')
            //DB::table('users')
            ->orderby('name')
            ->get();
            //->paginate($perPage,['*'],null,$currentPage);;
        return json_encode($data);
    }
    public function getUserlistSpr(Request $request)
    {
        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $q= $request->get('q');
        $data = User::select('email','name','spt_users_type','spt_users_type_name as spt_users_type_txt','spt_user_id','spt_user_comment','spt_user_mobile','spt_spr_status_name as spt_users_status_txt','msk_oo_name as spt_oo_id_txt', 'spt_oo_id','spt_users_status')
        //->where('spt_users_status',1)
            ->LEFTJoin('spt_spr_status', 'spt_users.spt_users_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->LEFTJoin('spt_users_type', 'spt_users.spt_users_type', '=', 'spt_users_type.spt_users_type_id')
            ->LEFTJoin('msk_oo', 'spt_users.spt_oo_id', '=', 'msk_oo.msk_oo_id');
                 if (!is_null($q)) $data =$data ->where('name','ILIKE',"%{$q}%");
           $data=$data ->orderby('name')
            ->paginate($perPage,['*'],null,$currentPage);

        return json_encode($data);
    }

    public function UserUpdate(Request $request)
    {
        $Useru = spt_users::find($request->spt_user_id);
        $Useru->name = $request->name;
        $Useru->email = $request->email;
        $Useru->spt_users_type = $request->spt_users_type;
        $Useru->spt_user_mobile = $request->spt_user_mobile;
        $Useru->spt_users_status = $request->spt_users_status;
        $Useru->spt_user_comment = $request->spt_user_comment;
        $Useru->update();
        $data['status'] = 'Данные о пользователей обновлены успешно';
        return json_encode($data);
    }
    public function UserAdd(Request $request)
    {
        $datau = User::where('email','=',$request->email)
            ->first();
        if(is_null($datau)) {
            $sptooid = 0;
            if (!is_null($request->spt_oo_id)){ $sptooid =  $request->spt_oo_id;};
            $Useru = new User;
            $Useru->name = $request->name;
            $Useru->email = $request->email;
            $Useru->spt_users_type = $request->spt_users_type;
            $Useru->password=bcrypt($request->password);
            $Useru->spt_user_mobile = $request->spt_user_mobile;
            $Useru->spt_users_status = $request->spt_users_status;
            $Useru->spt_user_comment = $request->spt_user_comment;
            $Useru->spt_oo_id = $sptooid;
            $Useru->save();
            $data['status'] = 'Данные о пользователе сохранены успешно';
        } else {
            $data['status'] = 'Пользователь с таким E-mail существует';
        }
        return json_encode($data);
    }


}
