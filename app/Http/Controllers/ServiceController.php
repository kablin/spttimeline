<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;


use Illuminate\Support\Facades\DB;
use SoapClient;

class ServiceController extends Controller
{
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
