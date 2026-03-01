<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductEnquiryController extends Controller
{
    public function send(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        return view('emails.product_enquiry', [
            'product' => $product,
            'data' => $data,
        ]);
    }
}