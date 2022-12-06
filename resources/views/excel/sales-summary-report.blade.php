<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="10">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="10">
                Sales Summary ({{ $data['filters'] }}{{ $data['overDueOnly'] ? ', Overdue Only' : '' }})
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
            <th>Payment Type</th>
            <th>Due Date</th>
            <th>Sub Total</th>
            <th>Discount</th>
            <th>Tax</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['salesSummary'] as $index => $summary)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $summary->invoice_no }}</td>
                <td>{{ $summary->sale_date }}</td>
                <td>{{ $summary->customer ? $summary->customer->customer_name : '' }}</td>
                <td>{{ $summary->paymentType->payment_type_name }}</td>
                <td>{{ $summary->due_date }}</td>
                <td>{{ $summary->sub_total }}</td>
                <td>{{ $summary->discount_amount }}</td>
                <td>{{ $summary->tax_amount }}</td>
                <td>{{ $summary->total }}</td>
            </tr>
        @endforeach

            <tr height="30px">
                <td colspan="9">Total</td>
                <td>{{ $data['salesSummary']->sum('total') }}</td>
            </tr>
    </tbody>
</table>
