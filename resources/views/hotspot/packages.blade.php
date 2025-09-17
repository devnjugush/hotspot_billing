<!DOCTYPE html>
<html>
<head>
    <title>Hotspot Packages</title>
</head>
<body>
    <h1>Select a Package</h1>

    <form action="{{ route('hotspot.connect') }}" method="POST">
        @csrf
        @foreach($packages as $package)
            <div>
                <input type="radio" name="package_id" value="{{ $package->id }}" required>
                <strong>{{ $package->name }}</strong> - Ksh {{ $package->price }} for {{ $package->duration }} hours
            </div>
        @endforeach
        <button type="submit">Connect & Pay</button>
    </form>
</body>
</html>
