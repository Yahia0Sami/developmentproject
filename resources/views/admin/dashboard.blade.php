@extends('layouts.dashboard')

@section('content')

<div class="container py-5">
    <h1 class="text-dark fw-bold mb-4">
        <i class="bi bi-speedometer2 me-2 text-primary"></i> Store Admin Dashboard
    </h1>
    <p class="text-muted mb-5">Overview of key store metrics and recent activities.</p>

    <!-- 1. Key Metrics Cards -->
    <div class="row g-4 mb-5">
        
        <!-- Total Products Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-primary border-5 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted fw-bold mb-1">Total Products</p>
                            <h2 class="display-5 fw-bolder mb-0 text-primary">{{ number_format($totalProducts) }}</h2>
                        </div>
                        <i class="bi bi-box-seam h1 text-primary-emphasis opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="text-primary-emphasis small mt-3 d-block">Manage Products &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-success border-5 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted fw-bold mb-1">Total Orders</p>
                            <h2 class="display-5 fw-bolder mb-0 text-success">{{ number_format($totalOrders) }}</h2>
                        </div>
                        <i class="bi bi-receipt h1 text-success opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="text-success-emphasis small mt-3 d-block">View All Orders &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Recent Activity & Low Stock Alerts -->
    <div class="row g-4">
        
        <!-- Recent Orders Table -->
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold border-bottom">
                    <i class="bi bi-clock-history me-1"></i> Recent Orders
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Order ID</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="small"><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                                    <td>{{ $order->user->name ?? 'Guest User' }}</td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($order->status) {
                                                'Delivered' => 'bg-success',
                                                'Shipped' => 'bg-info',
                                                'Processing' => 'bg-primary',
                                                'Cancelled' => 'bg-danger',
                                                default => 'bg-warning',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $order->status }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 text-center">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">View All Orders</a>
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100 border-danger">
                <div class="card-header bg-danger text-white fw-bold border-bottom">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Low Stock Alerts
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-danger">
                                <tr>
                                    <th scope="col">Product</th>
                                    <th scope="col" class="text-center">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockProducts as $product)
                                <tr>
                                    <td class="small">{{ $product->name }}</td>
                                    <td class="text-center fw-bold text-danger">{{ $product->stock }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">All products appear to be well-stocked.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 text-center">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-danger btn-sm">Restock Inventory</a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection