@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6"> Shipments </h2>

<form method="GET" class="mb-6">

<input type="text" name="search" placeholder="Search Tracking Number" class="border p-2 rounded"/>

<button class="bg-blue-500 text-white px-4 py-2 rounded"> Search </button>

</form>

<div class="grid grid-cols-3 gap-6">

@foreach($shipments as $shipment)

<div class="bg-white p-5 rounded shadow">

<h3 class="font-bold text-lg"> {{$shipment->tracking_number}} </h3>

<p class="text-gray-600"> Receiver: {{$shipment->receiver_name}} </p>

<p> City: {{$shipment->destination_city}} </p>

<p class="mt-2">
<span class="bg-green-100 text-green-600 px-3 py-1 rounded">
@if($shipment->status == 'Pending')
<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded"> Pending </span>
@elseif($shipment->status == 'In Transit')
<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded"> In Transit </span>
@elseif($shipment->status == 'Delivered')
<span class="bg-green-100 text-green-700 px-3 py-1 rounded"> Delivered </span>
@endif
</span>
</p>
<a href="/shipments/{{$shipment->id}}" class="block mt-4 text-blue-600"> View Details -> </a>
</div>
@endforeach
</div>
<div class="mt-6">
{{$shipments->links()}}
</div>
@endsection