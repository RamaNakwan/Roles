<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function update(Request $request, Order $order)
    {
        auth()->loginUsingId(1);   
     $this->authorize('update', $order);
        $order->update($request->all());

        return response()->json([
            'status'=> 'success',
            'message' => 'تم التحديث بنجاح!',
            'data' => $order      
          ]);
    }
}



