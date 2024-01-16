<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AccessController;

use App\Models\spt_users_type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SoapClient;
class BtnController extends Controller
{

    public function getPMOOtkazList(Request $request)
    {

        $collection = collect([ ['id' => '0', 'name' => 'Выберите причину'],['id' => '1', 'name' => 'Заочное обучение / обучение за пределами РФ'],['id' => '2', 'name' => 'На медикаментозном лечении / 8 вид']
            ,['id' => '3', 'name' => 'Нет 13 лет'] ,['id' => '4', 'name' => 'Академический отпуск'] ,['id' => '5', 'name' => 'Отказ']
            ,['id' => '6', 'name' => 'Другие причины']
        ]);
//['id' => '6', 'name' => 'Экстерн'] ,['id' => '7', 'name' => 'Внебюджет']
        return json_encode($collection);
    }
    public function getWatersStatusList(Request $request)
    {
   // $collection = collect([ ['id' => 'Не приступили', 'name' => 'Не приступили'],['id' => 'В работе', 'name' => 'В работе'],['id' => 'Выполнено', 'name' => 'Выполнено']]);
        $collection = collect([ ['id' => '1', 'name' => 'Не приступили'],['id' => '2', 'name' => 'В работе'],['id' => '3', 'name' => 'Выполнено']]);

        return json_encode($collection);
    }
    public function getCheckStatusList(Request $request)
    {
        $data = DB::table('spt_check_status')
            ->select('spt_check_status as name', 'spt_check_status_id as id')
            ->orderby('spt_check_status_id')
            ->get();
        return json_encode($data);
    }
    public function getSprProfActionsType(Request $request)
    {

        $data = DB::table('spt_prof_actions_type')
            ->select('spt_prof_actions_type_name as name', 'spt_prof_actions_type_id as id')
            ->where ('spt_prof_actions_type_status','=','1')
            ->orderby('spt_prof_actions_type_id')
            ->get();
        return json_encode($data);
    }
    public function getSprMrsdList(Request $request)
    {
        $data = DB::table('mrsd_info')
            ->select('mrsd_num as name', 'mrsd_id as id')
            ->orderby('mrsd_num')
            ->where('mrsd_inf_status','=','1')
            ->get();
        return json_encode($data);
    }
    public function getSprOkrugList(Request $request)
    {
        $data = DB::table('msk_okrug')
            ->select('okrug_name as name', 'id_okrn as id')
            ->orderby('id_okrn')
            ->where('block_o','=','1')
            ->get();
        return json_encode($data);
    }

