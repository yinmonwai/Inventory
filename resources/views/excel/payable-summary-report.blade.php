<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="6">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="6">
                Payables Summary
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
            <th>Supplier</th>
            <th>Opening</th>
            <th>Credit Purchases</th>
            <th>Payment</th>
            <th>Closing</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['payables'] as $index => $payable)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $payable['supplier_name'] }}</td>
                <td>{{ $payable['opening'] }}</td>
                <td>{{ $payable['credit_purchases'] }}</td>
                <td>{{ $payable['payment'] }}</td>
                <td>{{ $payable['closing'] }}</td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="5">Total</td>
            <td>{{ $data['total'] }}</td>
        </tr>
    </tbody>
</table>
