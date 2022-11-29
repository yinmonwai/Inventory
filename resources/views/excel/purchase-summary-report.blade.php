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
        <tr>
            <th height="30px" colspan="8">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr height="30px"></tr>

        <tr height="30px">
            <th width="80px">Sr. No</th>
            <th width="80px">Reg No</th>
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
                <td align="center">{{ $index + 1 }}</td>
                <td align="center">{{ $summary->id }}</td>
                <td>{{ $summary->invoice_no }}</td>
                <td>{{ $summary->supplier?->supplier_name }}</td>
                <td>{{ $summary->purchase_date }}</td>
                <td align="right">{{ number_format($summary->cash, 0, '.', ',') }}</td>
                <td align="right">{{ number_format($summary->credit, 0, '.', ',') }}</td>
                <td align="right">{{ number_format($summary->total_amount, 0, '.', ',') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
