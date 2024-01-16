<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Models\Spt_spr_status;



class PostUserController extends Controller
{
    public function getUserPosts(Request $request)
    {

        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data = DB::table('spt_doljn')
            ->select('spt_doljn_name', 'spt_doljn_id', 'spt_doljn_status', 'spt_spr_status_name as spt_doljn_status_txt', 'spt_doljn_comment' )
            ->Join('spt_spr_status', 'spt_doljn.spt_doljn_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->orderby('spt_doljn_id')->paginate($perPage,['*'],null,$currentPage);
          //  ->limit($perPage)->offset($currentPage*$perPage)->get();



        return json_encode($data);

    }
}
