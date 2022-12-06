<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="8">
                Sales Credit Settle {{ isset($data['filter']) ? '( Customer: ' . $data['filter'] . ' )' : '' }}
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
            <th>Date</th>
            <th>Customer</th>
            <th>Payment</th>
            <th colspan="4">Remark</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['scss'] as $index => $scs)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $scs->payment_date }}</td>
                <td>{{ $scs->customer->customer_name }}</td>
                <td>{{ number_format($scs->amount) }}</td>
                <td colspan="4">{{ $scs->remark }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
