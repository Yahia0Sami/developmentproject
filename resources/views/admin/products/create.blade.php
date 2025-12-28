@extends('layout.app')

@section('content')
<div class="container py-4">
    <h1 class="display-6 fw-bold mb-4">➕ Add New Product</h1>
    @include('admin.products.form')
</div>
@endsection