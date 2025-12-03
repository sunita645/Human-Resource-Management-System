<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RegionsModel;

class RegionsController extends Controller{
    public function index(Request $request){
        $data['getRecord'] = RegionsModel::getRecord($request);
    return view('backend.regions.list',$data);
    }
    public function add(Request $request){
        return view('backend.regions.add');
    }

      public function add_post(Request $request){

       $user = request()->validate([
        'region_name' => 'required'
       ]);

       $user = new RegionsModel;
       $user->region_name = trim($request->region_name);
        $user->save();

        return redirect('admin/regions')->with('success','Regions sucessfully add');
    }

     public function edit($id, Request $request){
        $data['getRecord'] = RegionsModel::find($id);
        return view('backend.regions.edit',  $data);
     }

     public function update_edit($id, Request $request){
         $user = request()->validate([
        'region_name' => 'required'
       ]);

       $user = RegionsModel::find($id);
       $user->region_name = trim($request->region_name);
        $user->save();

        return redirect('admin/regions')->with('success','Regions sucessfully update');
     }

     public function delete($id){
        $deleteuser = RegionsModel::find($id);
         $deleteuser -> delete();
        return redirect()->back()->with('error','Regions sucessfully delete');

     }
        }
