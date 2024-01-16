<?php
namespace App\Exports;

use App\Models\spt_klass;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class testExport implements FromQuery, WithHeadings
{
    use Exportable;

    public function query()
    {
        $userId = auth()->user()->spt_user_id;
        if (!is_null($userId)) {
           $y_id =  get_year_now();
            $oo_id = get_user_oo($userId);

            get_user_oo($userId);

            $data=  spt_klass::select('spt_klass_num', 'spt_klass_liter', 'spt_klass_kolvo', 'spt_klass_status', 'spt_klass_date', 'spt_klass_rez_type', 'spt_klass_comment', 'mrsd_num', 'okrug_name', 'spt_klass_oo_bd_id', 'msk_oo_name', 'spt_klass_oo_bd_id_adr', 'spt_klass_oo_bd_id_adr_name', 'spt_klass_id', 'spt_klass_progress')
            ->Join('msk_oo', 'spt_klass.spt_klass_oo_bd_id', '=', 'msk_oo.msk_oo_id')
            ->Join('msk_okrug', 'msk_oo.id_msk_okrug', '=', 'msk_okrug.id_okrn')
            ->Join('mrsd_info', 'msk_oo.id_mrsd_num', '=', 'mrsd_info.mrsd_id')
            ->where('spt_klass_u_year','=', $y_id);
                if (get_user_alloo($userId)==0){
                    $data=$data->where('spt_klass_oo_bd_id','=',$oo_id);
                }
            $data=$data->orderby('spt_klass_id');

            return $data;

    }
    }

    public function headings(): array
    {
        return ["Номер класса", "Литера", "Колво учащихся", "Статус" ,"Дата","Тип результата","Комментарий","МРСД","Округ","ИД ОО","ОО","ИД адреса","Адрес","ИД класса", 'Прогресс'];
    }


}
