<?php
namespace App\Exports;

use App\Models\spt_access;
use App\Models\spt_klass;
use App\Models\spt_kod;
use App\Models\spt_monitoring;
use App\Models\spt_rezult;
use App\Models\msk_oo;
use App\Models\mrsd_info;
use App\Models\msk_okrug;
use App\Models\spt_api_oo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class getAccessListXlsx  implements FromQuery, WithHeadings
{
    use Exportable;
    protected $key;
    public function __construct($key) {
        if (!is_null($key)) {
            $this->key = $key;
        }
    }
    public function query()
    {


    //return  spt_access::select('spt_access_id', 'spt_access_name', 'spt_access_post', 'spt_doljn.spt_doljn_name as spt_access_post_txt', 'spt_access_date', 'spt_access_email', 'spt_access_comment', 'spt_access_status', 'spt_spr_access_status_name as spt_access_status_txt', 'spt_access_confirm', 'msk_oo_name as spt_access_oo_id_txt', 'okrug_name', DB::raw('COALESCE(spt_access_oo_id,0) as spt_access_oo_id'), DB::raw('COALESCE(spt_access_user_id,0) as spt_access_user_id')) // DB::raw('COALESCE(okrug_name, -) as okrug_name_txt')
        return  spt_access::select('spt_access_id', 'spt_access_name','spt_doljn.spt_doljn_name as spt_access_post_txt', 'spt_access_date', DB::raw('COALESCE(spt_access_oo_id,0) as spt_access_oo_id'),'msk_oo_name as spt_access_oo_id_txt', DB::raw('COALESCE(spt_access_user_id,0) as spt_access_user_id'),'okrug_name', 'spt_access_email', 'spt_access_comment', 'spt_spr_access_status_name as spt_access_status_txt')
        ->LEFTJOIN('msk_oo', 'spt_access.spt_access_oo_id', '=', 'msk_oo.msk_oo_id')
            ->LEFTJOIN('msk_okrug', 'msk_oo.id_msk_okrug', 'msk_okrug.id_okrn')
            ->LEFTJOIN('spt_spr_access_status', 'spt_access.spt_access_status', '=', 'spt_spr_access_status.spt_spr_access_status_id')
            ->LEFTJOIN('spt_doljn', 'spt_access.spt_access_post', '=', 'spt_doljn.spt_doljn_id');
        // ->where ('spt_access_id','!=', '')
        if (!is_null( $this->key)) $data = $data->where('spt_access_name', 'ILIKE', "%{$this->key}%")->orWhere('msk_oo_name', 'ILIKE', "%{$this->key}%")->orWhere('okrug_name', 'ILIKE', "%{$this->key}%");
        $data = $data->orderby('spt_access_id', 'DESC');//->get();



    }

//данные для шапки


    public function headings(): array
    {
        return [ "ID", "ФИО" ,"ДОЛЖНОСТЬ" ,"ДАТА" ,"OO_ID","OO","ID_USER","ОКРУГ","EMAIL","КОММЕНТАРИЙ","СТАТУС"];

    }


}
