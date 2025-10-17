<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\carDetalis;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            error_reporting(0);
            $orders = carDetalis::get();
            return view('admin.orders', compact('orders'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }

    // Delete Order
    public function delete(Request $request)
    {
    }

    // Refund Order
    public function refund(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required',
            ],

        );
        if ($validator->fails()) {
            throw new Exception($validator->errors()->first());
        }
    }
}
