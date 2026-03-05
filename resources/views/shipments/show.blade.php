@extends('layouts.app')
@section('content')
<div class="bg-white p-8 rounded shadow">

<h2 class="text-2xl font-bold mb-4"> Tracking Number: {{$shipment->tracking_number}}</h2>

<p><b>Sender:</b> {{$shipment->sender_name}}</p>
<p><b>Receiver:</b> {{$shipment->receiver_name}}</p>
<p><b>Status:</b> 
@if($shipment->status == 'Pending')
<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded"> Pending </span>
@elseif($shipment->status == 'In Transit')
<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded"> In Transit </span>
@elseif($shipment->status == 'Delivered')
<span class="bg-green-100 text-green-700 px-3 py-1 rounded"> Delivered </span>
@endif
</p>
<hr class="my-6">

<h3 class="text-xl font-bold mb-4"> Shipment Timeline </h3>
<div class="border-l-2 border-blue-500 pl-6">
@foreach($shipment->logs as $log)
<div class="mb-6">
<div class="w-3 h-3 bg-blue-500 rounded-full -ml-8 mb-2"></div>
<p class="font-semibold"> {{$log->status}} </p>
<p class="text-gray-500"> Location: {{$log->location}} </p>
<p class="text-sm text-gray-400"> {{$log->created_at}} </p>
</div>
@endforeach
</div>
</div>
@endsection