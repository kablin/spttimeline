<?php
namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Http\Controllers\DecodeController;

ini_set("memory_limit", "512M");

class getSptRezKodeXlsx implements FromView
{


    public $spt_kod_kod;


    public function __construct($spt_kod_kod) {
        $this->kod = $spt_kod_kod;
    }




    public function view(): View
    {

        if (!is_null(auth()->user()->spt_user_id)) {

            if (!is_null($this->kod)) {
                $to = 0;
                $data = json_decode(DecodeController::getRezDecodedArrayF($this->kod, $to));
                return view('exports.personalresult', compact('data') );
            } else {
                $output['ERROR'] = "Запуск без параметра kod_";
                return json_encode($output);
            }
        }
        else {
            $output['ERROR']="Запуск без авторизации";
            return json_encode($output);
        }


    }




}
