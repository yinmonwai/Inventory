<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="5">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="5">
                Expense Summary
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
            <th colspan="3">Expense Type</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['expenseTypes'] as $index => $type)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td colspan="3">{{ $type->expense_type_name }}</td>
                <td>{{ $type->expenses->sum('amount') }} </td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="4">Total</td>
            <td>{{ $data['total'] }}</td>
        </tr>
    </tbody>
</table>
