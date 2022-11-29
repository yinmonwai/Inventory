<table>
    <thead>
        <tr>
            <th height="30px" colspan="7">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="7">
                Sales Summary ({{ $data['filters'] }}{{ $data['overDueOnly'] ? ', Overdue Only' : '' }})
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="2">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="2">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr>
            <th height="30px" align="left">Sr. No</th>
            <th align="left">Invoice No</th>
            <th align="left">Date</th>
            <th align="left">Customer</th>
            <th align="left">Payment Type</th>
            <th align="left">Due Date</th>
            <th align="right">Sub Total</th>
            <th align="right">Discount</th>
            <th align="right">Tax</th>
            <th align="right">Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['salesSummary'] as $index => $summary)
            <tr>
                <td height="30px" align="center">{{ $index + 1 }}</td>
                <td align="center">{{ $summary->invoice_no }}</td>
                <td>{{ $summary->sale_date }}</td>
                <td>{{ $summary->customer ? $summary->customer->customer_name : '' }}</td>
                <td>{{ $summary->paymentType->payment_type_name }}</td>
                <td>{{ $summary->due_date }}</td>
                <td align="right">{{ number_format($summary->sub_total) }}</td>
                <td align="right">{{ number_format($summary->discount_amount) }}</td>
                <td align="right">{{ number_format($summary->tax_amount) }}</td>
                <td align="right">{{ number_format($summary->total) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
