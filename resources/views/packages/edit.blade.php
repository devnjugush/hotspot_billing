@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Package</h2>

    <form action="{{ route('packages.update', $package->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('packages.form')
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
