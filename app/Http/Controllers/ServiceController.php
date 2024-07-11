<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\spr_action_formats;
use App\Models\spr_action_types;
use App\Models\spr_ages;
use App\Models\events;

use Illuminate\Support\Facades\DB;
use SoapClient;

class ServiceController extends Controller
{

    public function SpractionformatsAdd(Request $request)
    {

            $Useru = new spr_action_formats;
        if(!$request->spr_action_formats_status) $st=2; else $st=$request->spr_action_formats_status;
        //if($request->spr_action_formats_status) $st=$request->spr_action_formats_status;
            $Useru->spr_action_formats_name = $request->spr_action_formats_name;
            //$Useru->spr_action_formats_status = $request->spr_action_formats_status;
        $Useru->spr_action_types_status = $st;
            $Useru->save();
            $data['status'] = 'Данные сохранены успешно';

        return json_encode($data);
    }
    public function SpractiontypesAdd(Request $request)
    {

        $Useru = new spr_action_types;
        if(!$request->spr_action_types_status) $st=2; else  $st=$request->spr_action_types_status;
        $Useru->spr_action_types_name = $request->spr_action_types_name;
        $Useru->spr_action_types_status = $st;
        $Useru->save();
        $data['status'] = 'Данные сохранены успешно';

        return json_encode($data);
    }
    public function SpragesAdd(Request $request)
    {

        $Useru = new spr_ages;
        if(!$request->spr_ages_status) $st=2; else  $st=$request->spr_ages_status;
        $Useru->spr_ages_name = $request->spr_ages_name;
        $Useru->spr_ages_status = $st;
        $Useru->save();
        $data['status'] = 'Данные сохранены успешно';

        return json_encode($data);
    }


