<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDynamicPageDataRequest;
use App\Http\Requests\UpdateDynamicPageDataRequest;
use App\Models\DynamicPageData;
use Illuminate\Http\Request;

class DynamicPageDataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }


    public function getInstructions(Request $request)
    {
      try {
        try {
        $data = DynamicPageData::where('name','instructions2')->firstOrFail();
        }
        catch (\Exception $e) {
          $instructions = new DynamicPageData;
          $instructions->name = 'instructions2';
          $rows['categories']=[];
          $rows['categories'][0]['title']="Заголовок";
          $rows['categories'][0]['subcategories']=[];
          $instructions->page_data =json_encode($rows);
          $instructions->save();

        }
        $data = DynamicPageData::where('name','instructions2')->firstOrFail();
        return $data['page_data'];

      } catch (\Exception $e) {

        $data['title']="Not found";
        $data['data']="";
        return json_encode($data);
      }

    }


    public function saveInstructions(Request $request)
    {
      try {
        $data = DynamicPageData::where('name','instructions2')->firstOrFail();
        $data['page_data->categories']= $request->input('instruction');
        $data->save();
        return json_encode(['status'=>'ok']);

      } catch (Exception $e) {
        return json_encode(['status'=>'error']);
      }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDynamicPageDataRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDynamicPageDataRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DynamicPageData  $dynamicPageData
     * @return \Illuminate\Http\Response
     */
    public function show(DynamicPageData $dynamicPageData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DynamicPageData  $dynamicPageData
     * @return \Illuminate\Http\Response
     */
    public function edit(DynamicPageData $dynamicPageData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDynamicPageDataRequest  $request
     * @param  \App\Models\DynamicPageData  $dynamicPageData
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDynamicPageDataRequest $request, DynamicPageData $dynamicPageData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DynamicPageData  $dynamicPageData
     * @return \Illuminate\Http\Response
     */
    public function destroy(DynamicPageData $dynamicPageData)
    {
        //
    }
}
