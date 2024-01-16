<?php

namespace App\Http\Controllers;

use App\Models\spt_scale;
use App\Models\spt_users_type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ScaleController extends Controller
{
    //
    public function getScales(Request $request)
    {

       $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data = DB::table('spt_scale')
            ->select('spt_scale_name','spt_scale_name_full', 'spt_scale_id', 'spt_scale_status', 'spt_spr_status_name as spt_scale_status_txt','spt_spr_faktor_name as spt_scale_faktor_txt', 'spt_scale_comment' )
            ->Join('spt_spr_status', 'spt_scale.spt_scale_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->Join('spt_spr_faktor', 'spt_scale.spt_scale_faktor', '=', 'spt_spr_faktor.spt_spr_faktor_id')
            ->orderby('spt_scale_id')->paginate($perPage,['*'],null,$currentPage);
           // ->limit($perPage)->offset($currentPage*$perPage)->get();

        return json_encode($data);
    }
    public function StoreScales(Request $request)
    {
        $Scale = new spt_scale;
        $Scale->spt_scale_name = $request->input('spt_scale_name');
        $Scale->spt_scale_name_full = $request->input('spt_scale_name_full');
        $Scale->spt_scale_status = $request->input('spt_scale_status');
        $Scale->spt_scale_comment = $request->input('spt_scale_comment');
        $Scale->spt_scale_faktor = $request->input('spt_scale_faktor');
        $Scale->save();
        $data['status'] = 'Новая шкала добавлена успешно';
        return json_encode($data);
    }
    public function UpdateScales(Request $request)//, $id
    {
        $Scale = spt_scale::find($request->input('spt_scale_id'));
        $Scale->spt_scale_name = $request->input('spt_scale_name');
        $Scale->spt_scale_name_full = $request->input('spt_scale_name_full');
        $Scale->spt_scale_faktor = $request->input('spt_scale_faktor');
        $Scale->spt_scale_status = $request->input('spt_scale_status');
        $Scale->spt_scale_comment = $request->input('spt_scale_comment');
        $Scale->update();
        $data['status'] = 'Шкала обновлена успешно';
        return json_encode($data);
    }
    public function DeleteScales(Request $request)
    {
        $Scale = spt_scale::find($request->input('spt_scale_id'));
        $Scale->delete();
        $data['status'] = 'Шкала удалена успешно';
        return json_encode($data);
    }
}
