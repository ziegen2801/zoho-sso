<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Service;
use Illuminate\Http\Request;


class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with(['owner','services'])->get();
        return view('cars', compact('cars'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'brand' => 'required',
        'year' => 'required|integer',
        'price' => 'required|numeric',

        'owner_name' => 'required|string',
        'owner_phone' => 'required|string',
    ]);

    $car = Car::create([
        'name'  => $request->name,
        'brand' => $request->brand,
        'year'  => $request->year,
        'price' => $request->price,
    ]);

    // 🔥 THIS IS WHERE YOUR ERROR WAS
    $car->owner()->create([
        'name'  => $request->owner_name,
        'phone' => $request->owner_phone,
    ]);

    return redirect()->route('cars.index');
}

    public function addService(Request $request)
    {
        $request->validate([
            'car_id' => 'required',
            'service_type' => 'required',
            'cost' => 'required|numeric',
        ]);

        Service::create($request->all());

        return back();
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return back();
    }
    public function edit(Car $car)
    {
        $request=DB::table('cars')->where('id',$car->id)->get();
    }
}
