<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Owner;
use App\Models\Service;
use Illuminate\Database\Seeder;


class CarSeeder extends Seeder
{
    public function run()
    {
        Car::factory(5)->create()->each(function ($car) {

            $car->owner()->create(
                Owner::factory()->make()->toArray()
            );

            $car->services()->createMany(
                Service::factory(3)->make()->toArray()
            );
        });
    }
}

