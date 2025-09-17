@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Package</h2>

    <form action="{{ route('packages.store') }}" method="POST">
        @csrf
        @include('packages.form')
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
