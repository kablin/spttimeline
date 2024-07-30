<?php

namespace App\Http\Controllers;
use App\Models\events;
use App\Models\events_users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventsController extends Controller
{
    public function starstoEvent(Request $request)
    {
        $data['status'] = 0;
        $event_id = $request->event_id;
        $mark = $request->mark;
        if (isset($event_id) and isset($mark)) {
            if (!is_null(auth()->user()->spt_user_id)) {
                $user_id  = auth()->user()->spt_user_id;

                $dataau = events_users::where('events_users_event_id', $event_id)
                    ->where('events_users_user_id', $user_id)
                    ->where('events_users_status', '1')
                    ->first();
                if (!is_null($dataau)) {

                   // $Useru = new events_users;
                    $dataau->events_users_mark = $mark;
                    $dataau->update();
                    $data['status'] = 'Оценка учтена';

                } else {
                    $data['status'] = 'На мероприятие не зарегистрирован';
                }

            }
        }
        return json_encode($data);
    }
    public function registertoEvent(Request $request)
    {
        $data['status'] = 0;
        $event_id = $request->event_id;
        if (isset($event_id)) {
            if (!is_null(auth()->user()->spt_user_id)) {
                $user_id  = auth()->user()->spt_user_id;
                $confirmed = auth()->user()->email_verified_at;
              if ($confirmed != null) {

                  $dataau = events_users::where('events_users_event_id', $event_id)
                      ->where('events_users_user_id', $user_id)
                      ->where('events_users_status', '1')
                      ->first();
                  if (is_null($dataau)) {

                      $Useru = new events_users;
                      $Useru->events_users_user_id = $user_id;
                      $Useru->events_users_event_id = $event_id;
                      $Useru->events_users_status = 1;
                      $Useru->save();
                      $data['status'] = 'Регистрация на мероприятие прошла успешно';

                  } else {
                      $data['status'] = 'Ранее зарегистрирован';
                  }
              }else {
                  $data['status'] ='Пожалуйста подтвердите учетную запись';
              }
            }
        }
        return json_encode($data);
    }
    public function unregistertoEvent(Request $request)
    {
        $data['status'] = 0;
        $event_id = $request->event_id;
        if (isset($event_id)) {
            if (!is_null(auth()->user()->spt_user_id)) {
                $user_id  = auth()->user()->spt_user_id;

                $dataau = events_users::where('events_users_event_id', $event_id)
                    ->where('events_users_user_id', $user_id)
                    ->where('events_users_status', '1')
                    ->first();
                if (!is_null($dataau)) {
                    events_users::where('events_users_status', 1)
                        ->where('events_users_user_id', $user_id)
                        ->where('events_users_event_id', $event_id)
                        ->update(['events_users_status' => 0]);

                    $data['status'] = 'Регистрация на мероприятие отменена';

                } else {
                    $data['status'] = 'Ранее не зарегистрирован';
                }

            }
        }
        return json_encode($data);
    }
    public function getuserEventlist(Request $request)
    {
        if (!is_null(auth()->user()->spt_user_id)) {
            $user_id = auth()->user()->spt_user_id;
            $currentPage = $request->get('currentPage');//??1
            $perPage = $request->get('perPage');
            if (is_null($perPage)){ $perPage =10;}
            $q = $request->get('q');
            $eventformat = $request->eventformat;
            $eventtype = $request->eventtype;
            $datebegin = $request->datebegin;
            $data = DB::table('events')
                ->leftJoin('spt_spr_status', 'events.events_status', '=', 'spt_spr_status.spt_spr_status_id')
                ->leftJoin('spr_action_types', 'events.events_type', '=', 'spr_action_types.spr_action_types_id')
                ->leftJoin('spr_ages', 'events.events_age', '=', 'spr_ages.spr_ages_id')
                ->leftJoin('spr_action_formats', 'events.events_format', '=', 'spr_action_formats.spr_action_formats_id')
                ->leftJoin('events_users', 'events.events_id', '=', 'events_users.events_users_event_id')
                ->where('events_status', 2);
            if ($eventformat) $data = $data->where('events_format', $eventformat);
            if ($eventtype) $data = $data->where('events_type', $eventtype);
            if ($datebegin) $data = $data->where('events_start_date', $datebegin);
            if (!is_null($q)) $data = $data->where(function ($query) use ($q) {
                $query->where('events_name', 'ILIKE', "%{$q}%")
                    ->orWhere('events_desc', 'ILIKE', "%{$q}%")
                    ->orWhere('events_anons_short', 'ILIKE', "%{$q}%");
            });
        /*    $data = $data ->addSelect([
                'registered' => events_users::selectraw('Coalesce(COUNT(events_users_id),0)')
                    ->whereColumn('events_users_event_id', 'events.events_id')
                    ->where('events_users.events_users_status', '=', 1)
                    ->Where('events_users.events_users_user_id', '=',  $user_id)
                    ->where('deleted_at', NULL)
            ]);*/
            $data = $data->where('events_users_user_id', $user_id);
            $data = $data->orderby('events_id')->paginate($perPage, ['*'], null, $currentPage);


        } else {
            $data['error'] = 'Пользователь не авторизован';
        }
        return json_encode($data);
    }
    public function getEventsLike(Request $request){
        $datebegin = date('Y-m-d');
      //  $data = DB::table('events')
        $data = events:: select("spr_ages.*", "spr_action_formats.*" ,"spr_action_types.*","events.*","spr_event_status.*")
            ->leftJoin('spr_event_status', 'events.events_status', '=', 'spr_event_status.spr_event_status_id')
            ->leftJoin('spt_spr_status', 'events.events_status', '=', 'spt_spr_status.spt_spr_status_id')
            ->leftJoin('spr_action_types', 'events.events_type', '=', 'spr_action_types.spr_action_types_id')
            ->leftJoin('spr_action_formats', 'events.events_format', '=', 'spr_action_formats.spr_action_formats_id')
            ->leftJoin('spr_ages', 'events.events_age', '=', 'spr_ages.spr_ages_id')
           // ->leftJoin('events_users', 'events.events_id', '=', 'events_users.events_users_event_id')
            ->where('events_status', 2)
          //  ->where('events_users_event_id',null)

            ->where('events_start_date','>=', $datebegin);
        if (!is_null(auth()->user()->spt_user_id)) {
            $user_id = auth()->user()->spt_user_id;
            $data = $data->addSelect([
                'registered' => events_users::selectraw('Coalesce(COUNT(events_users_id),0)')
                    ->whereColumn('events_users_event_id', 'events.events_id')
                    ->where('events_users.events_users_status', '=', 1)
                    ->Where('events_users.events_users_user_id', '=', $user_id)
                    ->where('deleted_at', NULL)
            ]);
        }
        $data = $data ->orderby('events_id','desc')
        ->take(4)
            ->get();
        return json_encode($data);
    }
    public function getEventlistall(Request $request){
        $currentPage = $request->get('currentPage');//??1
        $perPage = $request->get('perPage');
        $q = $request->get('q');
        $eventformat =$request->eventformat;
        $eventtype =$request->eventtype;
        $datebegin =$request->datebegin;
        $data = events:: select("spr_ages.*", "spr_action_formats.*" ,"spr_action_types.*","events.*","spr_event_status.*")//DB::table('events')
            ->leftJoin('spr_event_status', 'events.events_status', '=', 'spr_event_status.spr_event_status_id')
            ->leftJoin('spr_ages', 'events.events_age', '=', 'spr_ages.spr_ages_id')
            ->leftJoin('spr_action_types', 'events.events_type', '=', 'spr_action_types.spr_action_types_id')
            ->leftJoin('spr_action_formats', 'events.events_format', '=', 'spr_action_formats.spr_action_formats_id');
        if ($eventformat)   $data = $data->where('events_format', $eventformat);
        if ($eventtype)   $data = $data->where('events_type', $eventtype);
        if ($datebegin)   $data = $data->where('events_start_date', $datebegin);
        if (!is_null($q)) $data =  $data->where(function ($query) use ($q) {
            $query->where('events_name', 'ILIKE', "%{$q}%")
                ->orWhere('events_desc', 'ILIKE', "%{$q}%")
                ->orWhere('events_anons_short', 'ILIKE', "%{$q}%");
        });
        if (!is_null(auth()->user()->spt_user_id)) {
            $user_id = auth()->user()->spt_user_id;
            $data = $data->addSelect([
                'registered' => events_users::selectraw('Coalesce(COUNT(events_users_id),0)')
                    ->whereColumn('events_users_event_id', 'events.events_id')
                    ->where('events_users.events_users_status', '=', 1)
                    ->Where('events_users.events_users_user_id', '=', $user_id)
                    ->where('deleted_at', NULL)
            ]);
        }
        $data = $data  ->where('events_status', '=', 2);
        $data = $data   ->orderby('events_id')->paginate($perPage,['*'],null,$currentPage);

        return json_encode($data);
    }
    public function nullEvent(Request $request)
    {
        $event_id = $request->event_id;
        if (isset($event_id)) {

            $Useru = events::find($event_id);
            $Useru->events_status = 3;
            $Useru->update();
            $data['status'] = 'Мероприятие аннулировано';

        } Else {
            $data['status']='Запуск без параметра';
        }
        return json_encode($data);
    }
    public function publishEvent(Request $request)
    {
        $event_id = $request->event_id;
        if (isset($event_id)) {

            $Useru = events::find($event_id);
            $Useru->events_status = 2;
            $Useru->update();
            $data['status'] = 'Мероприятие опубликовано';

        } Else {
            $data['status']='Запуск без параметра';
        }
        return json_encode($data);
    }
    public function unpublishEvent(Request $request)
    {
        $event_id = $request->event_id;
        if (isset($event_id)) {

            $Useru = events::find($event_id);
            $Useru->events_status = 1;
            $Useru->update();
            $data['status'] = 'Мероприятие снято с публикации';

        } Else {
            $data['status']='Запуск без параметра';
        }
        return json_encode($data);
    }
}