    public function storeEvent(Request $request)
    {

        $event = new events;
        $event->events_type = $request->form['type'];
        $event->events_format = $request->form['format'];
        if (isset($request->form['age'])) $event->events_age = $request->form['age'];
        if (isset($request->form['price'])) $event->events_price = $request->form['price'];
        
        if ($request->form['datebegin'])$event->events_dt_start = $request->form['datebegin'];
        if (isset($request->form['timebegin'])) $event->events_start_time = $request->form['timebegin'];
        if (isset($request->form['dateend'])) $event->events_dt_end = $request->form['dateend'];
        if (isset($request->form['timeend'])) $event->events_end_time = $request->form['timeend'];
        if (isset($request->form['subline'])) $event->events_desc = $request->form['subline'];
        if (isset($request->form['name'])) $event->events_name = $request->form['name'];
        if (isset($request->form['userscout'])) $event->events_users = $request->form['userscout'];
        if (isset($request->form['shortdesc'])) $event->events_anons_short = $request->form['shortdesc'];
        if (isset($request->form['fulldesk'])) $event->events_anons_long = $request->form['fulldesk'];
        if (isset($request->form['carousel'])) $event->events_carusel = $request->form['carousel'];
        if (isset($request->form['partners'])) $event->events_partners = json_encode($request->form['partners']);
        if (isset($request->form['participants'])) $event->events_participants = json_encode($request->form['participants']);
        if (isset($request->form['video'])) $event->events_video_www = $request->form['video'];
        if (isset($request->form['tickets'])) $event->events_tickets_www = $request->form['tickets'];
        if (isset($request->form['site']))  $event->events_local_www = $request->form['site'];
        if (isset($request->form['place'])) $event->events_local_name = $request->form['place'];
        if (isset($request->form['address'])) $event->events_adress = $request->form['address'];
         //$event->events_ = $request->form[''];

        $event->save();
        $data['status'] = 'Данные сохранены успешно';
        $data['data'] =  $request;
        return json_encode($data);
    }
    public function updateEvent(Request $request)
    {

        $event_id = $request->event_id;
        if (isset($event_id)) {
            $event =  events::find($event_id);
            $event->spt_users_type_name = $request->input('spt_users_type_name');
            $event->events_type = $request->form['type'];
            $event->events_format = $request->form['format'];
            if (isset($request->form['age'])) $event->events_age = $request->form['age'];
            if (isset($request->form['price'])) $event->events_price = $request->form['price'];
            if ($request->form['datebegin']) $event->events_dt_start = $request->form['datebegin'];
            if (isset($request->form['timebegin'])) $event->events_start_time = $request->form['timebegin'];
            if (isset($request->form['dateend'])) $event->events_dt_end = $request->form['dateend'];
            if (isset($request->form['timeend'])) $event->events_end_time = $request->form['timeend'];
            if (isset($request->form['subline'])) $event->events_desc = $request->form['subline'];
            if (isset($request->form['name'])) $event->events_name = $request->form['name'];
            if (isset($request->form['userscout'])) $event->events_users = $request->form['userscout'];
            if (isset($request->form['shortdesc'])) $event->events_anons_short = $request->form['shortdesc'];
            if (isset($request->form['fulldesk'])) $event->events_anons_long = $request->form['fulldesk'];
            if (isset($request->form['carousel'])) $event->events_carusel = $request->form['carousel'];
            if (isset($request->form['partners'])) $event->events_partners = json_encode($request->form['partners']);
            if (isset($request->form['participants'])) $event->events_participants = json_encode($request->form['participants']);
            if (isset($request->form['video'])) $event->events_video_www = $request->form['video'];
            if (isset($request->form['tickets'])) $event->events_tickets_www = $request->form['tickets'];
            if (isset($request->form['site'])) $event->events_local_www = $request->form['site'];
            if (isset($request->form['place'])) $event->events_local_name = $request->form['place'];
            if (isset($request->form['address'])) $event->events_adress = $request->form['address'];
            $event->update();

            $data['status'] = 'Данные успешно обновлены';
        } else {
            $data['status'] = 'Ошибка.Не передан параметр';

        }
        $data['data'] =  $request;
        return json_encode($data);
    }
    public function updateactiontypes(Request $request)//, $id
    {
        $UserType = spr_action_types::find($request->input('spr_action_types_id'));
        $UserType->spr_action_types_name = $request->input('spr_action_types_name');
        $UserType->spr_action_types_status = $request->input('spr_action_types_status');
        $UserType->update();
        $data['status'] = 'Запись обновлена успешно';
        return json_encode($data);
    }
    public function updateactionformats(Request $request)//, $id
    {
        $UserType = spr_action_formats::find($request->input('spr_action_formats_id'));
        $UserType->spr_action_formats_name = $request->input('spr_action_formats_name');
        $UserType->spr_action_formats_status = $request->input('spr_action_formats_status');
        $UserType->update();
        $data['status'] = 'Запись обновлена успешно';
        return json_encode($data);
    }

