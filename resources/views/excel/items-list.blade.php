    <table>
        <thead>
            <tr>
                <th height="30px" colspan="7">
                    {{ config('app.name') }} {{ config('app.address') }}
                </th>
            </tr>
            <tr>
                <th height="30px" colspan="7">
                    {{ $data['list_type'] }} Items
                </th>
            </tr>
            <tr>
                <th height="30px" colspan="2">
                    Date: {{ $date }}
                </th>
            </tr>

            <tr>
                <th height="30px" align="left">Sr. No</th>
                <th align="left">Item Code</th>
                <th align="left">Item</th>
                <th align="right">Unit</th>
                <th align="right">Sales Price</th>
                <th align="right">Reorder</th>
                <th align="right">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['items'] as $index => $item)
                <tr>
                    <td height="30px" align="left">{{ $index + 1 }}</td>
                    <td align="left">{{ $item->item_code }}</td>
                    <td align="left">{{ $item->item_name }}</td>
                    <td align="right">{{ $item->unit }}</td>
                    <td align="right">
                        {{ number_format($item->sales_price, 0, '.', ',') }}
                    </td>
                    <td align="right">{{ $item->reorder }}</td>
                    <td align="right">
                        {{ $item->current_qty }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
