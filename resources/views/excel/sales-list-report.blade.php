<table>
    <thead>
        <tr height="30px">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="8">
                Sales List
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
            <th>Customer</th>
            <th>Due Date</th>
            <th>Payment</th>
            <th>Discount</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['sales'] as $index => $sale)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $sale->invoice_no }}</td>
                <td>{{ $sale->sale_date }}</td>
                <td>{{ $sale->customer?->customer_name }}</td>
                <td>{{ $sale->due_date }}</td>
                <td>{{ $sale->paymentType->payment_type_name }}</td>
                <td>{{ $sale->discount_amount }}</td>
                <td>{{ $sale->total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
