<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function category(){
        return view('admin.category');
    }
    public function formAddCategory(){
        return view('admin.addCategory');
    }
    public function formEditCategory(){
        return view('admin.editCategory');
    }
}
