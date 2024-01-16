<?php

namespace App\Http\Controllers;

use App\Models\spt_q;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class QuestionController extends Controller
{
    //
    public function getQuestions(Request $request)
    {

        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data = DB::table('spt_q')
            ->select('spt_q_text', 'spt_q_id', 'spt_q_status', 'spt_q_type','spt_scale_name as spt_q_type_txt','spt_spr_status_name as spt_q_status_txt','spt_type_type_name as spt_q_id_var_txt', 'spt_q_id_txt', 'spt_q_id_var','spt_q_faktor','spt_spr_faktor_name as spt_q_faktor_txt', 'spt_q_order' )
            ->Join('spt_spr_status', 'spt_q.spt_q_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->Join('spt_spr_faktor', 'spt_q.spt_q_faktor', '=', 'spt_spr_faktor.spt_spr_faktor_id')
            ->Join('spt_scale', 'spt_q.spt_q_type', '=', 'spt_scale.spt_scale_id')
            ->Join('spt_type', 'spt_q.spt_q_id_var', '=', 'spt_type.spt_type_id_type')
            ->orderby('spt_q_id')->paginate($perPage,['*'],null,$currentPage);
            //->limit($perPage)->offset($currentPage*$perPage)->get();
        return json_encode($data);



    }

    public function StoreQuestions(Request $request)
    {
        $Question = new spt_q;
        $Question->spt_q_type = $request->input('spt_q_type');
        $Question->spt_q_text = $request->input('spt_q_text');
        $Question->spt_q_id_txt = $request->input('spt_q_id_txt');
        $Question->spt_q_status = $request->input('spt_q_status');
        $Question->spt_q_id_var = $request->input('spt_q_id_var');
        $Question->spt_q_faktor = $request->input('spt_q_faktor');
        $Question->spt_q_order = $request->input('spt_q_order');
        $Question->save();
        $data['status'] = 'Вопрос добавлен успешно';
        return json_encode($data);
    }
    public function UpdateQuestions(Request $request)//, $id
    {
        $Question = spt_q::find($request->input('spt_q_id'));
        $Question->spt_q_text = $request->input('spt_q_text');
        $Question->spt_q_type = $request->input('spt_q_type');
        $Question->spt_q_id_txt = $request->input('spt_q_id_txt');
        $Question->spt_q_faktor = $request->input('spt_q_faktor');
        $Question->spt_q_status = $request->input('spt_q_status');
        $Question->spt_q_id_var = $request->input('spt_q_id_var');
        $Question->spt_q_order = $request->input('spt_q_order');
        $Question->update();
        $data['status'] = 'Вопрос обновлен успешно';
        return json_encode($data);
    }
    public function DeleteQuestions(Request $request)
    {
        $Question = spt_q::find($request->input('spt_q_id'));
        $Question->delete();
        $data['status'] = 'Вопрос удален успешно';
        return json_encode($data);
    }
}
