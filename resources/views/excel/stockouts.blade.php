<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="11">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="11">
                Stockouts {{ isset($data['selected_type']) ? '(' . $data['selected_type'] . ')' : '' }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="3">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr height="30px">
            <th colspan="3">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>
        <tr height="30px"></tr>

        <tr height="30px">
            <th>Sr. No</th>
            <th>Reg No</th>
            <th>Date</th>
            <th>Item</th>
            <th>Stockout Type</th>
            <th colspan="3">Remark</th>
            <th>Qty</th>
            <th>Cost</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['stockouts'] as $index => $stockout)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $stockout->id }}</td>
                <td>{{ $stockout->stock_out_date }}</td>
                <td>{{ $stockout->item->item_name }}</td>
                <td>{{ $stockout->stockOutType->stockout_type_name }}</td>
                <td colspan="3">{{ $stockout->remark }}</td>
                <td>{{ $stockout->qty }}</td>
                <td>{{ $stockout->price }}</td>
                <td>{{ $stockout->price * $stockout->qty }} </td>
            </tr>
        @endforeach
    </tbody>
</table>
