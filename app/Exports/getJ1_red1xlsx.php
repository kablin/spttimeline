<?php
namespace App\Exports;
use Illuminate\Http\Request;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;


class getJ1_red1xlsx  implements FromQuery, WithHeadings
{
    use Exportable;


    public function query()
{
//
        return msk_oo::select(DB::raw('row_number() OVER (ORDER BY msk_oo_id ) as spt_npp') , 'okrug_name', 'mrsd_num', 'msk_oo_name',DB::raw('(spt_api_oo_s1 + spt_api_oo_s2 + spt_api_oo_s3 + spt_api_oo_k1 + spt_api_oo_k2 + spt_api_oo_k3 + spt_api_oo_k4 + spt_api_oo_k5) as ss'), DB::raw("' ' as planned"),DB::raw("' ' as plannedp"),'msk_oo_id','ekis_id') //
        //->whereNotIn('msk_oo_id', spt_klass::WHERE ('spt_klass_u_year', '=', get_year_now())->where('spt_klass_status','=','1')->where('spt_klass_block','=','0')->pluck('spt_klass_oo_bd_id'))
        ->whereNotIn('msk_oo_id',spt_klass::JOIN('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->where('spt_klass_block', '0')
            ->where('spt_klass_status', '1')
            ->where('no_spt', '2')
            ->where('spt_klass_u_year', get_year_now())
            ->distinct()
            ->pluck('spt_klass_oo_bd_id'))
        //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','=', 'spt_api_oo.spt_api_oo_ekis_id' )
            ->where('no_spt', '2')
            ->orderby('msk_oo_id');

}

    public function headings(): array
{

    return [ "№П/П", "ОКРУГ" ,"МРСД" ,"ОО" ,"КОНТИНГЕНТ","ЗАПЛАНИРОВАНО","%","OO_ID","OO_EKIS_ID"];

}


}
