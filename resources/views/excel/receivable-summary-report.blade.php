<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="6">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="6">
                Receivables Summary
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
            <th>Customer</th>
            <th>Opening</th>
            <th>Credit Sales</th>
            <th>Payment</th>
            <th>Closing</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['receivables'] as $index => $receivable)
            <tr height="30px">
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $receivable['customer_name'] }}</td>
                <td align="right">{{ $receivable['opening'] }}</td>
                <td align="right">{{ $receivable['credit_sales'] }}</td>
                <td align="right">{{ $receivable['payments'] }}</td>
                <td align="right">{{ $receivable['closing'] }}</td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="5">Total</td>
            <td>{{ $data['total'] }}</td>
        </tr>
    </tbody>
</table>
