<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProduct(){
        $product=Product::all();
        return responsee($product,200,'get product successfully');
    }
}
