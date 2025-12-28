@extends('layout.app')

@section('content')
<div class="container py-4">

    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="fw-bold mb-3">
                <i class="bi bi-receipt"></i> Order #{{ $order->id }}
            </h3>

            <!-- ORDER DETAILS -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <h5 class="fw-semibold">Order Summary</h5>
                    <p class="mb-1"><strong>Status:</strong> 
                        <span class="badge 
                            @if($order->status == 'pending') bg-warning text-dark
                            @elseif($order->status == 'processing') bg-primary
                            @elseif($order->status == 'shipped') bg-info text-dark
                            @elseif($order->status == 'completed') bg-success
                            @else bg-danger
                            @endif
                        ">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                    <p class="mb-1"><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>
                </div>

                <div class="col-md-4">
                    <h5 class="fw-semibold">Customer</h5>
                    <p class="mb-1">{{ $order->user->name }}</p>
                    <p class="mb-1">{{ $order->user->email }}</p>
                </div>

                <!-- Update Status -->
                <div class="col-md-4">
                    <h5 class="fw-semibold">Update Status</h5>
                    <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                        @csrf
                        @method('PATCH')

                        <select name="status" class="form-select mb-2">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>

                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-check2-circle"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ORDER ITEMS -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="fw-bold mb-3"><i class="bi bi-box-seam"></i> Order Items</h4>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th width="15%">Price</th>
                            <th width="10%">Qty</th>
                            <th width="15%">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $item->product->name }}
                                </td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach

                        <tr class="table-secondary fw-bold">
                            <td colspan="3" class="text-end">Grand Total:</td>
                            <td>${{ number_format($order->total, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
