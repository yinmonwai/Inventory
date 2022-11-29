<table>
    <thead>
        <tr>
            <th height="30px" colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="8">
                Expense Summary
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="8">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="8">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr>
            <th height="30px" align="left">Sr. No</th>
            <th align="left">Expense Type</th>
            <th align="right">Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['expenseTypes'] as $index => $type)
            <tr>
                <td height="30px" align="center">{{ $index + 1 }}</td>
                <td align="left">{{ $type->expense_type_name }}</td>
                <td align="right">{{ number_format($type->expenses->sum('amount')) }} </td>
            </tr>
        @endforeach
    </tbody>
</table>
