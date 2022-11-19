    <table>
        <thead>
            <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
                <th colspan="7">
                    {{ config('app.name') }} {{ config('app.address') }}
                </th>
            </tr>
            <tr height="40px" align="center" style="font-weight: bold;">
                <th colspan="7">
                    Items - {{ $data['list_type'] }}
                </th>
            </tr>
            <tr height="30px">
                <th colspan="2">
                    Date: {{ $date }}
                </th>
            </tr>
            <tr height="30px"></tr>

            <tr height="30px">
                <th>Sr. No</th>
                <th>Item Code</th>
                <th>Item</th>
                <th>Unit</th>
                <th>Sales Price</th>
                <th>Reorder</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['items'] as $index => $item)
                <tr height="30px">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->item_code }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>{{ (float) $item->sales_price }}</td>
                    <td>{{ $item->reorder }}</td>
                    <td>{{ $item->current_qty }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
