<table>
    <thead>
        <tr>
            <th height="30px" colspan="5">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="5">
                Sales Detail Report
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
            <th align="left">Item Code</th>
            <th align="left">Item</th>
            <th align="center">Qty</th>
            <th align="right">Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['saleDetails'] as $index => $detail)
            <tr>
                <td height="30px" align="left">{{ $index + 1 }}</td>
                <td align="left">{{ $detail->item->item_code }}</td>
                <td align="left">{{ $detail->item->item_name }}</td>
                <td align="right">{{ $detail->total_qty }}</td>
                <td align="right">
                    {{ number_format($detail->total_sale) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
