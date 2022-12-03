<table>
    <thead>
        <tr height="30px">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="8">
                Purchases List
            </th>
        </tr>
        <tr height="30px">
            <th colspan="2">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="2">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr height="30px"></tr>

        <tr height="30px">
            <th>Sr. No</th>
            <th>Invoice No</th>
            <th>Date</th>
            <th>Supplier</th>
            <th>Due Date</th>
            <th>Payment</th>
            <th>Discount</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['purchases'] as $index => $purchase)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $purchase->invoice_no }}</td>
                <td>{{ $purchase->purchase_date }}</td>
                <td>{{ $purchase->supplier?->supplier_name }}</td>
                <td>{{ $purchase->due_date }}</td>
                <td>{{ $purchase->paymentType->payment_type_name }}</td>
                <td>{{ $purchase->discount_amount }}</td>
                <td>{{ $purchase->total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
