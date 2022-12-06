<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="8">
                Purchase Credit Settle {{ isset($data['filter']) ? '( Supplier: ' . $data['filter'] . ' )' : '' }}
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
            <th>Supplier</th>
            <th>Payment</th>
            <th colspan="4">Remark</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['pcss'] as $index => $pcs)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ $pcs->payment_date }}</td>
                <td>{{ $pcs->supplier->supplier_name }}</td>
                <td>{{ number_format($pcs->amount) }}</td>
                <td colspan="4">{{ $pcs->remark }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