    public function getSprFaktorList(Request $request)
    {
        $data = DB::table('spt_spr_faktor')
            ->select('spt_spr_faktor_name as name', 'spt_spr_faktor_id as id')
            ->orderby('spt_spr_faktor_id')
            ->get();
        return json_encode($data);
    }
    public function getSprScalesList(Request $request)
    {
        $data = DB::table('spt_scale')
            ->select('spt_scale_name as name', 'spt_scale_id as id')
            ->orderby('spt_scale_id')
            ->get();
        return json_encode($data);
    }
    public function getSprSexList(Request $request)
    {
        $data = DB::table('spt_spr_sex')
            ->select('spt_spr_sex_name as name', 'spt_spr_sex_id as id')
            ->orderby('spt_spr_sex_id')
            ->get();
        return json_encode($data);
    }
    public function getSprTypeList(Request $request)
    {
        $data = DB::table('spt_type')
            ->select('spt_type_type_name as name', 'spt_type_id_type as id')
            ->orderby('spt_type_id_type')
            ->get();
        return json_encode($data);
    }
    public function getSpruTypeList(Request $request)
    {
        $data = spt_users_type::select('spt_users_type_name as name', 'spt_users_type_id as id')
            ->orderby('spt_users_type_id')
           ->where('spt_users_type_status','=','1')
            ->where('deleted_at','=',null)
            ->get();
        return json_encode($data);
    }
    public function getSprStatusList(Request $request)
    {
        $data = DB::table('spt_spr_status')
            ->select('spt_spr_status_name as name', 'spt_spr_status_id as id')
            ->orderby('spt_spr_status_id')
            ->get();
        return json_encode($data);
    }
    public function getSprAccStatusList(Request $request)
    {
        $data = DB::table('spt_spr_access_status')
            ->select('spt_spr_access_status_name as name', 'spt_spr_access_status_id as id')
            ->orderby('spt_spr_access_status_id')
                        ->get();
        return json_encode($data);
    }
    public function getSprAccessList(Request $request)
    {
        $data = DB::table('spt_spr_access_type')
            ->select('spt_spr_access_type_name as name', 'spt_spr_access_type_id as id')
            ->orderby('spt_spr_access_type_id')
            ->get();
        return json_encode($data);
    }
    public function getSprPostList(Request $request)
    {
        $data = DB::table('spt_doljn')
            ->select('spt_doljn_name as name', 'spt_doljn_id as id')
            ->where ('spt_doljn_status','=','1')
            ->orderby('spt_doljn_id')

            ->get();
        return json_encode($data);
    }
    public function getBTN_table(Request $request)
    {
       //         //название иконка урл метод список параметров
        if (!is_null($request->page_name)) {

            if ($request->page_name == 'UserType') {
                /*
                 * action list
                 */
                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/usertypes/update';///{'.$request->spt_users_type_id.'}';
                $buttons[0]['form_definition'] = "[
{title: 'Уровень доступа', field: 'spt_users_type_name', type: 'text',limit: 100, order: 1},
{title: 'Комментарий', field: 'spt_users_type_comment', type: 'text',limit: 100,order: 3},
{title: 'Статус', field: 'spt_users_type_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 2},
{title: 'СуперАдмин', field: 'spt_users_type_admin', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 4},
{title: 'Сточные воды (S1)', field: 'spt_users_type_s1', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 5},
{title: 'СПТ/Тестирование (S2)', field: 'spt_users_type_s2', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 6},
{title: 'СПТ/индивидуальные результаты/ итог по классу/итоговый отчет/общая аналитика (S3)', field: 'spt_users_type_s3', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 7},
{title: 'ПМО (S4)', field: 'spt_users_type_s4', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 8},
{title: 'Прибывшие (S5)', field: 'spt_users_type_s5', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 9},
{title: 'Инструкции (S6)', field: 'spt_users_type_s6', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 10},
{title: 'Сообщения (S7)', field: 'spt_users_type_s7', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 11},
{title: 'Администрирование (S8)', field: 'spt_users_type_s8', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 12},
{title: 'Пользователи (S9)', field: 'spt_users_type_s9', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 13},
{title: 'Профилактика (S10)', field: 'spt_users_type_s10', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 14},
{title: 'Доступ ко всем ОО (S11)', field: 'spt_users_type_s11', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 15},


]";
                $buttons[0]['method'] = 'post';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_users_type_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/usertypes/usertype'; /*/../apps/spr_test*/
                $buttons[1]['form_definition'] = "[
{title: 'Уровень доступа', field: 'spt_users_type_name', type: 'text',limit: 100, order: 1},
{title: 'Комментарий', field: 'spt_users_type_comment', type: 'text',limit: 100,order: 3},
{title: 'Статус', field: 'spt_users_type_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 2},
{title: 'СуперАдмин', field: 'spt_users_type_admin', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 4},
{title: 'Сточные воды (S1)', field: 'spt_users_type_s1', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 5},
{title: 'СПТ/Тестирование (S2)', field: 'spt_users_type_s2', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 6},
{title: 'СПТ/индивидуальные результаты/ итог по классу/итоговый отчет/общая аналитика (S3)', field: 'spt_users_type_s3', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 7},
{title: 'ПМО (S4)', field: 'spt_users_type_s4', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 8},
{title: 'Прибывшие (S5)', field: 'spt_users_type_s5', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 9},
{title: 'Инструкции (S6)', field: 'spt_users_type_s6', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 10},
{title: 'Сообщения (S7)', field: 'spt_users_type_s7', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 11},
{title: 'Администрирование (S8)', field: 'spt_users_type_s8', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 12},
{title: 'Пользователи (S9)', field: 'spt_users_type_s9', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 13},
{title: 'Профилактика (S10)', field: 'spt_users_type_s10', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 14},
{title: 'Доступ ко всем ОО (S11)', field: 'spt_users_type_s11', type: 'select', url:'/apps/spr_access/list',limit: 0,order: 15},

]";
                $buttons[1]['method'] = 'post';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';

                $buttons[2]['name']='Удалить';
                $buttons[2]['icon'] = 'ph:trash';
                $buttons[2]['url'] = '/apps/usertypes/delete';
                $buttons[2]['method'] = 'post';
                $buttons[2]['position'] = 'row';
                $buttons[2]['parametrs'] = 'spt_users_type_id';
                $buttons[2]['variant'] = 'outlined';
                $buttons[2]['color'] = 'error';

            }
            if ($request->page_name == 'UserPost') {
                /*
                 * action list
                 */
                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/userposts/update';
                $buttons[0]['form_definition'] = "[
{title: 'Название должности', field: 'spt_doljn_name', type: 'text',limit: 100, order: 1},
{title: 'Комментарий', field: 'spt_doljn_comment', type: 'text',limit: 100,order: 3},
{title: 'Статус', field: 'spt_doljn_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 2},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_doljn_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/userposts/userpost';
                $buttons[1]['form_definition'] = "[
{title: 'Название должности', field: 'spt_doljn_name', type: 'text',limit: 100, order: 1},
{title: 'Комментарий', field: 'spt_doljn_comment', type: 'text',limit: 100,order: 3},
{title: 'Статус', field: 'spt_doljn_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 2},
]";
                $buttons[1]['method'] = 'POST';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';

                $buttons[2]['name']='Удалить';
                $buttons[2]['icon'] = 'ph:trash';
                $buttons[2]['url'] = '/apps/userposts/delete';
                $buttons[2]['method'] = 'post';
                $buttons[2]['position'] = 'row';
                $buttons[2]['parametrs'] = 'spt_doljn_id';
                $buttons[2]['variant'] = 'outlined';
                $buttons[2]['color'] = 'error';

            }
            if ($request->page_name == 'SprScales') {
                /*
                 * action list
                 */
                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/spr_scales/update';
                $buttons[0]['form_definition'] = "[
{title: 'Название шкалы', field: 'spt_scale_name', type: 'text',limit: 100, order: 1},
{title: 'Название шкалы полное', field: 'spt_scale_name_full', type: 'text',limit: 200, order: 2},
{title: 'Фактор', field: 'spt_scale_faktor', type: 'select', url:'/apps/spr_faktor/list',limit: 0,order: 3},
{title: 'Комментарий', field: 'spt_scale_comment', type: 'text',limit: 100,order: 5},
{title: 'Статус', field: 'spt_scale_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 4},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_scale_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/spr_scales/scale';
                $buttons[1]['form_definition'] = "[
{title: 'Название шкалы', field: 'spt_scale_name', type: 'text',limit: 100, order: 1},
{title: 'Название шкалы полное', field: 'spt_scale_name_full', type: 'text',limit: 200, order: 2},
{title: 'Фактор', field: 'spt_scale_faktor', type: 'select', url:'/apps/spr_faktor/list',limit: 0,order: 3},
{title: 'Комментарий', field: 'spt_scale_comment', type: 'text',limit: 100,order: 5},
{title: 'Статус', field: 'spt_scale_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 4},
]";
                $buttons[1]['method'] = 'POST';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';

                $buttons[2]['name']='Удалить';
                $buttons[2]['icon'] = 'ph:trash';
                $buttons[2]['url'] = '/apps/spr_scales/delete';
                $buttons[2]['method'] = 'post';
                $buttons[2]['position'] = 'row';
                $buttons[2]['parametrs'] = 'spt_scale_id';
                $buttons[2]['variant'] = 'outlined';
                $buttons[2]['color'] = 'error';

            }

            if ($request->page_name == 'SprQuestions') {
                /*
                 * action list
                 */
                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/spr_questions/update';
                $buttons[0]['form_definition'] = "[
{title: 'Номер вопроса', field: 'spt_q_id_txt', type: 'text',limit: 20, order: 1},
{title: 'Вопрос', field: 'spt_q_text', type: 'text',limit: 400, order: 2},
{title: 'Вариант', field: 'spt_q_id_var', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 3},
{title: 'Шкала', field: 'spt_q_type', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 4},
{title: 'Фактор', field: 'spt_q_faktor', type: 'select', url:'/apps/spr_faktor/list',limit: 0,order: 5},
{title: 'Сортировка', field: 'spt_q_order', type: 'text',limit: 11,order: 6},
{title: 'Статус', field: 'spt_q_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 7},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_q_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/spr_questions/question';
                $buttons[1]['form_definition'] = "[
{title: 'Номер вопроса', field: 'spt_q_id_txt', type: 'text',limit: 20, order: 1},
{title: 'Вопрос', field: 'spt_q_text', type: 'text',limit: 400, order: 2},
{title: 'Вариант', field: 'spt_q_id_var', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 3},
{title: 'Шкала', field: 'spt_q_type', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 4},
{title: 'Фактор', field: 'spt_q_faktor', type: 'select', url:'/apps/spr_faktor/list',limit: 0,order: 5},
{title: 'Сортировка', field: 'spt_q_order', type: 'text',limit: 11,order: 6},
{title: 'Статус', field: 'spt_q_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 7},
]";
                $buttons[1]['method'] = 'POST';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';

                $buttons[2]['name']='Удалить';
                $buttons[2]['icon'] = 'ph:trash';
                $buttons[2]['url'] = '/apps/spr_questions/delete';
                $buttons[2]['method'] = 'post';
                $buttons[2]['position'] = 'row';
                $buttons[2]['parametrs'] = 'spt_q_id';
                $buttons[2]['variant'] = 'outlined';
                $buttons[2]['color'] = 'error';

            }

            if ($request->page_name == 'SprStans') {

                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/stans/update';
                $buttons[0]['form_definition'] = "[
{title: 'СТЭН', field: 'spt_stan_name', type: 'text',limit: 100, order: 1},
{title: 'Вариант', field: 'spt_stan_test_type', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 4},
{title: 'Шкала', field: 'spt_stan_scale', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 3},
{title: 'Пол', field: 'spt_stan_sex', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 5},
{title: 'Комментарий', field: 'spt_stan_comment', type: 'text',limit: 100,order: 2},
{title: 'MIN', field: 'spt_stan_low', type: 'text',limit: 100,order: 6},
{title: 'MAX', field: 'spt_stan_hi', type: 'text',limit: 100,order: 7},
{title: 'Статус', field: 'spt_stan_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 8},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_stan_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/stans/stan';
                $buttons[1]['form_definition'] = "[
{title: 'СТЭН', field: 'spt_stan_name', type: 'text',limit: 100, order: 1},
{title: 'Вариант', field: 'spt_stan_test_type', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 4},
{title: 'Шкала', field: 'spt_stan_scale', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 3},
{title: 'Пол', field: 'spt_stan_sex', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 5},
{title: 'Комментарий', field: 'spt_stan_comment', type: 'text',limit: 100,order: 2},
{title: 'MIN', field: 'spt_stan_low', type: 'text',limit: 100,order: 6},
{title: 'MAX', field: 'spt_stan_hi', type: 'text',limit: 100,order: 7},
{title: 'Статус', field: 'spt_stan_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 8},
]";
                $buttons[1]['method'] = 'POST';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';

           /*     $buttons[2]['name']='Удалить';
                $buttons[2]['icon'] = 'ph:trash';
                $buttons[2]['url'] = '/apps/spr_scales/delete';
                $buttons[2]['method'] = 'post';
                $buttons[2]['position'] = 'row';
                $buttons[2]['parametrs'] = 'spt_scale_id';
                $buttons[2]['variant'] = 'outlined';
                $buttons[2]['color'] = 'error';
*/
            }

            if ($request->page_name == 'SprUser_access') {

                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/access/update';
                $buttons[0]['form_definition'] = "[
{title: 'ФИО', field: 'spt_access_name', type: 'text',limit: 100, order: 1},
{title: 'Должность', field: 'spt_access_post', type: 'select', url:'/apps/spr_post/list',limit: 0,order: 2},
{title: 'ОО', field: 'spt_access_oo_id', type: 'select', url:'/apps/spr_oo/list',limit: 0,order: 3},
{title: 'Телефон', field: 'spt_access_phone', type: 'text',limit: 100,order: 4},
{title: 'Email', field: 'spt_access_email', type: 'text',limit: 100,order: 5},
{title: 'Комментарий', field: 'spt_access_comment', type: 'text',limit: 100,order: 6},
{title: 'ОО не из ЕКИС', field: 'spt_access_oo_not', type: 'text',limit: 100,order: 7},
{title: 'Статус', field: 'spt_access_status', type: 'select', url:'/apps/spr_access_status/list',limit: 0,order: 8},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'spt_access_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


 /*               $buttons[1]['name']='Добавить';
                $buttons[1]['icon'] = 'ic:sharp-plus';
                $buttons[1]['url'] = '/apps/stans/stan';
                $buttons[1]['form_definition'] = "[
{title: 'СТЭН', field: 'spt_stan_name', type: 'text',limit: 100, order: 1},
{title: 'Вариант', field: 'spt_stan_test_type', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 4},
{title: 'Шкала', field: 'spt_stan_scale', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 3},
{title: 'Пол', field: 'spt_stan_sex', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 5},
{title: 'Комментарий', field: 'spt_stan_comment', type: 'text',limit: 100,order: 2},
{title: 'MIN', field: 'spt_stan_low', type: 'text',limit: 100,order: 6},
{title: 'MAX', field: 'spt_stan_hi', type: 'text',limit: 100,order: 7},
{title: 'Статус', field: 'spt_stan_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 8},
]";
                $buttons[1]['method'] = 'POST';
                $buttons[1]['position'] = 'top';
                $buttons[1]['parametrs'] = '';
                $buttons[1]['variant'] = 'flat';
                $buttons[1]['color'] = 'primary';
*/

            }
            if ($request->page_name == 'SprOO_list') {

                $buttons[0]['name'] ='Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/spr_oo/update';
                $buttons[0]['form_definition'] = "[
{title: 'ID', field: 'msk_oo_id', type: 'text',limit: 255, order: 1},
{title: 'Название', field: 'msk_oo_name', type: 'text',limit: 255, order: 2},
{title: 'Округ', field: 'id_msk_okrug', type: 'select', url:'/apps/spr_okrug/list',limit: 0,order: 3},
{title: 'МРСД', field: 'id_mrsd_num', type: 'select', url:'/apps/spr_mrsd/list',limit: 0,order: 4},
{title: 'Екис', field: 'ekis_id', type: 'select', url:'/apps/spr_oo/list',limit: 0,order: 5},
{title: 'Телефон', field: 'msk_oo_phone', type: 'text',limit: 100,order: 6},
{title: 'Email', field: 'msk_oo_email', type: 'text',limit: 100,order: 7},
{title: 'Комментарий', field: 'msk_oo_comment', type: 'text',limit: 100,order: 8},
{title: 'Офер', field: 'offer', type: 'text',limit: 100,order: 9},
{title: 'Адрес', field: 'msk_oo_adres', type: 'text',limit: 100,order: 10},
{title: 'Статус', field: 'msk_oo_block', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 11},
{title: 'Не участвует в СПТ', field: 'no_spt', type: 'select', url:'/apps/spr_chstatus/list',limit: 0,order: 12},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'msk_oo_id';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';


                /*               $buttons[1]['name']='Добавить';
                               $buttons[1]['icon'] = 'ic:sharp-plus';
                               $buttons[1]['url'] = '/apps/stans/stan';
                               $buttons[1]['form_definition'] = "[
               {title: 'СТЭН', field: 'spt_stan_name', type: 'text',limit: 100, order: 1},
               {title: 'Вариант', field: 'spt_stan_test_type', type: 'select', url:'/apps/spr_type/list',limit: 0,order: 4},
               {title: 'Шкала', field: 'spt_stan_scale', type: 'select', url:'/apps/spr_scales/list',limit: 0,order: 3},
               {title: 'Пол', field: 'spt_stan_sex', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 5},
               {title: 'Комментарий', field: 'spt_stan_comment', type: 'text',limit: 100,order: 2},
               {title: 'MIN', field: 'spt_stan_low', type: 'text',limit: 100,order: 6},
               {title: 'MAX', field: 'spt_stan_hi', type: 'text',limit: 100,order: 7},
               {title: 'Статус', field: 'spt_stan_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 8},
               ]";
                               $buttons[1]['method'] = 'POST';
                               $buttons[1]['position'] = 'top';
                               $buttons[1]['parametrs'] = '';
                               $buttons[1]['variant'] = 'flat';
                               $buttons[1]['color'] = 'primary';
               */

            }


 if ($request->page_name == 'SprUser_oo') {

     $buttons[0]['name'] ='Редактировать';
     $buttons[0]['icon'] = 'clarity:edit-line';
     $buttons[0]['url'] = '/apps/user_oo/update';
     $buttons[0]['form_definition'] = "[
{title: 'Пользователь', field: 'spt_users_oo_uid', type: 'select2', url:'/apps/users/listsel',limit: 0,order: 1},
{title: 'ОО', field: 'spt_users_oo_bd_id', type: 'select2', url:'/apps/spr_oo/list',limit: 0,order: 2},
{title: 'Статус', field: 'spt_users_oo_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 3},
]";
//   {title: 'Екис', field: 'spt_users_oo_ekis', type: 'text',limit: 100,order: 3},
     $buttons[0]['method'] = 'POST';
     $buttons[0]['position'] = 'row';
     $buttons[0]['parametrs'] = 'spt_users_oo_id';
     $buttons[0]['variant'] = 'outlined';
     $buttons[0]['color'] = 'success';


               $buttons[1]['name']='Добавить';
                    $buttons[1]['icon'] = 'ic:sharp-plus';
                    $buttons[1]['url'] = '/apps/user_oo/user_oo';
                    $buttons[1]['form_definition'] = "[
  {title: 'Пользователь', field: 'spt_users_oo_uid', type: 'select2', url:' /apps/users/listsel',limit: 0,order: 1},
{title: 'ОО', field: 'spt_users_oo_bd_id', type: 'select2', url:'/apps/spr_oo/list',limit: 0,order: 2},
{title: 'Статус', field: 'spt_users_oo_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 3},
]";
     //{title: 'Екис', field: 'spt_users_oo_ekis', type: 'text',limit: 100,order: 3},
                    $buttons[1]['method'] = 'POST';
                    $buttons[1]['position'] = 'top';
                    $buttons[1]['parametrs'] = '';
                    $buttons[1]['variant'] = 'flat';
                    $buttons[1]['color'] = 'primary';


 }


 if ($request->page_name == 'SprUsers_list') {

     $buttons[0]['name'] ='Редактировать';
     $buttons[0]['icon'] = 'clarity:edit-line';
     $buttons[0]['url'] = '/apps/users/update';
// type: 'select', url:'/apps/userss/list',limit: 0,order: 1},
     $buttons[0]['form_definition'] = "[
{title: 'ФИО', field: 'name',type: 'text',limit: 255,order: 1}, 
{title: 'E-mail', field: 'email',type: 'text',limit: 255,order: 2},
{title: 'Тип пользователя', field: 'spt_users_type', type: 'select', url:'/apps/spr_utype/list',limit: 0,order: 3},
{title: 'Телефон', field: 'spt_user_mobile', type: 'text',limit: 100,order: 4},
{title: 'Статус', field: 'spt_users_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 5},
{title: 'Комментарий', field: 'spt_user_comment',type: 'text',limit: 1000,order: 6},
{title: 'ОО', field: 'spt_oo_id', type: 'select2', url:'/apps/spr_oo/list',limit: 0,order: 7},
]";
     $buttons[0]['method'] = 'POST';
     $buttons[0]['position'] = 'row';
     $buttons[0]['parametrs'] = 'spt_user_id';
     $buttons[0]['variant'] = 'outlined';
     $buttons[0]['color'] = 'success';


     $buttons[1]['name']='Добавить';
     $buttons[1]['icon'] = 'ic:sharp-plus';
     $buttons[1]['url'] = '/apps/users/adduser';
     $buttons[1]['form_definition'] = "[
  {title: 'ФИО', field: 'name',type: 'text',limit: 255,order: 1}, 
{title: 'E-mail', field: 'email',type: 'text',limit: 255,order: 2},
{title: 'Пароль', field: 'password',type: 'text',limit: 255,order: 3},
{title: 'Тип пользователя', field: 'spt_users_type', type: 'select', url:'/apps/spr_utype/list',limit: 0,order: 4},
{title: 'Телефон', field: 'spt_user_mobile', type: 'text',limit: 100,order: 5},
{title: 'Статус', field: 'spt_users_status', type: 'select', url:'/apps/spr_status/list',limit: 0,order: 6},
{title: 'Комментарий', field: 'spt_user_comment',type: 'text',limit: 1000,order: 7},
{title: 'ОО', field: 'spt_oo_id', type: 'select2', url:'/apps/spr_oo/list',limit: 0,order: 8},
]";
     $buttons[1]['method'] = 'POST';
     $buttons[1]['position'] = 'top';
     $buttons[1]['parametrs'] = '';
     $buttons[1]['variant'] = 'flat';
     $buttons[1]['color'] = 'primary';


 }

            if ($request->page_name == 'SprLogs') {

                $buttons[0]['name'] = 'Редактировать';
                $buttons[0]['icon'] = 'clarity:edit-line';
                $buttons[0]['url'] = '/apps/spr_log/update';
                $buttons[0]['form_definition'] = "[
{title: 'ID', field: 'id_login', type: 'text',limit: 255, order: 1},
{title: 'Название', field: 'user_name', type: 'text',limit: 255, order: 2},
]";
                $buttons[0]['method'] = 'POST';
                $buttons[0]['position'] = 'row';
                $buttons[0]['parametrs'] = 'id_login';
                $buttons[0]['variant'] = 'outlined';
                $buttons[0]['color'] = 'success';
            }
            return json_encode( $buttons);
        }



    }




    public function getGuideCols(Request $request)
    {
       //         //название иконка урл метод список параметров
        if (!is_null($request->page_name)) {

            if ($request->page_name == 'UserType') {

                $col[0]['name'] ='Уровень доступа';
                $col[0]['field'] = 'spt_users_type_name';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Статус';
                $col[1]['field'] = 'spt_users_type_status_txt';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Комментарий';
                $col[2]['field'] = 'spt_users_type_comment';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Суперадминистратор';
                $col[3]['field'] = 'spt_users_type_admin';
                $col[3]['order'] = '4';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Сточные воды (S1)';
                $col[4]['field'] = 'spt_users_type_s1';
                $col[4]['order'] = '5';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='СПТ/тестирование (S2)';
                $col[5]['field'] = 'spt_users_type_s2';
                $col[5]['order'] = '6';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='СПТ/индивидуальные результаты/ итог по классу/итоговый отчет/общая аналитика (S3)';
                $col[6]['field'] = 'spt_users_type_s3';
                $col[6]['order'] = '7';
                $col[6]['textclass'] = ' text-base';

                $col[7]['name'] ='ПМО (S4)';
                $col[7]['field'] = 'spt_users_type_s4';
                $col[7]['order'] = '8';
                $col[7]['textclass'] = ' text-base';

                $col[8]['name'] ='Прибывшие (S5)';
                $col[8]['field'] = 'spt_users_type_s5';
                $col[8]['order'] = '9';
                $col[8]['textclass'] = ' text-base';

                $col[9]['name'] ='Инструкции (S6)';
                $col[9]['field'] = 'spt_users_type_s6';
                $col[9]['order'] = '10';
                $col[9]['textclass'] = ' text-base';

                $col[10]['name'] ='Сообщения (S7)';
                $col[10]['field'] = 'spt_users_type_s7';
                $col[10]['order'] = '11';
                $col[10]['textclass'] = ' text-base';

                $col[11]['name'] ='Администрирование (S8)';
                $col[11]['field'] = 'spt_users_type_s8';
                $col[11]['order'] = '12';
                $col[11]['textclass'] = ' text-base';

                $col[12]['name'] ='Пользователи (S9)';
                $col[12]['field'] = 'spt_users_type_s9';
                $col[12]['order'] = '13';
                $col[12]['textclass'] = ' text-base';

                $col[13]['name'] ='Профилактика (S10)';
                $col[13]['field'] = 'spt_users_type_s10';
                $col[13]['order'] = '14';
                $col[13]['textclass'] = ' text-base';

                $col[14]['name'] ='Доступ ко всем ОО (S11)';
                $col[14]['field'] = 'spt_users_type_s11';
                $col[14]['order'] = '15';
                $col[14]['textclass'] = ' text-base';


            }

            if ($request->page_name == 'UserPost') {

                $col[0]['name'] ='Должность';
                $col[0]['field'] = 'spt_doljn_name';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Статус';
                $col[1]['field'] = 'spt_doljn_status_txt';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Комментарий';
                $col[2]['field'] = 'spt_doljn_comment';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

            }
            if ($request->page_name == 'SprScales') {
                /*
                 * action list
                 */
                $col[0]['name'] ='Шкала';
                $col[0]['field'] = 'spt_scale_name';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Шкала';
                $col[1]['field'] = 'spt_scale_name_full';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';



                $col[2]['name'] ='Статус';
                $col[2]['field'] = 'spt_scale_status_txt';
                $col[2]['order'] = '4';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Комментарий';
                $col[3]['field'] = 'spt_scale_comment';
                $col[3]['order'] = '5';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Фактор';
                $col[4]['field'] = 'spt_scale_faktor_txt';
                $col[4]['order'] = '3';
                $col[4]['textclass'] = ' text-base';
            }

            if ($request->page_name == 'SprQuestions') {


                $col[0]['name'] ='Номер вопроса';
                $col[0]['field'] = 'spt_q_id_txt';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Вопрос';
                $col[1]['field'] = 'spt_q_text';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Вариант';
                $col[2]['field'] = 'spt_q_id_var_txt';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Шкала';
                $col[3]['field'] = 'spt_q_type_txt';
                $col[3]['order'] = '4';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Фактор';
                $col[4]['field'] = 'spt_q_faktor_txt';
                $col[4]['order'] = '5';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='Сортировка';
                $col[5]['field'] = 'spt_q_order';
                $col[5]['order'] = '6';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='Статус';
                $col[6]['field'] = 'spt_q_status_txt';
                $col[6]['order'] = '7';
                $col[6]['textclass'] = ' text-base';




            }
            if ($request->page_name == 'SprStans') {

                $col[0]['name'] ='СТЭН';
                $col[0]['field'] = 'spt_stan_name';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Тип теста';
                $col[1]['field'] = 'spt_stan_test_type_txt';
                $col[1]['order'] = '3';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Статус';
                $col[2]['field'] = 'spt_stan_status_txt';
                $col[2]['order'] = '8';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Комментарий';
                $col[3]['field'] = 'spt_stan_comment';
                $col[3]['order'] = '7';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Шкала';
                $col[4]['field'] = 'spt_stan_scale_txt';
                $col[4]['order'] = '2';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='Пол';
                $col[5]['field'] = 'spt_stan_sex_txt';
                $col[5]['order'] = '4';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='MIN';
                $col[6]['field'] = 'spt_stan_low';
                $col[6]['order'] = '5';
                $col[6]['textclass'] = ' text-base';

                $col[7]['name'] ='MAX';
                $col[7]['field'] = 'spt_stan_hi';
                $col[7]['order'] = '6';
                $col[7]['textclass'] = ' text-base';
            }

            if ($request->page_name == 'SprUser_access') {

                $col[0]['name'] ='ФИО';
                $col[0]['field'] = 'spt_access_name';
                $col[0]['order'] = '2';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Должность';
                $col[1]['field'] = 'spt_access_post_txt';
                $col[1]['order'] = '3';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Статус';
                $col[2]['field'] = 'spt_access_status_txt';
                $col[2]['order'] = '11';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Комментарий';
                $col[3]['field'] = 'spt_access_comment';
                $col[3]['order'] = '10';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Дата';
                $col[4]['field'] = 'spt_access_date';
                $col[4]['order'] = '4';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='OO_id';
                $col[5]['field'] = 'spt_access_oo_id';
                $col[5]['order'] = '5';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='id_user';
                $col[6]['field'] = 'spt_access_user_id';
                $col[6]['order'] = '7';
                $col[6]['textclass'] = ' text-base';

                $col[7]['name'] ='Email';
                $col[7]['field'] = 'spt_access_email';
                $col[7]['order'] = '9';
                $col[7]['textclass'] = ' text-base';

                $col[8]['name'] ='OO';
                $col[8]['field'] = 'spt_access_oo_id_txt';
                $col[8]['order'] = '6';
                $col[8]['textclass'] = ' text-base';

                $col[9]['name'] ='Oкруг';
                $col[9]['field'] = 'okrug_name';
                $col[9]['order'] = '8';
                $col[9]['textclass'] = ' text-base';

                $col[10]['name'] ='ID';
                $col[10]['field'] = 'spt_access_id';
                $col[10]['order'] = '1';
                $col[10]['textclass'] = ' text-base';
            }


 if ($request->page_name == 'SprOO_list') {

     $col[0]['name'] ='ID';
     $col[0]['field'] = 'msk_oo_id';
     $col[0]['order'] = '1';
     $col[0]['textclass'] = ' text-base';

     $col[1]['name'] ='ОО';
     $col[1]['field'] = 'msk_oo_name';
     $col[1]['order'] = '2';
     $col[1]['textclass'] = ' text-base';

     $col[2]['name'] ='Статус';
     $col[2]['field'] = 'msk_oo_block_txt';
     $col[2]['order'] = '3';
     $col[2]['textclass'] = ' text-base';

     $col[3]['name'] ='Комментарий';
     $col[3]['field'] = 'msk_oo_comment';
     $col[3]['order'] = '4';
     $col[3]['textclass'] = ' text-base';

     $col[4]['name'] ='Адрес';
     $col[4]['field'] = 'msk_oo_adres';
     $col[4]['order'] = '5';
     $col[4]['textclass'] = ' text-base';

     $col[5]['name'] ='Телефон';
     $col[5]['field'] = 'msk_oo_phone';
     $col[5]['order'] = '6';
     $col[5]['textclass'] = ' text-base';


     $col[6]['name'] ='Email';
     $col[6]['field'] = 'msk_oo_email';
     $col[6]['order'] = '7';
     $col[6]['textclass'] = ' text-base';

     $col[7]['name'] ='Округ';
     $col[7]['field'] = 'id_msk_okrug_txt';
     $col[7]['order'] = '8';
     $col[7]['textclass'] = ' text-base';

     $col[8]['name'] ='МРСД';
     $col[8]['field'] = 'msk_oo_mrsd_txt';
     $col[8]['order'] = '9';
     $col[8]['textclass'] = ' text-base';

     $col[9]['name'] ='ekis_id';
     $col[9]['field'] = 'ekis_id';
     $col[9]['order'] = '10';
     $col[9]['textclass'] = ' text-base';

     $col[10]['name'] ='ОФЕР';
     $col[10]['field'] = 'offer';
     $col[10]['order'] = '11';
     $col[10]['textclass'] = ' text-base';

     $col[11]['name'] ='Не участвует в СПТ';//0-да
     $col[11]['field'] = 'no_spt_txt';
     $col[11]['order'] = '12';
     $col[11]['textclass'] = ' text-base';
 }

            if ($request->page_name == 'SprUser_oo') {

                $col[0]['name'] ='ID';
                $col[0]['field'] = 'spt_users_oo_id';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Пользователь';
                $col[1]['field'] = 'spt_users_oo_uid_txt';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='ID_EKIS';
                $col[2]['field'] = 'spt_users_oo_ekis';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='ID_OO';
                $col[3]['field'] = 'spt_users_oo_bd_id_txt';
                $col[3]['order'] = '4';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Статус';
                $col[4]['field'] = 'spt_users_oo_status_txt';
                $col[4]['order'] = '5';
                $col[4]['textclass'] = ' text-base';


            }
            if ($request->page_name == 'SprUsers_list') {
                $col[0]['name'] ='ID';
                $col[0]['field'] = 'spt_user_id';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Пользователь';
                $col[1]['field'] = 'name';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='email';
                $col[2]['field'] = 'email';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='Тип пользователя';
                $col[3]['field'] = 'spt_users_type_txt';
                $col[3]['order'] = '4';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Статус';
                $col[4]['field'] = 'spt_users_status_txt';
                $col[4]['order'] = '5';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='Телефон';
                $col[5]['field'] = 'spt_user_mobile';
                $col[5]['order'] = '6';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='OO';
                $col[6]['field'] = 'spt_oo_id_txt';
                $col[6]['order'] = '7';
                $col[6]['textclass'] = ' text-base';

            }
            if ($request->page_name == 'SprLogs') {
                $col[0]['name'] ='ID';
                $col[0]['field'] = 'id_login';
                $col[0]['order'] = '1';
                $col[0]['textclass'] = ' text-base';

                $col[1]['name'] ='Пользователь';
                $col[1]['field'] = 'user_name';
                $col[1]['order'] = '2';
                $col[1]['textclass'] = ' text-base';

                $col[2]['name'] ='Логин';
                $col[2]['field'] = 'login_log';
                $col[2]['order'] = '3';
                $col[2]['textclass'] = ' text-base';

                $col[3]['name'] ='IP';
                $col[3]['field'] = 'IP_adr';
                $col[3]['order'] = '4';
                $col[3]['textclass'] = ' text-base';

                $col[4]['name'] ='Пароль';
                $col[4]['field'] = 'passwd_log';
                $col[4]['order'] = '5';
                $col[4]['textclass'] = ' text-base';

                $col[5]['name'] ='Дата';
                $col[5]['field'] = 'time_login';
                $col[5]['order'] = '6';
                $col[5]['textclass'] = ' text-base';

                $col[6]['name'] ='Блокировка';
                $col[6]['field'] = 'block_log';
                $col[6]['order'] = '7';
                $col[6]['textclass'] = ' text-base';

                $col[7]['name'] ='USER_ID';
                $col[7]['field'] = 'id_user_log';
                $col[7]['order'] = '8';
                $col[7]['textclass'] = ' text-base';
            }
            return json_encode( $col);
        }
    }


}
