<?php
namespace App\Exports;
use Illuminate\Http\Request;
use App\Models\spt_klass;
use App\Models\Msk_oo;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

//class getJ1_green1xlsx  implements FromQuery, WithHeadings
class getJ1_green1xlsx  implements FromCollection, WithHeadings
{
    use Exportable;


    public function collection()
    {
       //     $rep = new Collection;
    //   public function query()

//
        $datab =  msk_oo::select(DB::raw('row_number() OVER (ORDER BY msk_oo_id ) as spt_npp') , 'okrug_name', 'mrsd_num', 'msk_oo_name',DB::raw('(spt_api_oo_s1 + spt_api_oo_s2 + spt_api_oo_s3 + spt_api_oo_k1 + spt_api_oo_k2 + spt_api_oo_k3 + spt_api_oo_k4 + spt_api_oo_k5) as ss'), 'msk_oo_id','ekis_id') //DB::raw("' ' as planned"),DB::raw("' ' as plannedp"),//DB::raw('row_number() OVER (ORDER BY msk_oo_id ) as spt_npp') ,
        //->where('msk_oo_id', spt_klass::WHERE('spt_klass_u_year', '=', get_year_now())->where('spt_klass_status','=','1')->where('spt_klass_block','=','0')->pluck('spt_klass_oo_bd_id'))
        //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','=', 'spt_api_oo.spt_api_oo_ekis_id' )
            ->orderby('msk_oo_id')
            ->addSelect([
                'sum_pupil1' => spt_klass::select( DB::raw('SUM(spt_klass_kolvo) as sum_pupil'))
                     ->where('spt_klass_status', '1')
                    ->WHERE('spt_klass_u_year', '=', get_year_now())
                    ->where('spt_klass_block',  '0')
                  //  ->where('deleted_at', NULL)
                    ->groupby ('spt_klass_oo_bd_id')
                    ->whereColumn('spt_klass.spt_klass_oo_bd_id', 'msk_oo.msk_oo_id')
                    //->latest()
                   // ->take(1)
            ])->get();
          //  ->where('sum_pupil','>=','ss')
          //   ->where('sum_pupil1','!=','')

  //  return DB::table('msk_oo')
        //->whereNotIn('msk_oo_id', DB::table('spt_klass')->WHERE ('spt_klass_u_year', '=', get_year_now())->where('spt_klass_status','=','1')->where('spt_klass_block','=','0') ->pluck('spt_klass_oo_bd_id'))
    //DB::table('msk_oo')
        //SELECT msk_oo_id from spt_klass LEFT JOIN spt_year ON spt_klass.spt_klass_u_year = spt_year.spt_year_id left join spt_cat on spt_cat.spt_cat_id = spt_klass.spt_klass_status left join msk_oo on msk_oo.msk_oo_id = spt_klass.spt_klass_oo_bd_id left join mrsd_info on mrsd_info.mrsd_id = msk_oo.id_mrsd_num left join msk_okrug on msk_okrug.id_okrn = msk_oo.id_msk_okrug where spt_klass_status='1' and spt_klass_block='0' $fy  group by msk_oo_id
      //->select('msk_oo_id')
    //->select(DB::raw('row_number() OVER (ORDER BY msk_oo_id ) as spt_npp') , 'okrug_name', 'mrsd_num', 'msk_oo_name', DB::raw("' ' as planned"),'msk_oo_id','ekis_id') //DB::raw('(spt_api_oo_s1 + spt_api_oo_s2 + spt_api_oo_s3 + spt_api_oo_k1 + spt_api_oo_k2 + spt_api_oo_k3 + spt_api_oo_k4 + spt_api_oo_k5) as ss')
        //->Join('spt_klass', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
       // ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
       // ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')//SELECT msk_oo_id, msk_oo_name, ekis_id, okrug_name, mrsd_num, SUM(spt_api_oo_s1) as ss1,  SUM(spt_api_oo_s2) as ss2, SUM(spt_api_oo_s3) as ss3, SUM(spt_api_oo_k1) as sk1, SUM(spt_api_oo_k2) as sk2, SUM(spt_api_oo_k3) as sk3, SUM(spt_api_oo_k4) as sk4, SUM(spt_api_oo_k5) as sk5 from spt_api_oo left join msk_oo on msk_oo.ekis_id = spt_api_oo.spt_api_oo_ekis_id  left join mrsd_info on mrsd_info.mrsd_id = msk_oo.id_mrsd_num left join msk_okrug on msk_okrug.id_okrn = msk_oo.id_msk_okrug where no_spt='0' and msk_oo_block='1' and spt_api_oo_year = '".$fa1."' ".$ftf." group by msk_oo_id order by mrsd_num, msk_oo_name
       // ->JOIN( 'spt_api_oo', 'msk_oo.ekis_id','=', 'spt_api_oo.spt_api_oo_ekis_id' )
        //->WHERE ('spt_api_oo_year', '=', get_year_now())
        //->distinct('msk_oo_id')
        //->groupBy('okrug_name', 'mrsd_num', 'msk_oo_name','msk_oo_id', 'ekis_id' )
       // ->toSql();
       // ->get();
/*
     return  spt_kod::select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp') , DB::raw("' ' as field2"), 'spt_kod_kod'   ) //'spt_kod_so','spt_rezult_test_date' 'spt_kod_no13','spt_kod_otkaz', 'spt_kod_nouse',  DB::raw('row_number() OVER () as spt_npp'
    //->select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp'),'spt_kod_kod', s')
    // ->leftJoin('spt_rezult', 'spt_kod.spt_kod_id', '=', 'spt_rezult.spt_rezult_kod_id')
    // ->Join('spt_spr_status', 'spt_kod.spt_kod_id', '=', 'spt_spr_status.spt_spr_status_id')
    ->where ('spt_kod_active','=','0')
        ->where ('spt_kod_klass_id','=', $this->klass) //http://127.0.0.1:8000/apps/test/idtoexcel?class_id=12

        //->where('spt_kod_klass_id', '=',$rep_spt_pp)

        ->orderby('spt_npp')
        ->addSelect([
            'spt_rezult_test_date' => spt_rezult::select('spt_rezult_test_date')
                ->whereColumn('spt_rezult.spt_rezult_kod_id', 'spt_kod.spt_kod_id')
                ->where(['spt_rezult_status' => '2'])
                ->where('deleted_at', NULL)
                ->latest()
                ->take(1)
        ])
        ->addSelect([
            'spt_so_txt' => spt_spr_status::select('spt_spr_status_short')
                ->whereColumn('spt_spr_status_id', 'spt_kod.spt_kod_so')
                ->where(['spt_spr_status_status' => '1'])
                ->where('deleted_at', NULL)
                ->latest()
                ->take(1)
        ])
        ->addSelect([
            'spt_otkaz_txt' => spt_spr_status::select('spt_spr_status_short')
                ->whereColumn('spt_spr_status_id', 'spt_kod.spt_kod_otkaz')
                ->where(['spt_spr_status_status' => '1'])
                ->where('deleted_at', NULL)
                ->latest()
                ->take(1)
        ])
        ->addSelect([
            'spt_nouse_txt' => spt_spr_status::select('spt_spr_status_short')
                ->whereColumn('spt_spr_status_id', 'spt_kod.spt_kod_nouse')
                ->where(['spt_spr_status_status' => '1'])
                ->where('deleted_at', NULL)
                ->latest()
                ->take(1)
        ])
        ->addSelect([
            'spt_no13_txt' => spt_spr_status::select('spt_spr_status_short')
                ->whereColumn('spt_spr_status_id', 'spt_kod.spt_kod_no13')
                ->where(['spt_spr_status_status' => '1'])
                ->where('deleted_at', NULL)
                ->latest()
                ->take(1)
        ]);

*/
        $repp = new Collection($datab);
        $rep = $repp->whereNotNull('sum_pupil1');

        $rep->all();

        foreach ($rep as $key => $row) {
           if(!is_null( $row->ss)){ $row->per = round(100*$row->sum_pupil1/$row->ss,2);} else { $row->per = '-'; }
        }


        return $rep;

}

    public function headings(): array
{

    return [ "№П/П", "ОКРУГ" ,"МРСД" ,"ОО" ,"КОНТИНГЕНТ","OO_ID","OO_EKIS_ID","ЗАПЛАНИРОВАНО","%"];

}


}
