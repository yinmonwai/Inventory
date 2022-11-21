    <table>
        <thead>
            <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
                <th colspan="8">
                    {{ config('app.name') }} {{ config('app.address') }}
                </th>
            </tr>
            <tr height="40px" align="center" style="font-weight: bold;">
                <th colspan="8">
                    Customers
                </th>
            </tr>
            <tr height="30px">
                <th colspan="2">
                    Date: {{ $date }}
                </th>
            </tr>
            <tr height="30px"></tr>

            <tr height="30px">
                <th width="80px">Sr. No</th>
                <th>Name</th>
                <th>Phone No.</th>
                <th>Email</th>
                <th>Address</th>
                <th>Credit Day</th>
                <th>Credit Limit</th>
                <th>Credit Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['customers'] as $index => $customer)
                <tr height="30px">
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $customer->customer_name }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->address }}</td>
                    <td align="center">{{ $customer->credit_day }}</td>
                    <td align="right">{{ number_format($customer->credit_amt) }}</td>
                    <td align="right">{{ number_format($customer->current_credit_amt) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
