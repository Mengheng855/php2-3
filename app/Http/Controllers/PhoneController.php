<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    public function index(){
        $data=Phone::all();
        return view('index',compact('data'));
    }
    public function insert(Request $req){
        $data=$req->validate([
            'model'=>'required',
            'brand'=>'required',
            'description'=>'required',
            'price'=>'numeric|required',
            'image'=>'required'
        ]);
        $data['image']='';
        if($req->hasFile('image')){
            $file=$req->file('image');
            $fileName=$file->getClientOriginalName();
            $file->move('image',$fileName);
            $data['image']='image/'.$fileName;
        }
        Phone::create($data);
        return redirect('/');
    }
    public function delete(Request $req){
        $id=$req->id;
        $data=Phone::findOrFail($id);
        $data->delete();
        return redirect('/');
    }
    public function edit(Request $req){
        $update=Phone::findOrFail($req->id);
        $data=$req->validate([
            'model'=>'required',
            'brand'=>'required',
            'description'=>'required',
            'price'=>'numeric|required',
            'image'=>'required'
        ]);
        $data['image']='';
        if($req->hasFile('image')){
            $file=$req->file('image');
            $fileName=$file->getClientOriginalName();
            $file->move('image',$fileName);
            $data['image']='image/'.$fileName;
        }
        $update->update($data);
        return redirect('/');
    }
}
