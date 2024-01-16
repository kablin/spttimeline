<?php

namespace App\Http\Controllers;

use App\Models\spt_test_nuke;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NukeController extends Controller
{
    //
    public function index(Request $request)
    {

        $currentPage = $request->get('currentPage') ;
        $perPage = $request->get('perPage');
        $data =spt_test_nuke::orderby('created_at','DESC')->paginate($perPage,['*'],null,$currentPage);
        return json_encode($data);
    }
   
}
