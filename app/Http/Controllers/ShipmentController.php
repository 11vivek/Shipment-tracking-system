<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $shipments = Shipment::when($search,function($q) use ($search){
            $q->where('tracking_number','like',"%$search%");
        })->paginate(10);

        return view('shipments.index',compact('shipments'));
    }

    public function show($id)
    {
        $shipment = Shipment::with('logs')->findOrFail($id);

        return view('shipments.show',compact('shipment'));
    }
}
