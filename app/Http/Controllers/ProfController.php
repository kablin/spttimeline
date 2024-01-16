<?php

namespace App\Http\Controllers;

use App\Models\Spt_check;
use App\Models\spt_actions;
use App\Models\spt_monitoring;
use App\Models\spt_prof_weeks;
use App\Models\spt_prof_check;
use App\Models\spt_prof_check_list;
use App\Models\spt_users_oo;
use App\Models\spt_users_type;
use App\Models\spt_prof_file;
use App\Models\spt_prof_actions_type;
use App\Models\spt_navigator_actions;
use App\Models\Spt_check_question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
//use mysql_xdevapi\Collection;
use Illuminate\Support\Collection;


//use Illuminate\Support\Facades\Log;


class ProfController extends Controller
{
    private $image_ext = ['jpg', 'jpeg', 'png', 'gif'];
    private $audio_ext = ['mp3', 'ogg', 'mpga'];
    private $video_ext = ['mp4', 'mpeg'];
    private $document_ext = ['doc', 'docx', 'pdf', 'odt'];

    private function allExtensions()
    {
        return array_merge($this->image_ext, $this->audio_ext, $this->video_ext, $this->document_ext);
    }
    private function getType($ext)
    {
        if (in_array($ext, $this->image_ext)) {
            return 'image';
        }

        if (in_array($ext, $this->audio_ext)) {
            return 'audio';
        }

        if (in_array($ext, $this->video_ext)) {
            return 'video';
        }

        if (in_array($ext, $this->document_ext)) {
            return 'document';
        }
    }

  /*  public function __construct()
    {
        $this->middleware('auth');
    }
*/
    public function storeThemeFile(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
        $t_id = $request->theme_id;
        $uid = auth()->user()->spt_user_id;
        $uooid = get_user_oo($uid);
        $user_year_id = get_year_now();
        $ft = date('dMYHis');
        $max_size = (int)ini_get('upload_max_filesize') * 1000;
        $all_ext = implode(',', $this->allExtensions());

            $file = $request->file('0');
            $ext = $file->getClientOriginalExtension();
            $type = $this->getType($ext);

            if (!is_null($file)) {

                $Checktheme_file = spt_prof_file::where('spt_prof_file_oo_id', '=', $uooid)->where('spt_prof_file_theme_id', '=', $t_id)->where('spt_prof_file_year_id', '=', $user_year_id)->where('spt_prof_file_status', '=', '1')->first();
                if (!is_null($Checktheme_file)) {
                    // обнуляем запись
                    $Checktheme_file->spt_prof_file_status = '2';
                    $Checktheme_file->spt_prof_file_editor = $uid;
                    $Checktheme_file->update();
                    $data['action'] = 'файл аннулирован';
                }


                if (Storage::putFileAs('/public/files/' . $type . '/', $file, 'file' . $ft . '.' . $ext)) {

                    $adr = '/storage/files/' . $type . '/file' . $ft . '.' . $ext;

                    $Proffile = new spt_prof_file;
                    $Proffile->spt_prof_file_year_id = $user_year_id;
                    $Proffile->spt_prof_file_oo_id = $uooid;
                    $Proffile->spt_prof_file_theme_id = $t_id;
                    $Proffile->spt_prof_file_status = '1';
                    $Proffile->spt_prof_file_adr = $adr;
                    $Proffile->spt_prof_file_creator = $uid;
                    $Proffile->save();
                    $data['ok'] = 'файл сохранен';

                }
            }else {

                $data['ERROR'] = 'файл не передан';
            }

            return json_encode($data);
        }
    }
    public function getThemeFile(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
            $t_id = $request->theme_id;
            $year_id = get_year_now();
            $retj = '';
            $user_oo = get_user_oo(auth()->user()->spt_user_id);
            if (!is_null($t_id) and !is_null($year_id) and !is_null($user_oo)) {
                $Checktheme_file = spt_prof_file::where('spt_prof_file_oo_id', '=', $user_oo)->where('spt_prof_file_theme_id', '=', $t_id)->where('spt_prof_file_year_id', '=', $year_id)->where('spt_prof_file_status', '=', '1')->first();
                if (!is_null($Checktheme_file)) {
                    //SHOW
                    $retj = $Checktheme_file->spt_prof_file_adr;
                    $loaded = 1;
                } else {
                    $retj = '';
                    $loaded = 0;
                    $data['ERROR'] = 'файл не загружен';
                }
                $data['loaded'] = $loaded;
                $data['file_link'] = $retj;
            } else {

                $data['ERROR'] = 'не переданы данные';
            }
        } else {

            $data['ERROR'] = 'Требуется авторизация';
        }

        return json_encode($data);
    }
