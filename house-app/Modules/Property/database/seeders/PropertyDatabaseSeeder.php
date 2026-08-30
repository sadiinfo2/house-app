<?php

namespace Modules\Property\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Property\Models\PropertyType;
use Modules\Property\Models\UnitType;

class PropertyDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Residential', 'Commercial', 'Mixed Use'] as $name) {
            PropertyType::updateOrCreate(['slug' => str($name)->slug()], ['name' => $name, 'status' => 'active']);
        }

        foreach (['Flat', 'Shop', 'Office', 'Room', 'Garage'] as $name) {
            UnitType::updateOrCreate(['slug' => str($name)->slug()], ['name' => $name, 'status' => 'active']);
        }
    }
}
