<h1>Car Management</h1>

@if ($errors->any())
<ul style="color:red">
    @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
</ul>
@endif

<form method="POST" action="{{ route('cars.store') }}">
@csrf

<h3>Car</h3>
<input name="name" placeholder="Car Name" required><br>
<input name="brand" placeholder="Brand" required><br>
<input name="year" placeholder="Year" required><br>
<input name="price" placeholder="Price" required><br>

<h3>Owner</h3>
<input name="owner_name" placeholder="Owner Name" required><br>
<input name="owner_phone" placeholder="Phone" required><br><br>

<button>Add Car</button>
</form>

<hr>

@foreach($cars as $car)
<h2>{{ $car->name }} ({{ $car->brand }})</h2>
<p>₹{{ $car->price }}</p>

<p><b>Owner:</b> {{ $car->owner->name }} ({{ $car->owner->phone }})</p>

<h4>Services</h4>
<ul>
@foreach($car->services as $service)
<li>{{ $service->service_type }} - ₹{{ $service->cost }}</li>
@endforeach
</ul>

<form method="POST" action="{{ route('services.store') }}">
@csrf
<input type="hidden" name="car_id" value="{{ $car->id }}">
<input name="service_type" placeholder="Service">
<input name="cost" placeholder="Cost">
<button>Add Service</button>
</form>

<form method="POST" action="{{ route('cars.destroy',$car) }}">
@csrf
@method('DELETE')
<button>Delete Car</button>
</form>
$request=DB::table('cars')->where('id',$car->id)->get();
<hr>
@endforeach
