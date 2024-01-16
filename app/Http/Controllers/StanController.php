<?php

namespace App\Http\Controllers;

use App\Models\spt_stan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StanController extends Controller
{
    //
    public function getStans(Request $request)
    {

        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spt_stan')
            ->select('spt_stan_name', 'spt_stan_id', 'spt_stan_status', 'spt_spr_status_name as spt_stan_status_txt', 'spt_stan_comment','spt_stan_low','spt_stan_hi','spt_stan_scale','spt_scale_name as spt_stan_scale_txt','spt_stan_sex','spt_stan_test_type','spt_type_type_name as spt_stan_test_type_txt','spt_spr_sex_name as spt_stan_sex_txt' )
            ->Join('spt_spr_status', 'spt_stan.spt_stan_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->Join('spt_scale', 'spt_stan.spt_stan_scale', '=', 'spt_scale.spt_scale_id')
            ->Join('spt_spr_sex', 'spt_stan.spt_stan_sex', '=', 'spt_spr_sex.spt_spr_sex_id')
            ->Join('spt_type', 'spt_stan.spt_stan_test_type', '=', 'spt_type.spt_type_id_type')
            ->orderby('spt_stan_id')->paginate($perPage,['*'],null,$currentPage);
          //  ->limit($perPage)->offset($currentPage*$perPage)->get();

        return json_encode($data);
    }
    public function StoreStans(Request $request)
    {
       $Stan = new spt_stan;
       $Stan->spt_stan_name = $request->input('spt_stan_name');
       $Stan->spt_stan_comment = $request->input('spt_stan_comment');
       $Stan->spt_stan_status = $request->input('spt_stan_status');
       $Stan->spt_stan_low = $request->input('spt_stan_low');
        $Stan->spt_stan_hi = $request->input('spt_stan_hi');
       $Stan->spt_stan_scale = $request->input('spt_stan_scale');
        $Stan->spt_stan_sex = $request->input('spt_stan_low');
        $Stan->spt_stan_test_type = $request->input('spt_stan_test_type');
       $Stan->save();
        $data['status'] = 'Новый СТЭН добавлен успешно';
        return json_encode($data);
    }
    public function UpdateStans(Request $request)//, $id
    {
       $Stan = spt_stan::find($request->input('spt_stan_id'));
        $Stan->spt_stan_name = $request->input('spt_stan_name');
        $Stan->spt_stan_comment = $request->input('spt_stan_comment');
        $Stan->spt_stan_status = $request->input('spt_stan_status');
        $Stan->spt_stan_low = $request->input('spt_stan_low');
        $Stan->spt_stan_hi = $request->input('spt_stan_hi');
        $Stan->spt_stan_scale = $request->input('spt_stan_scale');
        $Stan->spt_stan_sex = $request->input('spt_stan_low');
        $Stan->spt_stan_test_type = $request->input('spt_stan_test_type');
       $Stan->update();
        $data['status'] = 'СТЭН обновлен успешно';
        return json_encode($data);
    }
}
