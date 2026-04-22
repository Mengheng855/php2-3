<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function product(){
        return view('admin.product');
    }
    public function formAddProduct(){
        return view('admin.addProduct');
    }
    public function formEditProduct(){
        return view('admin.editProduct');
    }
}
