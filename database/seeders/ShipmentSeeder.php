<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Shipment;
use App\Models\StatusLog;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Shipment::factory(50)->create()->each(function ($shipment) {
        StatusLog::create([
        'shipment_id'=>$shipment->id,
        'status'=>'Pending',
        'location'=>'Warehouse'
        ]);

        StatusLog::create([
        'shipment_id'=>$shipment->id,
        'status'=>'In Transit',
        'location'=>'Distribution Center'
        ]);

        });
    }
}