//чек-лист
    public function storeCheckList(Request $request)
    {
        //if
        //$user_oo = get_user_oo(auth()->user()->spt_user_id);
        if (!is_null(auth()->user()->spt_user_id)) {
            $user_oo = get_user_oo(auth()->user()->spt_user_id);


            //   Log::info($request);
            //   Log::info($request->input());

            $Checklist_info = spt_prof_check_list::where('spt_prof_check_list_oo_id', '=', $user_oo)->first();
            if (!is_null($Checklist_info)) {
                //UPDATE
                $Checklist_info->editor = auth()->user()->spt_user_id;
                $Checklist_info->spt_prof_check_list_json = json_encode($request->input());
                $Checklist_info->update();
                $data['ok'] = 'Данные обновлены';

            } else {
                //STORE
                $data['info'] = 'ДАнные сохранены';
                $uooid = 0;
                $uid = 0;
                $st = 1;
                if (!is_null(auth()->user()->spt_user_id)) {
                    $uid = auth()->user()->spt_user_id;
                    $uooid = get_user_oo($uid);
                    $user_year_id = get_year_now();
                    //

                    $Profcheck = new spt_prof_check_list;
                    $Profcheck->spt_prof_check_list_year_id = $user_year_id;
                    $Profcheck->spt_prof_check_list_oo_id = $uooid;
                    $Profcheck->spt_prof_check_list_status = $st;
                    $Profcheck->spt_prof_check_list_sum = 0;
                    $Profcheck->creator = $uid;
                    $Profcheck->spt_prof_check_list_json = json_encode($request->input());
                    $Profcheck->save();
                    $data['ok'] = 'Данные добавлены';


                } else {

                    $data['ERROR'] = 'Требуется авторизация';
                }
            }

        } else {
            $data['ERROR'] = 'не получены параметры';

        }

return json_encode($data);
    }
    public function getProfCheckList(Request $request)
    {
        $data = spt_prof_check::where('status','=','1')
        //select('id','npp_id',	'section',	'section_name',	'q_number',	'checkbox_id',	'q_name',	'q_type',	'q_sel_type',	'q_check_type',	'numbername',	'date_field',	'date_add_id',	'txt_field',	'txt_add_id',	'status')
           ->where('spt_prof_check.deleted_at',null)
            ->orderby('npp_id')
        ->get();
        return json_encode($data);
    }

    public function getProfCheckListToFill() //Request $request
    {

        if (!is_null(auth()->user()->spt_user_id)) {
            $year_id = get_year_now();
             //auth()->user()->spt_user_id;
            $user_oo = get_user_oo(auth()->user()->spt_user_id);
            $data = spt_prof_check_list::where('spt_prof_check_list.spt_prof_check_list_oo_id', '=', $user_oo)
                //select('id','npp_id',	'section',	'section_name',	'q_number',	'checkbox_id',	'q_name',	'q_type',	'q_sel_type',	'q_check_type',	'numbername',	'date_field',	'date_add_id',	'txt_field',	'txt_add_id',	'status')
                ->where('spt_prof_check_list.deleted_at', null)
                ->where('spt_prof_check_list.spt_prof_check_list_year_id','=', $year_id)
                ->orderby('spt_prof_check_list_id')
                ->first();
            return json_encode($data);
        }
    }

    //навигатор
    public function getNavigatorList(Request $request)
    {
       // Темы профилактических недель spt_prof_themes

        $data = spt_prof_weeks::select('spt_prof_weeks_id','spt_prof_weeks_theme_id','spt_prof_weeks_year_id','spt_prof_weeks_name_short','spt_prof_weeks_name_full','spt_prof_weeks_date1', 'spt_prof_weeks_date2', 'spt_prof_weeks_date_active1', 'spt_prof_weeks_date_active2', 'spt_prof_weeks_npp','spt_prof_weeks_values', 'spt_prof_weeks_go', 'spt_prof_weeks_for', 'spt_prof_weeks_for_chn','spt_prof_weeks_for_par', 'spt_prof_weeks_for_ped','spt_prof_themes_name_full','spt_prof_themes_name',
            'spt_prof_weeks_link1_name','spt_prof_weeks_link2_name','spt_prof_weeks_link3_name','spt_prof_weeks_link1','spt_prof_weeks_link2','spt_prof_weeks_link3')
            ->LEFTJOIN('spt_prof_themes', 'spt_prof_weeks.spt_prof_weeks_theme_id', '=', 'spt_prof_themes.spt_prof_themes_id')
            ->where('spt_prof_weeks_status','=','1')
            ->where('spt_prof_weeks.deleted_at',null)
            ->orderby('spt_prof_weeks_npp');
        //    if($request->input('spt_prof_weeks_npp')) $data = $data->where('spt_prof_weeks_npp',$request->input('spt_prof_weeks_npp'));
        if($request->input('spt_prof_weeks_id')) $data = $data->where('spt_prof_weeks_id',$request->input('spt_prof_weeks_id'));
            $data = $data->get();
        return json_encode($data);

        // Недели по темам spt_prof_weeks

        //array_push($data,$dataj);
      //  return json_encode($data);
    }
    public function getNavigatorWeeksList(Request $request)
    {
        $data = DB::table('spt_prof_weeks')
            ->select('spt_prof_weeks_name_short as name', 'spt_prof_weeks_id as id')
            ->where ('spt_prof_weeks_status','=','1')
            ->orderby('spt_prof_weeks_id')
            ->get();
        return json_encode($data);
    }
    public function getNavigatorThemesList(Request $request)
    {
        $data = DB::table('spt_prof_themes')
            ->select('spt_prof_themes_name as name', 'spt_prof_themes_id as id')
            ->where ('spt_prof_themes_status','=','1')
            ->orderby('spt_prof_themes_id')
            ->get();
        return json_encode($data);
    }
    public function getNavigatorActionsList(Request $request)
    {
        //spt_actions_week_id и ooid
        $user_week = $request->spt_actions_week_id;
        $user_oo = $request->ooid;
        if (!is_null($user_week) and !is_null($user_oo)) {
            $currentPage = $request->get('currentPage');
            $perPage = $request->get('perPage');

            $data = spt_actions::where('spt_actions.deleted_at', null)
                ->select('spt_actions_id',
                    'spt_actions_theme_id',
                    'spt_actions_type_id',
                    'spt_actions_week_id',
                    'spt_actions_year_id',
                    'spt_actions_file_exist',
                    'spt_actions_file_name',
                    'spt_actions_name_full',
                    'spt_actions_date1' ,
                    'spt_actions_date2' ,
                    'spt_actions_status',
                    'spt_actions_link_1',
                    'spt_actions_link_2',
                    'spt_actions_link_3' ,
                    'spt_actions_comment',
                    'spt_actions_k1',
                    'spt_actions_k2',
                    'spt_actions_k3',
                    'spt_actions_k4',
                    'spt_actions_k5',
                    'spt_actions_k6',
                    'spt_actions_k7',
                    'spt_actions_k8',
                    'spt_actions_k9',
                    'spt_actions_k10',
                    'spt_actions_k11',
                    'spt_actions_k12',
                    'spt_actions_c1',
                    'spt_actions_c2',
                    'spt_actions_c3',
                    'spt_actions_c4',
                    'spt_actions_c5',
                    'spt_actions_oo_id',
                    'spt_spr_act_status_name as spt_actions_status_txt')
                ->LEFTJOIN('spt_spr_act_status', 'spt_actions.spt_actions_status', '=', 'spt_spr_act_status.spt_spr_act_status_id')
                ->where('spt_actions_week_id', '=', $user_week)
                ->where('spt_actions_oo_id', '=', $user_oo)
                //->orderby('spt_actions_id')
                ->orderby('spt_actions_id')->paginate($perPage,['*'],null,$currentPage);
                //->get();
            //$data['ok'] = '1';
        } else {
            $data['ERROR'] = 'не получены параметры';

        }
        return json_encode($data);
    }
    public function storeNavigatorAction(Request $request)
    {
        //spt_actions_week_id и ooid
        $user_week = $request->spt_actions_week_id;
        $user_oo = $request->ooid;
        if (!is_null($user_week) and !is_null($user_oo)) {

            $Week_info = spt_prof_weeks::where('spt_prof_weeks_id','=', $user_week)->first();
            $user_year_id = $Week_info->spt_prof_weeks_year_id;
            $user_theme_id = $Week_info->spt_prof_weeks_theme_id;
$st = 1;
            if (!is_null($request->spt_actions_link_1)||!is_null($request->spt_actions_link_2)||!is_null($request->spt_actions_link_3)){
    $st = 2;
}

            $Action = new spt_actions;
            $Action->spt_actions_year_id = $user_year_id;
            $Action->spt_actions_week_id = $user_week;
            $Action->spt_actions_theme_id = $user_theme_id;
            $Action->spt_actions_oo_id = $user_oo;
            $Action->spt_actions_status = $st;
            $Action->spt_actions_date1 = $request->spt_actions_date1;
            $Action->spt_actions_type_id =  $request->spt_actions_type_id;
            $Action->spt_actions_name_full=  $request->spt_actions_name_full;
            $Action->spt_actions_link_1=  $request->spt_actions_link_1;
            $Action->spt_actions_link_2=  $request->spt_actions_link_2;
            $Action->spt_actions_link_3=  $request->spt_actions_link_3;
            $Action->spt_actions_k1=  $request->spt_actions_k1;
            $Action->spt_actions_k2=  $request->spt_actions_k2;
            $Action->spt_actions_k3=  $request->spt_actions_k3;
            $Action->spt_actions_k4=  $request->spt_actions_k4;
            $Action->spt_actions_k5=  $request->spt_actions_k5;
            $Action->spt_actions_k6=  $request->spt_actions_k6;
            $Action->spt_actions_k7=  $request->spt_actions_k7;
            $Action->spt_actions_k8=  $request->spt_actions_k8;
            $Action->spt_actions_k9=  $request->spt_actions_k9;
            $Action->spt_actions_k10=  $request->spt_actions_k10;
            $Action->spt_actions_k11=  $request->spt_actions_k11;
            $Action->spt_actions_k12=  $request->spt_actions_k12;
            $Action->spt_actions_c1=  $request->spt_actions_c1;
            $Action->spt_actions_c2=  $request->spt_actions_c2;
            $Action->spt_actions_c3=  $request->spt_actions_c3;
            $Action->spt_actions_c4=  $request->spt_actions_c4;
            $Action->spt_actions_c5=  $request->spt_actions_c5;
            $Action->save();
            $data['ok'] = 'ДАнные обновлены';
            
            
}else {
            $data['ERROR'] = 'не получены параметры';

        }
        
return json_encode($data);
}
    public function updNavigatorAction(Request $request)
    {
        //spt_actions_id
        $a_id = $request->spt_actions_id;
        if (!is_null($a_id)) {

            $st = 1;
            if (!is_null($request->spt_actions_link_1)||!is_null($request->spt_actions_link_2)||!is_null($request->spt_actions_link_3)){
                $st = 2;
            }

            $Action = spt_actions::where('spt_actions_id', $a_id)->first();
            //$Action->spt_actions_year_id = $user_year_id;
            //$Action->spt_actions_week_id = $user_week;
            //$Action->spt_actions_theme_id = $user_theme_id;
            //$Action->spt_actions_oo_id = $user_oo;
            $Action->spt_actions_status = $st;
            $Action->spt_actions_date1 = $request->spt_actions_date1;
            $Action->spt_actions_type_id =  $request->spt_actions_type_id;
            $Action->spt_actions_name_full=  $request->spt_actions_name_full;
            $Action->spt_actions_link_1=  $request->spt_actions_link_1;
            $Action->spt_actions_link_2=  $request->spt_actions_link_2;
            $Action->spt_actions_link_3=  $request->spt_actions_link_3;
            $Action->spt_actions_k1=  $request->spt_actions_k1;
            $Action->spt_actions_k2=  $request->spt_actions_k2;
            $Action->spt_actions_k3=  $request->spt_actions_k3;
            $Action->spt_actions_k4=  $request->spt_actions_k4;
            $Action->spt_actions_k5=  $request->spt_actions_k5;
            $Action->spt_actions_k6=  $request->spt_actions_k6;
            $Action->spt_actions_k7=  $request->spt_actions_k7;
            $Action->spt_actions_k8=  $request->spt_actions_k8;
            $Action->spt_actions_k9=  $request->spt_actions_k9;
            $Action->spt_actions_k10=  $request->spt_actions_k10;
            $Action->spt_actions_k11=  $request->spt_actions_k11;
            $Action->spt_actions_k12=  $request->spt_actions_k12;
            $Action->spt_actions_c1=  $request->spt_actions_c1;
            $Action->spt_actions_c2=  $request->spt_actions_c2;
            $Action->spt_actions_c3=  $request->spt_actions_c3;
            $Action->spt_actions_c4=  $request->spt_actions_c4;
            $Action->spt_actions_c5=  $request->spt_actions_c5;
            $Action->update();
            $data['ok'] = 'ДАнные обновлены';
        }else {
            $data['ERROR'] = 'не получены параметры';

        }
        return json_encode($data);
    }
    public function NavigatorReportActions(Request $request)
    {

        $dataa=[];
        $datas=[];
        $datae=[];
        $datal=[];
        $t_id = $request->theme_id;//неделя!!
        $year_id  = get_year_now();
        $user_oo = get_user_oo(auth()->user()->spt_user_id);
        if (!is_null($t_id)) {
            $Checklist_info = spt_navigator_actions::where('spt_navigator_actions_oo_id','=', $user_oo)->where('spt_navigator_actions_week_id','=', $t_id)->where('spt_navigator_actions_year_id','=', $year_id)->where('spt_navigator_actions_status','=', '1')->first();
            if (!is_null($Checklist_info)) {
                //SHOW
                $retj = $Checklist_info->spt_navigator_actions_json;
            } else {

                //SHOW FAKE
               $datal['link1'] = '';
                $datal['link2'] = '';
                $datal['link3'] = '';

                $dataep = spt_prof_actions_type::where('spt_prof_actions_type_status', '=', '1')->where('deleted_at', '=', null)->get();
                foreach ($dataep as $datap) {
                    $datae[($datap['spt_prof_actions_type_id'])] = array('id_txt' => $datap['spt_prof_actions_type_name'], 'num' => 0);
                }


                $datas['1'] = array('g_name' => '1','group' => '1-4 классы', 'num_pupils' => 0, 'num_events' => 0);
                $datas['2'] = array('g_name' => '2','group' => '5-9 классы', 'num_pupils' => 0, 'num_events' => 0);
                $datas['3'] = array('g_name' => '3','group' => '10-11 классы', 'num_pupils' => 0, 'num_events' => 0);
                $datas['4'] = array('g_name' => '4','group' => '1-5 курс', 'num_pupils' => 0, 'num_events' => 0);

                $output['structure'] = $datas;
                $output['events'] = $datae;
                $output['links'] = $datal;
               $retj = json_encode($output);
            }


        } else {

            $dataa['ERROR'] = 'не получены параметры';
            $retj = json_encode($dataa);
        }
         ///   $output['alarm'] =  $dataa;
      //      $output['structure'] = $datas;
      //      $output['events'] = $datae;
      //      $output['links'] = $datal;
        return $retj ;
    }

        public function storeNavigatorReportActions(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
            $user_oo = get_user_oo(auth()->user()->spt_user_id);
            $t_id = $request->theme_id;//week!!!!
            $year_id  = get_year_now();
            $Week_info = spt_prof_weeks::where('spt_prof_weeks_id','=', $t_id)->first();
            $theme_id = $Week_info->spt_prof_weeks_theme_id;

            $Checklist_info = spt_navigator_actions::where('spt_navigator_actions_oo_id','=', $user_oo)->where('spt_navigator_actions_week_id','=', $t_id)->where('spt_navigator_actions_year_id','=', $year_id)->where('spt_navigator_actions_status','=', '1')->first();
            if (!is_null($Checklist_info)) {
                //UPDATE
                $Checklist_info->editor = auth()->user()->spt_user_id;
//                $Checklist_info->spt_navigator_actions_json = json_encode($request->input());
                $Checklist_info->spt_navigator_actions_json = $request->getContent();
                $Checklist_info->spt_navigator_actions_json3 =  json_encode(json_decode($request->getContent(), true)['links']);
                $Checklist_info->spt_navigator_actions_json2 =  json_encode(json_decode($request->getContent(), true)['events']);
                $Checklist_info->spt_navigator_actions_json1 =  json_encode(json_decode($request->getContent(), true)['structure']);//['_rawValue']
                $Checklist_info->update();
                $data['ok'] = 'Данные обновлены';

            } else {
                //STORE
                $data['info'] = 'Данные сохранены';
                $uooid = 0;
                $uid = 0;
                $st = 1;
                if (!is_null(auth()->user()->spt_user_id)) {
                    $uid = auth()->user()->spt_user_id;
                    $uooid = get_user_oo($uid);
                    $user_year_id = get_year_now();


                    $Checklist_info = new spt_navigator_actions;
                    $Checklist_info->spt_navigator_actions_theme_id = $theme_id;
                    $Checklist_info->spt_navigator_actions_week_id = $t_id;
                    $Checklist_info->spt_navigator_actions_year_id = $user_year_id;
                    $Checklist_info->spt_navigator_actions_oo_id = $uooid;
                    $Checklist_info->spt_navigator_actions_status = $st;
                    $Checklist_info->creator = $uid;
                    $Checklist_info->spt_navigator_actions_json =  $request->getContent();//json_encode($request->getContent(),JSON_UNESCAPED_UNICODE);
                    $Checklist_info->spt_navigator_actions_json3 =  json_encode(json_decode($request->getContent(), true)['links']);
                    $Checklist_info->spt_navigator_actions_json2 =  json_encode(json_decode($request->getContent(), true)['events']);
                   $Checklist_info->spt_navigator_actions_json1 =  json_encode(json_decode($request->getContent(), true)['structure']);//['_rawValue']

                    //$Profcheck->spt_navigator_actions_json = json_encode($request->input());
                    $Checklist_info->save();
                    $data['ok'] = 'Данные добавлены';

                }
            }
        } else {
            $data['ERROR'] = 'не получены параметры';

        }
        return json_encode($data);
    }


    public function getSptCheckList(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
            $uid = auth()->user()->spt_user_id;
            $data = Spt_check_question::select('spt_check_question_id', 'spt_check_question_npp', 'spt_check_question_main', 'spt_check_question_control_date')
                ->where('spt_check_question_status', '=', '1')
                ->where('spt_check_question_u_year', '=', get_year_now())
                ->where('spt_check_question_razdel', '=', '1')
                ->orderby('spt_check_question_npp')
                ->get();

            $output['questions'] = $data;


            $uooid = get_user_oo($uid);

            $data = Spt_check::select('spt_check_question', 'spt_check_date', 'spt_check_status')
                ->where('spt_check_status', '=', '1')
                ->where('spt_check_u_year', '=', get_year_now())
                ->where('spt_check_oo', '=', $uooid)
                ->orderby('spt_check_question')
                ->get();

            $output['answers'] = $data;

        } else {
            $output['error'] = "нет данных";
        }

        return json_encode($output);

    }
    public function storeSptCheckList(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
            $uid = auth()->user()->spt_user_id;
            $uooid = get_user_oo($uid);
            $res = new Collection;
            $res = json_decode($request->getContent());
            $output['answers'] = $res;
            foreach ($res as $k => $v) {
                if ($v == false) {$st = 0;} else {
                    {$st = 1;}
                } ;

                $sres = Spt_check::where('spt_check_u_year',get_year_now())
                    ->where('spt_check_question',$k) ->where('spt_check_oo',$uooid)->first();
                if (!$sres) {
                    $Check = new Spt_check;
                    $Check->spt_check_user = $uid;
                    $Check->spt_check_u_year = get_year_now();
                    $Check->spt_check_date = date('Y-m-d H:m:i');
                    $Check->spt_check_status = $st;
                    $Check->spt_check_oo = $uooid;
                    $Check->spt_check_question = $k;
                    $Check->save();
                } else {

                    $sres->spt_check_user = $uid;
                    $sres->spt_check_u_year = get_year_now();
                    $sres->spt_check_date = date('Y-m-d H:m:i');
                    $sres->spt_check_status = $st;
                    $sres->spt_check_oo = $uooid;
                    $sres->spt_check_question = $k;
                    $sres->update();

                }
            }

        }else {
            $output['test'] = "тестовый ответ";
        }
        return json_encode($output);
    }

}