    public function updateages(Request $request)//, $id
    {
        $UserType = spr_ages::find($request->input('spr_ages_id'));
        $UserType->spr_ages_name = $request->input('spr_ages_name');
        $UserType->spr_ages_status = $request->input('spr_ages_status');
        $UserType->update();
        $data['status'] = 'Запись обновлена успешно';
        return json_encode($data);
    }
    public function getEventlistadm(Request $request){
        $currentPage = $request->get('currentPage');//??1
        $perPage = $request->get('perPage');
        $q = $request->get('q');
        $eventformat =$request->eventformat;
        $eventtype =$request->eventtype;
        $datebegin =$request->datebegin;
        $data = DB::table('events')
            ->leftJoin('spt_spr_status', 'events.events_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->leftJoin('spr_action_types', 'events.events_type', '=', 'spr_action_types.spr_action_types_id');
             if ($eventformat)   $data = $data->where('events_format', $eventformat);
             if ($eventtype)   $data = $data->where('events_type', $eventtype);
             if ($datebegin)   $data = $data->where('events_dt_start', $datebegin);
             if (!is_null($q)) $data =  $data->where(function ($query) use ($q) {
             $query->where('events_name', 'ILIKE', "%{$q}%")
                   ->orWhere('events_desc', 'ILIKE', "%{$q}%")
                   ->orWhere('events_anons_short', 'ILIKE', "%{$q}%");
        });

           $data = $data   ->orderby('events_id')->paginate($perPage,['*'],null,$currentPage);

        return json_encode($data);
    }

    public function getEvent(Request $request)
    {     $data = events::find($request->input('event_id'));
        return json_encode($data);
    }

    public function getSprActionTypesListAdm(Request $request)
    {
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spr_action_types')
            ->select('spr_action_types_name', 'spr_action_types_id','spr_action_types_status','spt_spr_status_name as spr_action_types_status_txt')
            ->leftJoin('spt_spr_status', 'spr_action_types.spr_action_types_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->orderby('spr_action_types_id')->paginate($perPage,['*'],null,$currentPage);
                       //->get();
        return json_encode($data);
    }
    public function getSprActionTypesList(Request $request)
    {     $data = DB::table('spr_action_types')
            ->select('spr_action_types_id as id','spr_action_types_name as name')
            ->where('spr_action_types_status','1')
            ->get();
        return json_encode($data);
    }
    public function getSprAgesListAdm(Request $request)
    {
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spr_ages')
            ->select('spr_ages_name', 'spr_ages_id','spr_ages_status','spt_spr_status_name as spr_ages_status_txt')
            ->leftJoin('spt_spr_status', 'spr_ages.spr_ages_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->orderby('spr_ages_id')->paginate($perPage,['*'],null,$currentPage);

        return json_encode($data);
    }
    public function getSprAgesList(Request $request)
    {     $data = DB::table('spr_ages')
        ->select('spr_ages_id as id','spr_ages_name as name')
        ->where('spr_ages_status','1')
        ->get();
        return json_encode($data);
    }
    
    public function getSprActionFormatsListAdm(Request $request)
    {
        $currentPage = $request->get('currentPage');
        $perPage = $request->get('perPage');
        $data = DB::table('spr_action_formats')
            ->select('spr_action_formats_name', 'spr_action_formats_id','spr_action_formats_status','spt_spr_status_name as spr_action_formats_status_txt')
            ->leftJoin('spt_spr_status', 'spr_action_formats.spr_action_formats_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->orderby('spr_action_formats_id')->paginate($perPage,['*'],null,$currentPage);
        //->get();
        return json_encode($data);
    }
    public function getSprActionFormatsList(Request $request)
    {
        $data = DB::table('spr_action_formats')
            ->select( 'spr_action_formats_id as id','spr_action_formats_name as name')
            //->select('spr_action_formats_name', 'spr_action_formats_id')
            ->where('spr_action_formats_status','1')
            ->orderby('spr_action_formats_id')
            ->get();
        return json_encode($data);
    }
    //
   public function myCmpS($a, $b)
    {
        if ($a['n6'] == $b['n6']) return 0;
        return $a['n6'] > $b['n6'] ? 1 : -1;
    }

  public function myCmpD($a, $b)
    {
        if ($a['n6'] == $b['n6']) return 0;
        return $a['n6'] < $b['n6'] ? 1 : -1;
    }
    public function Median($Array)
    {
        return ServiceController::Quartile_50($Array);
    }

    public static function Quartile_25($Array)
    {
        return ServiceController::Quartile($Array, 0.25);
    }

    public static function Quartile_50($Array)
    {
        return ServiceController::Quartile($Array, 0.5);
    }

    public static function Quartile_75($Array)
    {
        return ServiceController::Quartile($Array, 0.75);
    }

    public static function Quartile($Array, $Quartile)
    {
        sort($Array);
        $pos = (count($Array) - 1) * $Quartile;

        $base = floor($pos);
        //$base = round($pos, 2)
        $rest = $pos - $base;

        if (count($Array)<1) {
            return 0;// пустой массив
        }

        if (isset($Array[$base + 1])) {
            return $Array[$base] + $rest * ($Array[$base + 1] - $Array[$base]);
        } else {
            return $Array[$base];
        }
    }

    public function Average($Array)
    {
        return array_sum($Array) / count($Array);
    }

    public function StdDev($Array)
    {
        if (count($Array) < 2) {
            return 0;//убрать если ошибка
        }

        $avg = ServiceController::Average($Array);

        $sum = 0;
        foreach ($Array as $value) {
            $sum += pow($value - $avg, 2);
        }

        return sqrt((1 / (count($Array) - 1)) * $sum);
    }


   
 
}
