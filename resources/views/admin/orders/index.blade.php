@extends('layout.app')

@section('content')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1 class="text-dark fw-bold mb-0">
            <i class="bi bi-journal-check me-2 text-success"></i> Order Management
        </h1>
        {{-- Button for creating a new order/report is usually not needed here, but for demonstration --}}
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    {{-- Order Filters/Search Card (Improved Layout) --}}
    <div class="card shadow-lg border-0 mb-4 bg-light">
        <div class="card-body">
            <h5 class="card-title text-success fw-semibold mb-3"><i class="bi bi-funnel me-1"></i> Filter & Search</h5>
            <form class="row g-3">
                <div class="col-md-3 col-sm-6">
                    <label for="orderStatus" class="form-label small text-muted">Status</label>
                    <select id="orderStatus" class="form-select form-select-sm shadow-sm">
                        <option selected>All</option>
                        <option>Pending</option>
                        <option>Processing</option>
                        <option>Shipped</option>
                        <option>Delivered</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-5 col-sm-6">
                    <label for="searchQuery" class="form-label small text-muted">Search (ID, Customer, Email)</label>
                    <input type="text" class="form-control form-control-sm shadow-sm" id="searchQuery" placeholder="Order ID, customer name, or email">
                </div>
                <div class="col-md-2 col-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-success btn-sm w-100 shadow-sm">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
                <div class="col-md-2 col-6 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 shadow-sm">
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0 fw-bold">Order List <span class="badge bg-light text-success ms-2">{{ $orders->count() ?? 0 }}</span></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Date</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td><span class="fw-bold">${{ number_format($order->total_amount, 2) }}</span></td>
                            <td>
                                @php
                                    $badgeClass = match($order->status) {
                                        'Delivered' => 'bg-success',
                                        'Shipped' => 'bg-info',
                                        'Processing' => 'bg-primary',
                                        'Cancelled' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} p-2">{{ $order->status }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info text-white me-1" title="View Details">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-secondary" title="Update Status">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle h4 d-block mb-2"></i>
                                No orders found matching your criteria.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Pagination (Placeholder for actual Laravel pagination) --}}
        <div class="card-footer bg-white d-flex justify-content-center">
            @if(method_exists($orders, 'links'))
                {{ $orders->links() }}
            @else
                {{-- Mock Pagination for demonstration if $orders is a simple Collection --}}
                <nav aria-label="Order Pagination">
                    <ul class="pagination mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>

</div>
@endsection