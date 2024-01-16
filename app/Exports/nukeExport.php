<?php
namespace App\Exports;

use App\Models\spt_test_nuke;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

ini_set("memory_limit", "512M");
class nukeExport implements FromQuery, WithHeadings
{
    use Exportable;

    public function query()
    {
        //$userId = auth()->user()->spt_user_id;
        //if (!is_null($userId)) {
          // $y_id =  get_year_now();
           // $oo_id = get_user_oo($userId);

      //      get_user_oo($userId);

        //    $data=  spt_test_nuke::select('spt_test_nuke_id', 'spt_test_nuke_log', 'spt_test_nuke_time', 'spt_test_nuke_ip', 'spt_test_nuke_text_modify', 'spt_test_nuke_text_sample', 'spt_test_nuke_kod', 'spt_test_nuke_klass', 'spt_test_nuke_text_id',
          //      'spt_klass_id', 'msk_oo_name','spt_klass_oo_bd_id_adr_name','okrug_name','spt_test_nuke.created_at', 'spt_test_nuke.updated_at')
            $data=  spt_test_nuke::select('spt_test_nuke_id', 'spt_test_nuke_log', 'spt_test_nuke_time', 'spt_test_nuke_ip', 'spt_test_nuke_text_modify', 'spt_test_nuke_text_sample', 'spt_test_nuke_kod', 'spt_test_nuke_klass', 'spt_test_nuke_text_id',
               'created_at', 'updated_at');

            //    ->Join('spt_kod', 'spt_test_nuke.spt_test_nuke_kod', '=', 'spt_kod.spt_kod_kod')
             //   ->Join('spt_klass', 'spt_kod.spt_kod_klass_id', '=', 'spt_klass.spt_klass_id')
             //   ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
             //   ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn');
                //->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            //->where('spt_klass_u_year','=', $y_id);
          //      if (get_user_alloo($userId)==0){
            //        $data=$data->where('spt_klass_oo_bd_id','=',$oo_id);
              //  }
            $data=$data->orderby('spt_test_nuke_id','desc');

            return $data;

    //}
    }

    public function headings(): array
    {

      //  return ["ID","ЛОГ","ВРЕМЯ","IP","ИЗМЕНЕННЫЙ ТЕКСТ","ИСХОДНЫЙ ТЕКСТ","КОД", "ID_ВОПРОСА", "id КЛАССА","класс","Литера", "ОО","Адрес","Округ", "Дата","Дата_upd"];
        return ["ID","ЛОГ","ВРЕМЯ","IP","ИЗМЕНЕННЫЙ ТЕКСТ","ИСХОДНЫЙ ТЕКСТ","КОД", "ID_ВОПРОСА", "id КЛАССА", "Дата","Дата_upd"];

    }


}
