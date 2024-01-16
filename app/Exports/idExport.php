<?php
namespace App\Exports;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use App\Models\spt_klass;
use App\Models\spt_rezult;
use App\Models\spt_kod;
use App\Models\Spt_spr_status;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class idExport implements FromQuery, WithHeadings
{
    use Exportable;

   // protected $requestStack;

  //  public function __construct(RequestStack $requestStack)
   // {
       // $this->requestStack = $requestStack;
    //}//
   protected $spt_klass;
  public function __construct($spt_klass) {
            $this->klass = $spt_klass;
      //$this->request['spt_klass_id'];
}
    public function query()
    {
       // $request = $this->requestStack->getCurrentRequest();
      return  spt_kod::select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp') , DB::raw("' ' as field2"), 'spt_kod_kod'   ) //'spt_kod_so','spt_rezult_test_date' 'spt_kod_no13','spt_kod_otkaz', 'spt_kod_nouse',  DB::raw('row_number() OVER () as spt_npp'
      //->select(DB::raw('row_number() OVER (ORDER BY spt_kod_id,spt_kod_kod ) as spt_npp'),'spt_kod_kod', s')
     // ->leftJoin('spt_rezult', 'spt_kod.spt_kod_id', '=', 'spt_rezult.spt_rezult_kod_id')
           // ->Join('spt_spr_status', 'spt_kod.spt_kod_id', '=', 'spt_spr_status.spt_spr_status_id')
           ->where ('spt_kod_active','=','0')
          ->where ('spt_kod_klass_id','=', $this->klass) //http://127.0.0.1:8000/apps/test/idtoexcel?class_id=12

          //->where('spt_kod_klass_id', '=',$rep_spt_pp)
          //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
          // ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
          //  ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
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


     
    }

    public function headings(): array
    {
        //"п/п",
        return [
            "п/п",
            "ФИО",
            "ID",
            "Дата выполнения",
            "S/O",
            "ОТКАЗ",
            "Не учитывать",
            "Нет 13",
            "ПРИМЕЧАНИЕ"
            ];
    }


}
