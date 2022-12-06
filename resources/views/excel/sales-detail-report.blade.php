<table>
    <thead>
        <tr height="30px">
            <th colspan="5">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="5">
                Sales Detail Report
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
            <th>Item Code</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['saleDetails'] as $index => $detail)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->item->item_code }}</td>
                <td>{{ $detail->item->item_name }}</td>
                <td>{{ $detail->total_qty }}</td>
                <td>{{ $detail->total_sale }}</td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="4">Total</td>
            <td>{{ $data['saleDetails']->sum('total_sale') }}</td>
        </tr>
    </tbody>
</table>
