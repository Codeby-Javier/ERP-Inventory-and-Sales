@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Category Detail</h1>

    <div class="card">
        <div class="card-body">
            <h3>{{ $category->name }}</h3>
            <p>{{ $category->description }}</p>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
