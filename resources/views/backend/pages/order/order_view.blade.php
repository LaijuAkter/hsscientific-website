@extends('backend.master')
@section('content')


<div class="container mx-auto px-4" style="padding-top: 50px;;">
    <div class="shadow border-b border-gray-200 sm:rounded-lg" style="padding: 20px;">
        <table id="orderTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Method</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sub Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery Charge</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grand Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody>
           
            </tbody>
        </table>
    </div>
</div>

@push('js')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(function () {
    const table = $('#orderTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.order.view') }}", 
        columns: [
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'payment_method', name: 'payment_method' },
            { data: 'sub_total', name: 'sub_total' },
            { data: 'delivery_charge', name: 'delivery_charge' },
            { data: 'grand_total', name: 'grand_total' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action' },
        ]
    });

    // ✅ Status update handler
    $('#orderTable').on('change', '.status-dropdown', function () {
        const status = $(this).val();
        const orderId = $(this).data('id');

        $.ajax({
            url: '{{ route("admin.order.updateStatus") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order_id: orderId,
                status: status
            },
            success: function (res) {
                alert(res.message || 'Status updated.');
            },
            error: function () {
                alert('Failed to update status.');
            }
        });
    });
});
</script>
@endpush


@endsection
