<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="8">
                Purchase Summary ({{ $data['filters'] }})
            </th>
        </tr>
        <tr height="30px">
            <th colspan="8">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="8">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr height="30px"></tr>

        <tr height="30px">
            <th>Sr. No</th>
            <th>Reg No</th>
            <th>Invoice No</th>
            <th>Supplier</th>
            <th>Purchase Date</th>
            <th>Cash</th>
            <th>Credit</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['purchaseSummary'] as $index => $summary)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $summary->id }}</td>
                <td>{{ $summary->invoice_no }}</td>
                <td>{{ $summary->supplier?->supplier_name }}</td>
                <td>{{ $summary->purchase_date }}</td>
                <td>{{ $summary->cash }}</td>
                <td>{{ $summary->credit }}</td>
                <td>{{ $summary->total_amount }}</td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="7">Total</td>
            <td>{{ $data['purchaseSummary']->sum('total_amount') }}</td>
        </tr>
    </tbody>
</table>
