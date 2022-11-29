<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="8">
                Expense Details ({{ $data['resultFilter'] }})
            </th>
        </tr>
        <tr height="30px">
            <th colspan="8">
                Date From: {{ $data['date_from'] }}
            </th>
        </tr>
        <tr>
            <th height="30px" colspan="8">
                Date To: {{ $data['date_to'] }}
            </th>
        </tr>

        <tr height="30px"></tr>

        <tr height="30px">
            <th width="80px">Sr. No</th>
            <th width="80px">Reg No</th>
            <th>Date</th>
            <th>Expense Type</th>
            <th>Description</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['expenses'] as $index => $expense)
            <tr height="30px">
                <td align="center">{{ $index + 1 }}</td>
                <td align="center">{{ $expense->id }}</td>
                <td>{{ $expense->expense_date }}</td>
                <td>{{ $expense->expenseType->expense_type_name }}</td>
                <td>{{ $expense->description }}</td>
                <td align="right">{{ number_format($expense->price, 0, '.', ',') }}</td>
                <td align="center">{{ $expense->qty }}</td>
                <td align="right">{{ number_format($expense->price * $expense->qty, 0, '.', ',') }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
