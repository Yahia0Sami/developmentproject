@extends('layout.app')

@section('content')
<div class="container py-4">
    <h1 class="display-6 fw-bold mb-4">✏️ Edit Product: {{ $product->name }}</h1>
    @include('admin.products.form')
</div>
@endsection