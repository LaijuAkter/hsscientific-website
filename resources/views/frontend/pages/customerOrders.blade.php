@extends('frontend.master')

@section('content')
    <div class="container py-5" style="background-color: #f0f8ff; min-height: 100vh;">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">🛒 Purchase History</h2>
            <p class="text-muted">Track all your recent purchases below.</p>
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm mt-2">
                ← Back
            </a>
        </div>

        @if (isset($orders) && $orders->count() > 0)
            <div class="table-responsive shadow rounded-4 overflow-hidden">
                <table class="table table-bordered table-hover align-middle mb-0 bg-white">
                    <thead class="table-light text-center">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product(s)</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Delivery</th>
                            <th scope="col">Total</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $index => $order)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>

                                {{-- Product names and quantities --}}
                                <td>
                                    @foreach ($order->orderDetails as $detail)
                                        <div class="mb-1">
                                            <strong>{{ $detail->product_name }}</strong>
                                            <small class="text-muted">(x{{ $detail->product_quantity }})</small>
                                        </div>
                                    @endforeach
                                </td>

                                {{-- Total quantity --}}
                                <td class="text-center">
                                    {{ $order->orderDetails->sum('product_quantity') }}
                                </td>

                               <td class="text-center">৳ {{ number_format((float) $order->delivery_charge, 2) }}</td>
<td class="text-center">৳ {{ number_format((float) $order->sub_total, 2) }}</td>

                                <td class="text-center">
                                    <a href="{{ route('customer.order.detail', $order->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center mt-5">
                <i class="bi bi-info-circle"></i> You haven't placed any orders yet.
            </div>
        @endif
    </div>
@endsection
