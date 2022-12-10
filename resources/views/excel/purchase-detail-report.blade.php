<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="6">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="6">
                Purchase Details
            </th>
        </tr>
        <tr height="30px">
            <th colspan="6">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="6">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr height="30px"></tr>

        <tr height="30px">
            <th>Sr. No</th>
            <th>Purchase Date</th>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['purchaseDetails'] as $index => $detail)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->purchase->purchase_date }}</td>
                <td>{{ $detail->item->item_name }}</td>
                <td>{{ $detail->price }}</td>
                <td>{{ $detail->qty }}</td>
                <td>{{ $detail->amount }} </td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="5">Total</td>
            <td>{{ $data['purchaseDetails']->sum('amount') }}</td>
        </tr>
    </tbody>
</table>
