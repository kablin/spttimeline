<?php

namespace App\Http\Controllers;

use App\Models\Klasses;
use App\Models\Spt_check;
use App\Models\Spt_check_question;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use App\Models\spt_waters;
use Illuminate\Http\Request;

//use Request;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

$statusObj = [['title' => 'Pending', 'class' => 'bg-label-warning'],
    ['title' => 'Pending', 'class' => 'bg-label-success'],
    ['title' => 'Pending', 'class' => 'bg-label-secondary']
];

class WaterController extends Controller
{
  //  public function index()
  //  {
        // return view('welcome');
  //      return view('content.waters.waters-list');//->with(['Checkw'=>$Checkw]);
  //  }
    public function paginate($items, $perPage=20 , $page=null , $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
    public function SetF6Link(Request $request)
    {
        $user_oo = 0;

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $user_oo = get_user_oo($userId);
        }
        if (!is_null($request->params['F6LINK'])) {

            $spt_f6 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_question','=','10')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $user_oo)
                ->first();
            $ldate = date('Y-m-d H:i:s');
            if (!is_null($spt_f6)) {
                $spt_f6->spt_check_10_link = $request->params['F6LINK'];
                $spt_f6->spt_check_date_10_link =$ldate;
                $spt_f6->update();
                $data['status'] = 'Обновление завершено';
            } else {

                $data['status'] = 'ОШИБКА - нет записи';

            }
        }
        else {
            $data['ERROR'] = 'Адрес не передан';
        }
        return json_encode($data);
    }
    public function SetF4date(Request $request)
    {
        $data['ERROR']='Проверьте данные';
        $user_oo=0;

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $user_oo = get_user_oo($userId);
        }
        //FTYPE, F4DATE (-дата из поля с валидацией),  F4DEL==1
        if (!is_null($request->params['FTYPE'])) {
if ($request->params['F4DEL']==0) {

    $spt_f4 = Spt_check::where('spt_check_status', '=', '1')
        ->where('spt_check_razdel', '=', '2')
        ->where('spt_check_question', '=', $request->params['FTYPE'])
        ->where('spt_check_u_year', get_year_now())
        ->where('spt_check_oo', $user_oo)
        ->first();

    if (!is_null($spt_f4)) {
        $spt_f4->spt_check_date = $request->params['F4DATE'];
        $spt_f4->update();
        $data['status'] = 'Обновление завершено';
    }
    else
    {
        if (!is_null($request->params['FTYPE']) and !is_null($request->params['F4DATE'])) {
            $Kod_new = new Spt_check;
            $Kod_new->spt_check_question = $request->params['FTYPE'];
            $Kod_new->spt_check_date = $request->params['F4DATE'];
            $Kod_new->spt_check_u_year = get_year_now();
            $Kod_new->spt_check_oo = get_user_oo($userId);
            $Kod_new->spt_check_user =  $userId;
            $Kod_new->spt_check_razdel = '2';
            $Kod_new->spt_check_status = '1';
            $Kod_new->save();
        }
        $data['status'] = 'Запись добавлена';
    }
}
            if ($request->params['F4DEL']==1) {
                $spt_f4 = Spt_check::where('spt_check_status', '=', '1')
                    ->where('spt_check_razdel', '=', '2')
                    ->where('spt_check_question', '=', $request->params['FTYPE'])
                    ->where('spt_check_u_year', get_year_now())
                    ->where('spt_check_oo', $user_oo)
                    ->first();

                if (!is_null($spt_f4)) {
                    //$spt_f4->spt_check_date_10 = null;
                    $spt_f4->spt_check_status = '2';
                    $spt_f4->update();
                    $data['status'] = 'Дата сброшена';
                }


            }
        } else {
            $data['ERROR'] = 'тип вопроса не передан';
        }
        return json_encode($data);
    }

    public function checkOOConfirm_box (Request $request)
    {
        $check_idpre = $request->params['check_id'];
        if ($check_idpre===true){$check_id=1;} else {$check_id=0;}
        $user_oo=$request->params['FTYPE'];

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $dataout['UID'] = $userId;
            $dataout['UOO'] =  $user_oo;
            $dataout['CHD'] = $check_id;
        //    $user_oo = get_user_oo($userId);
            //  }
            $spt_uo = spt_waters::where('spt_waters_year_id',get_year_now() )->where('spt_waters_oo_id',$user_oo )->where('spt_waters_status',1)->first();

            if (!is_null($spt_uo)) {
                if ($check_id == 0 OR $check_id == 1 ) {
                    $spt_f4 = Spt_check::where('spt_check_status', '=', '1')
                        ->where('spt_check_razdel', '=', '2')
                        ->where('spt_check_question', '=', '10')
                        ->where('spt_check_u_year', get_year_now())
                        ->where('spt_check_oo', $user_oo)
                        ->first();

                    if (!is_null($spt_f4)) {

                        if ($check_id==0){ $ldate = null;} else {$ldate = date('Y-m-d H:i:s');}
                        $spt_f4->spt_check_date_10_gppc = $ldate;
                        $spt_f4->update();
                        $dataout['status'] = 'Признак установлен';
                    }

                } else {
                    $dataout['ERROR'] = 'Код не найден!';
                }


            } else {

                $dataout['ERROR'] = 'Не участвует в тестировании.';
            }
        } else {

            $dataout['ERROR'] = 'Пользователь не идентифицирован.';
        }

        return json_encode($dataout);
    }
    public function  checkOORek_box(Request $request)
    {
        $check_idpre = $request->params['check_id'];
        if ($check_idpre===true){$check_id=1;} else {$check_id=0;}
        $user_oo=$request->params['FTYPE'];

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $dataout['UID'] = $userId;
            $dataout['UOO'] =  $user_oo;
            $dataout['CHD'] = $check_id;
        //    $user_oo = get_user_oo($userId);
      //  }
            $spt_uo = spt_waters::where('spt_waters_year_id',get_year_now() )->where('spt_waters_oo_id', $user_oo )->where('spt_waters_status',1)->first();

            if (!is_null($spt_uo)) {
                if ($check_id == 0 OR $check_id == 1 ) {
                    $spt_f4 = Spt_check::where('spt_check_status', '=', '1')
                        ->where('spt_check_razdel', '=', '2')
                        ->where('spt_check_question', '=', '10')
                        ->where('spt_check_u_year', get_year_now())
                        ->where('spt_check_oo', $user_oo)
                        ->first();

                    if (!is_null($spt_f4)) {

                        if ($check_id==0){ $ldate = null;} else {$ldate = date('Y-m-d H:i:s');}
                        $spt_f4->spt_check_date_10 = $ldate;
                        $spt_f4->update();
                       $dataout['status'] = 'Признак установлен';
                    }

               } else {
                $dataout['ERROR'] = 'Код не найден!';
            }


            } else {

                $dataout['ERROR'] = 'Не участвует в тестировании.';
            }
        } else {

            $dataout['ERROR'] = 'Пользователь не идентифицирован.';
        }

        return json_encode($dataout);
    }

    public function getWatersAdr(Request $request)
    {
        $user_adr = 'Нет доступного адреса';

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
            $user_adr = get_user_waters($userId);
        }
    return $user_adr;
    }

    public function getWatersOO(Request $request)
    {
        $user_oo=0;

        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
        $user_oo = get_user_oo($userId);
        }
        $rep = new Collection;
        $dataq = Spt_check_question::SELECT('spt_check_question_npp','spt_year_name','spt_check_question_main','spt_check_question_control_date','spt_check_question_type')
            ->JOIN('spt_year', 'spt_check_question.spt_check_question_u_year', 'spt_year.spt_year_id')
            ->where('spt_check_question_u_year', '=', get_year_now())
            ->where('spt_check_question_razdel','=' ,'2')
            ->where('spt_check_question_status','=' ,'1')
            ->orderby('spt_check_question_npp')
            ->get();
        foreach ($dataq as $data) {
            $F4 = 0;
            $F4D = '';
            $F5 = 0;
            $F5D = '';
            $F6 = 0;
            $F6D = '';
            $F6L = '';
            $F7 = 0;
            $F7D = '';
            $F1 = $data['spt_check_question_npp'];
            $F2 = $data['spt_year_name'];
            $F3 = $data['spt_check_question_main'];
            $FTYPE = $data['spt_check_question_type'];

            $spt_f4 = Spt_check::where('spt_check_status','=', '1')
                ->where('spt_check_question','=',$FTYPE)
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year',get_year_now())
                ->where('spt_check_oo',$user_oo)
                ->first();
           // $F4 = 0;
          //  $F4D = '';
            if (!is_null($spt_f4)) {
                if (!is_null($spt_f4['spt_check_date'])) {
                    $F4 = 1;
                    $F4D = $spt_f4['spt_check_date'];
                }
                if ($FTYPE == 10) {
                    if (!is_null($spt_f4['spt_check_date_10'])) {
                        $F5 = 1;
                        $F5D = $spt_f4['spt_check_date_10'];
                    }
                    if (!is_null($spt_f4['spt_check_date_10_link'])) {
                        $F6 = 1;
                        $F6L = $spt_f4['spt_check_10_link'];
                        $F6D = $spt_f4['spt_check_date_10_link'];
                    }
                    if (!is_null($spt_f4['spt_check_date_10_gppc'])) {
                        $F7 = 1;
                        $F7D = $spt_f4['spt_check_date_10_gppc'];
                    }
                }
            }

            $rep->push((object)[
                'F1' => $F1,
                'F2' => $F2,
                'F3' => $F3,
                'F4' => $F4,
                'F4D' => $F4D,
                'F5' => $F5,
                'F5D' => $F5D,
                'F6' => $F6,
                'F6D' => $F6D,
                'F6L' => $F6L,
                'F7' => $F7,
                'F7D' => $F7D,
                'FTYPE' => $FTYPE

            ]);
        }
        return json_encode($rep);
    }
    public function getWatersAdmin(Request $request)
    {
        $user_oo=0;
$i = 0;
        $userId = auth()->user()->spt_user_id;

        $rep = new Collection;

        $currentPage = $request->get('currentPage')??1;
        $perPage = $request->get('perPage')??10;
        $ooFilter = $request->input('ooFilter');
        $okrugFilter = $request->input('okrugFilter');
        $mrsdFilter = $request->input('mrsdFilter');
        $statusFilter = $request->statusFilter;
        $datao = spt_waters::where('spt_waters_status','=','1')
            ->join('msk_oo', 'spt_waters.spt_waters_oo_id', '=', 'msk_oo.msk_oo_id')
            ->join('mrsd_info', 'mrsd_info.mrsd_id', '=', 'msk_oo.id_mrsd_num')
            ->join('msk_okrug', 'msk_okrug.id_okrn', '=', 'msk_oo.id_msk_okrug');
            //->join('spt_year', 'spt_klass.spt_klass_u_year', '=', 'spt_year.spt_year_id')
            //->where(['spt_klass_status' => 1, 'spt_klass_block' => 0, 'checkw' => 1])
            //->select('msk_oo.msk_oo_name as msk_oo_name', 'msk_oo.msk_oo_id as id', 'spt_year.spt_year_id as spt_year_id', 'spt_year.spt_year_name as spt_year_name', 'msk_okrug.okrug_name as okrug_name', 'mrsd_info.mrsd_num as mrsd_num')
          if ($ooFilter)   $datao = $datao->where('spt_waters_oo_id', $ooFilter);
        if ($okrugFilter)   $datao = $datao->where('id_okrn', $okrugFilter);
        if ($mrsdFilter)   $datao = $datao->where('mrsd_num', $mrsdFilter);
        //if ($statusFilter)   $datao = $datao->where('mrsd_num', $statusFilter);
        $datao= $datao->orderby('msk_oo_name')
            ->get();

        foreach ($datao as $data) {
            $i = $i + 1;
            $F1 = $i;
            $F2 = $data['okrug_name'];
            $F3 = $data['mrsd_num'];
            $F4 = $data['msk_oo_name'];
            $F4i = $data['msk_oo_id'];
            $F42 = $data['spt_waters_adres_txt'];
            $F43 = $data['spt_waters_adres'];
            $F5 = '';
            $F5S = 0;
            $F6S= 0;
            $F7S= 0;
            $F6 = '';
            $F7 = '';
            $F7D = '';
            $F8 = '';
            $FK1 = '0';
            $FK2 = '0';
            $FK3 = '0';
            $FK4 = '0';
            $FK5 = '0';
            $FV = 0;
            $FS = '';
            $spt_f5 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_question', '=', '10')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $data['msk_oo_id'])
                ->first();
            if (!is_null($spt_f5)) {
                if (!is_null($spt_f5['spt_check_date'])) {
                    $F5 = $spt_f5['spt_check_date'];
                    $F5S = 1;
                }
                if (!is_null($spt_f5['spt_check_date_10'])) {
                    $F6 = $spt_f5['spt_check_date_10'];
                    $F6S = 1;
                }
                if (!is_null($spt_f5['spt_check_date_10_link'])) {
                    $F7D = $spt_f5['spt_check_date_10_link'];
                    $F7S = 1;
                }
                if (!is_null($spt_f5['spt_check_10_link'])) {
                    $F7 = $spt_f5['spt_check_10_link'];
                }
                IF ($F5S ==1 or $F6S ==1 or $F7S ==1) {$FK1 = 1; }
                if (!is_null($spt_f5['spt_check_date_10_gppc'])) {
                    $F8 = $spt_f5['spt_check_date_10_gppc'];
                    $FK1 = 2;
                    $FV = $FV + 1;
                }


            }
            $spt_f11 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_question', '=', '11')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $data['msk_oo_id'])
                ->first();
            if (!is_null($spt_f11)) {
                if (!is_null($spt_f11['spt_check_date'])) {
                    $FK2 = 2;
                    $FV = $FV + 1;
                }
            }
            $spt_f12 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_question', '=', '12')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $data['msk_oo_id'])
                ->first();
            if (!is_null($spt_f12)) {
                if (!is_null($spt_f12['spt_check_date'])) {
                    $FK3 = 2;
                    $FV = $FV + 1;
                }
            }
            $spt_f13 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_question', '=', '13')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $data['msk_oo_id'])
                ->first();
            if (!is_null($spt_f13)) {
                if (!is_null($spt_f13['spt_check_date'])) {
                    $FK4 = 2;
                    $FV = $FV + 1;
                }
            }
            $spt_f14 = Spt_check::where('spt_check_status', '=', '1')
                ->where('spt_check_question', '=', '14')
                ->where('spt_check_razdel', '=', '2')
                ->where('spt_check_u_year', get_year_now())
                ->where('spt_check_oo', $data['msk_oo_id'])
                ->first();
            if (!is_null($spt_f14)) {
                if (!is_null($spt_f14['spt_check_date'])) {
                    $FK5 = 2;
                    $FV = $FV + 1;
                }
            }



            $FREZ = $FK1 + $FK2 + $FK3 + $FK4 + $FK5;
            If ($FREZ == 0) {$FS = 'Не приступили';$FSN = 1;}
            If ($FREZ <10) {$FS = 'В работе';$FSN = 2;}
            If ($FREZ ==10) {$FS = 'Выполнено';$FSN = 3;}


            $rep->push((object)[
                'F1' => $F1,
                'F2' => $F2,
                'F3' => $F3,
                'F4' => $F4,
                'F4i' => $F4i,
                'F42' => $F42,
                'F43' => $F43,
                //'F4D' => $F4D,
                'F5' => $F5,
                //'F5D' => $F5D,
                'F6' => $F6,
                'F7' => $F7,
                'F7D' => $F7D,
                'F8' => $F8,
                'FK1'=>$FK1,
                'FK2'=>$FK2,
                'FK3'=>$FK3,
                'FK4'=>$FK4,
                'FK5'=>$FK5,
                'FV'=>$FV,
                'FV2'=> 5,
                'FS'=>$FS,
                'FSN'=>$FSN

            ]);
        }
        //данные для шапки

        $options=[];
//return json_encode($rep);
        //$tasks = Task::all();
        //Response::json($tasks->toArray());
        //$currentPage = $request->get('currentPage');
        //$perPage = $request->get('perPage');
        if ($ooFilter)   $options['ooFilter']=$ooFilter;
        if ($okrugFilter)   $options['okrugFilter']=$okrugFilter;
        if ($mrsdFilter)   $options['mrsdFilter']=$mrsdFilter;
        if ($statusFilter)   $options['statusFilter']=$statusFilter;
        if ($statusFilter == 1) $statusFilter2 = 'Не приступили';
        if ($statusFilter == 2) $statusFilter2 = 'В работе';
        if ($statusFilter == 3) $statusFilter2 = 'Выполнено';

        if ($statusFilter)  $rep = $rep->where('FSN',$statusFilter)->all();

        $items = $this->paginate($rep,$perPage,$currentPage,$options);//
        // $jsonValue = $items->toJson();
        //return $jsonValue;
        return $items;//-
        //return json_encode($rep);
    }
    public function getWaters(Request $request)
    {
        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data = DB::table('spt_klass')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->join('mrsd_info', 'mrsd_info.mrsd_id', '=', 'msk_oo.id_mrsd_num')
            ->join('spt_cat', 'spt_cat.spt_cat_id', '=', 'spt_klass.spt_klass_status')
            ->join('msk_okrug', 'msk_okrug.id_okrn', '=', 'msk_oo.id_msk_okrug')
            ->join('spt_year', 'spt_klass.spt_klass_u_year', '=', 'spt_year.spt_year_id')
            ->where(['spt_klass_status' => 1, 'spt_klass_block' => 0, 'checkw' => 1])
            ->select('msk_oo.msk_oo_name as msk_oo_name', 'msk_oo.msk_oo_id as id', 'spt_year.spt_year_id as spt_year_id', 'spt_year.spt_year_name as spt_year_name', 'msk_okrug.okrug_name as okrug_name', 'mrsd_info.mrsd_num as mrsd_num')
            ->groupby('id', 'msk_oo_name', 'spt_year_id', 'spt_year_name', 'okrug_name', 'mrsd_num')
            ->orderbyRaw("mrsd_num*1")
            ->orderby('msk_oo_name')
            ->addSelect(['spt_check_date_10' => Spt_check::select('spt_check_date_10') //
            ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->where(['spt_check_status' => '1', 'spt_check_question' => '12'])
                ->latest()
                ->take(1)
            ])
            ->addSelect(['spt_check_date_10_gppc' => Spt_check::select('spt_check_date_10_gppc') //
            ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->where(['spt_check_status' => '1', 'spt_check_question' => '12'])
                ->latest()
                ->take(1)
            ])
            ->addSelect(['spt_check_10_link' => Spt_check::select('spt_check_10_link') //
            ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->where(['spt_check_status' => '1', 'spt_check_question' => '12'])
                //->latest()
                ->take(1)
            ])
            ->addSelect(['spt_check_date_10_link' => Spt_check::select('spt_check_date_10_link') //
            ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->where(['spt_check_status' => '1', 'spt_check_question' => '12'])
                ->latest('spt_check.created_at')
                ->take(1)
            ])
            ->addSelect(['control_1' => Spt_check_question::select('spt_check_question_id') //
            ->whereColumn('spt_check_question_u_year', 'spt_year.spt_year_id')
                ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->join('spt_check', 'spt_check.spt_check_question', '=', 'spt_check_question.spt_check_question_id')
                ->where(['spt_check_question_status' => 1, 'spt_check_status' => 1, 'spt_check_question_npp' => 1, 'spt_check_question_razdel' => 2])
                ->latest('spt_check_question.created_at')
                ->take(1)
            ])
            ->addSelect(['control_2' => Spt_check_question::select('spt_check_question_id') //
            ->whereColumn('spt_check_question_u_year', 'spt_year.spt_year_id')
                ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->join('spt_check', 'spt_check.spt_check_question', '=', 'spt_check_question.spt_check_question_id')
                ->where(['spt_check_question_status' => 1, 'spt_check_status' => 1, 'spt_check_question_npp' => 2, 'spt_check_question_razdel' => 2])
                ->latest('spt_check_question.created_at')
                ->take(1)
            ])
            ->addSelect(['control_3' => Spt_check_question::select('spt_check_question_id') //
            ->whereColumn('spt_check_question_u_year', 'spt_year.spt_year_id')
                ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->join('spt_check', 'spt_check.spt_check_question', '=', 'spt_check_question.spt_check_question_id')
                ->where(['spt_check_question_status' => 1, 'spt_check_status' => 1, 'spt_check_question_npp' => 3, 'spt_check_question_razdel' => 2])
                ->latest('spt_check_question.created_at')
                ->take(1)
            ])
            ->addSelect(['control_4' => Spt_check_question::select('spt_check_question_id') //
            ->whereColumn('spt_check_question_u_year', 'spt_year.spt_year_id')
                ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->join('spt_check', 'spt_check.spt_check_question', '=', 'spt_check_question.spt_check_question_id')
                ->where(['spt_check_question_status' => 1, 'spt_check_status' => 1, 'spt_check_question_npp' => 4, 'spt_check_question_razdel' => 2])
                ->latest('spt_check_question.created_at')
                ->take(1)
            ])
            ->addSelect(['control_5' => Spt_check_question::select('spt_check_question_id') //
            ->whereColumn('spt_check_question_u_year', 'spt_year.spt_year_id')
                ->whereColumn('spt_check_oo', 'msk_oo.msk_oo_id')
                ->join('spt_check', 'spt_check.spt_check_question', '=', 'spt_check_question.spt_check_question_id')
                ->where(['spt_check_question_status' => 1, 'spt_check_status' => 1, 'spt_check_question_npp' => 5, 'spt_check_question_razdel' => 2])
                ->latest('spt_check_question.created_at')
                ->take(1)
            ])
            ->limit($perPage)->offset($currentPage*$perPage)->get();
        // ->get();
        //return $data::
        //->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('msk_oo_namet', static function ($qpr) {
                if ($qpr->msk_oo_name != NULL) {

                    $btn = "<a href='#' class='text-primary d-inline-block modal-show-oo' oid='" . $qpr->id . "' onclick='showOO(" . $qpr->id . ")' >" . $qpr->msk_oo_name . "</a>";
                } else {

                    $btn = '';
                }
                return $btn;
            })
            ->addColumn('spt_check_date_10n', static function ($qpr) {
                if ($qpr->spt_check_date_10 != NULL) {
                    // $btn =  with($qpr->spt_check_date_10)->format('m/d/Y');
                    $btn = '<div class="font-small-3"><span >' . date('d.m.Y', strtotime($qpr->spt_check_date_10)) . ' </span></div>';
                } else {

                    $btn = '';
                }

                return $btn;
            })
            //выданы рекомендации {{ route('waters.updRek') }}
            ->addColumn('spt_check_date_10_gppcn', static function ($qpr) {
                $s = '0';
                if ($qpr->spt_check_date_10 != NULL) {
                    $btn = '<input  type="checkbox" ';
                    if ($qpr->spt_check_date_10_gppc != null) {
                        $btn .= ' checked';
                        $s = '1';
                    }
                    $btn .= ' onclick="updRek(' . $qpr->id . ',' . $s . ',' . '2023' . ')" id="chg' . $qpr->id . '" name="chg' . $qpr->id . '" data-toggle="tooltip" data-placement="bottom" title="Подтвердить">';


                    // $btn =  with($qpr->spt_check_date_10_gppc)->format('m/d/Y');
                    if ($qpr->spt_check_date_10_gppc != null) {
                        $btn .= '<div class="font-small-3"><span >' . date('d.m.Y', strtotime($qpr->spt_check_date_10_gppc)) . ' </span></div>';
                    }
                } else {

                    $btn = '';
                }
                return $btn;
            })
            ->addColumn('spt_check_10_linkt', static function ($qpr) {
                if ($qpr->spt_check_10_link != NULL) {

                    $btn = '<div>
		<a data-toggle="tooltip" title="" data-original-title="Ссылка на результат" href="' . $qpr->spt_check_10_link . '" target="blank">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-globe ficon" alt="Ссылка на результат"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
			</a></div>';
                } else {

                    $btn = '';//'<div><span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span></div>';

                }
                return $btn;
            })

            //подтверждена ссылка waters.updConf
            ->addColumn('spt_check_date_10_linkn', static function ($qpr) {
                $s = '0';
                if ($qpr->spt_check_date_10 != NULL) {
                    $btn = '<input  type="checkbox" ';
                    if ($qpr->spt_check_date_10_link != null) {
                        $btn .= ' checked';
                        $s = '1';
                    }
                    $btn .= ' onclick="updConf(' . $qpr->id . ',' . $s . ', ' . '2023' . ')"  id="chl' . $qpr->id . '" name="chl' . $qpr->id . '" data-toggle="tooltip" data-placement="bottom" title="Подтвердить">';
                    if ($qpr->spt_check_date_10_link != null) {
                        $btn .= date('d.m.Y', strtotime($qpr->spt_check_date_10_link));
                    }
                } else {

                    $btn = '';
                }
                return $btn;
            })
            ->addColumn('control_1t', static function ($qpr) {
                if ($qpr->spt_check_date_10_link != null or $qpr->control_1 != 12) {
                    $color1 = 'success';
                } else {
                    $color1 = 'warning';
                }
                if ($qpr->control_1 != NULL) {

                    $btn = '<span class="badge badge-center rounded-pill bg-label-' . $color1 . ' w-px-30 h-px-30 me-2"><i class="ti ti-circle-check ti-sm"></i></span>';
                } else {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span>';
                }

                return $btn;
            })
            ->addColumn('control_2t', static function ($qpr) {
                if ($qpr->control_2 != NULL) {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-success w-px-30 h-px-30 me-2"><i class="ti ti-circle-check ti-sm"></i></span>';
                } else {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span>';
                }

                return $btn;
            })
            ->addColumn('control_3t', static function ($qpr) {
                if ($qpr->control_3 != NULL) {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-success w-px-30 h-px-30 me-2"><i class="ti ti-circle-check ti-sm"></i></span>';
                } else {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span>';
                }

                return $btn;
            })
            ->addColumn('control_4t', static function ($qpr) {
                if ($qpr->control_4 != NULL) {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-success w-px-30 h-px-30 me-2"><i class="ti ti-circle-check ti-sm"></i></span>';
                } else {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span>';
                }
                return $btn;
            })
            ->addColumn('control_5t', static function ($qpr) {
                if ($qpr->control_5 != NULL) {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-success w-px-30 h-px-30 me-2"><i class="ti ti-circle-check ti-sm"></i></span>';
                } else {
                    $btn = '<span class="badge badge-center rounded-pill bg-label-primary w-px-30 h-px-30 me-2"><i class="ti ti-circle-x ti-sm"></i></span>';
                }

                return $btn;
            })
            ->addColumn('progress', static function ($qpr) {
                //  $btn ='<a href="'.route('HospitalDeleteRoute', $qst->hl_id).'" class="btn btn-danger btn-sm" onclick="onclick="return confirm('/'Are you sure you want to delete the hospital: {{'.$row->hl_name.'}})>Delete</a>';
                $progr = 0;
                $num_result = 5;
                $color = 'primary';
                if ($qpr->control_1 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qpr->control_2 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qpr->control_3 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qpr->control_4 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qpr->control_5 != NULL) {
                    $progr = $progr + 1;
                }
                $percent = $progr / $num_result * 100;

                if ($percent === 100) {
                    $color = 'success';
                }
                if ($percent < 100) {
                    $color = 'warning';
                }
                if ($percent < 30) {
                    $color = 'danger';
                }
                $btn = '<div class="d-flex flex-grow-1 align-items-center">
              <div class="progress w-100 me-3" style="height:8px;">
                <div class="progress-bar bg-' . $color . '" role="progressbar" style="width: ' . $percent . '%" aria-valuenow="' . $percent . '" aria-valuemin="0" aria-valuemax="100">
                </div>
              </div>
              <span class="text-muted">' . $percent . '%</span>
            </div>';
                //    $btn = '<div class="progress progress-bar-'.$color.' progress-custom md-2">
                //  <div class="progress-bar" role="progressbar" aria-valuenow="20" aria-valuemin="20" aria-valuemax="100" style="width:'.$percent.'%">
                //  <span>'.$progr.' / '. $num_result .'</span></div>   </div>';

                return $btn;
            })
            ->addColumn('status', static function ($qst) {
                $progr = 0;
                $num_result = 5;
                $color = 'primary';
                if ($qst->control_1 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qst->control_2 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qst->control_3 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qst->control_4 != NULL) {
                    $progr = $progr + 1;
                }
                if ($qst->control_5 != NULL) {
                    $progr = $progr + 1;
                }
                $percent = $progr / $num_result * 100;
                $b_st = '  <div class="font-small-3"><span >';
                if ($percent > 0 and $percent < 100) {
                    $b_st .= 'В работе';
                }//or $npls12 == 1
                if ($percent === 0) {
                    $b_st .= 'Не начато';
                }//and $npls12 == 0
                if ($percent === 100) {
                    $b_st .= 'Завершено';
                }
                $b_st .= '  </span ></div>';

                return $b_st;
            })
            ->addColumn('action', function ($row) {
                $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete btn btn-danger btn-sm">Delete</a>';
                return $actionBtn;
            })
            ->rawColumns(['msk_oo_namet', 'spt_check_date_10_linkn', 'spt_check_date_10n', 'spt_check_date_10_gppcn', 'spt_check_10_linkt', 'control_1t', 'control_2t', 'control_3t', 'control_4t', 'control_5t', 'progress', 'status', 'action'])
            // ->rawColumns(['action'])
            ->make(true);
    }

    public function setRek(Request $request)
    {
        if (!is_null($request->param2) and $request->param1 != '0') {
            if ($request->param2 == '1') {
                Spt_check::where(['spt_check_oo' => $request->param1, 'spt_check_u_year' => $request->param3, 'spt_check_status' => '1', 'spt_check_razdel' => '2', 'spt_check_question' => '12'])
                    ->update([
                        'spt_check_date_10_gppc' => date('Y-m-d H:i:s')
                    ]);


                // $sql = "UPDATE spt_check SET spt_check_date_10_gppc ='".date('Y-m-d H:i:s')."' where spt_check_oo = '".$_POST['param1']."'and spt_check_u_year = '".$_POST['param3']."' and  spt_check_status='1' and spt_check_razdel = '2' and spt_check_question = '12'";

            } else {
                Spt_check::where(['spt_check_oo' => $request->param1, 'spt_check_u_year' => $request->param3, 'spt_check_status' => '1', 'spt_check_razdel' => '2', 'spt_check_question' => '12'])
                    ->update([
                        'spt_check_date_10_gppc' => null
                    ]);
                //  $sql = "UPDATE spt_check SET spt_check_date_10_gppc = null where spt_check_oo = '".$_POST['param1']."'and spt_check_u_year = '".$_POST['param3']."' and  spt_check_status='1' and spt_check_razdel = '2' and spt_check_question = '12'" ;
            }
        }
    }

    public function setConf(Request $request)
    {
        if (!is_null($request->param2) and $request->param1 != '0') {
            if ($request->param2 == '1') {
                /*      $rez =   spt_check::update([
                         $rez =  'spt_check_date_10_link' => date('Y-m-d H:i:s')
                        ])
                          ->where(['spt_check_oo'=> $request->param1, 'spt_check_u_year' => $request->param3,  'spt_check_status'=>'1','spt_check_razdel' => '2', 'spt_check_question' => '12' ])
                          ->all();
                      */
                Spt_check::where(['spt_check_oo' => $request->param1, 'spt_check_u_year' => $request->param3, 'spt_check_status' => '1', 'spt_check_razdel' => '2', 'spt_check_question' => '12'])
                    ->update([
                        'spt_check_date_10_link' => date('Y-m-d H:i:s')
                    ]);


                //   $sql = "UPDATE spt_check SET spt_check_date_10_link ='".date('Y-m-d H:i:s')."' where spt_check_oo = '".$_POST['param1']."'and spt_check_u_year = '".$_POST['param3']."' and  spt_check_status='1' and spt_check_razdel = '2' and spt_check_question = '12'";
            } else {
                Spt_check::where(['spt_check_oo' => $request->param1, 'spt_check_u_year' => $request->param3, 'spt_check_status' => '1', 'spt_check_razdel' => '2', 'spt_check_question' => '12'])
                    ->update([
                        'spt_check_date_10_link' => null
                    ]);
                /*    $rez =    spt_check::update([
                      'spt_check_date_10_link' => null
                    ])
                      ->where(['spt_check_oo'=> $request->param1, 'spt_check_u_year' => $request->param3,  'spt_check_status'=>'1','spt_check_razdel' => '2', 'spt_check_question' => '12' ])
                    ->all();
                    */
                // $sql = "UPDATE spt_check SET spt_check_date_10_link = null where spt_check_oo = '".$_POST['param1']."'and spt_check_u_year = '".$_POST['param3']."' and  spt_check_status='1' and spt_check_razdel = '2' and spt_check_question = '12'" ;
            }
        }
    }


    public function getWatersKL(Request $request)
    {
        //$data = DB::table('spt_klass')::latest()
        // $data = Klasses::select('msk_oo.msk_oo_name as msk_oo_name', 'msk_oo.msk_oo_id as id', 'spt_year.spt_year_id as spt_year_id', 'spt_year.spt_year_name as spt_year_name', 'msk_okrug.okrug_name as okrug_name', 'mrsd_info.mrsd_num as mrsd_num')
        //   ->join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
        // ->join('spt_cat', 'spt_cat.spt_cat_id', '=', 'spt_klass.spt_klass_status')
        //  ->join('msk_okrug', 'msk_okrug.id_okrn', '=', 'msk_oo.id_msk_okrug')
        //  ->join('mrsd_info', 'mrsd_info.mrsd_id', '=', 'msk_oo.id_mrsd_num')
        //  ->join('spt_year', 'spt_klass.spt_klass_u_year', '=', 'spt_year.spt_year_id')
        // ->where(['spt_klass_status'=> 1,'spt_klass_block'=> 0,'checkw'=> 1,'spt_year_id'=> 8])
        //  ->groupby('msk_oo_id', 'spt_year_id')
        // ->orderby('mrsd_num', 'msk_oo_name')
        if ($request->ajax()) {
            $data = Klasses::latest()->get();
            // dump($data);
            return Datatables::of($data)
                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete btn btn-danger btn-sm">Delete</a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

}
