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
            <th>Reg No</th>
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
                <td>{{ $index + 1 }}</td>
                <td>{{ $expense->id }}</td>
                <td>{{ $expense->expense_date }}</td>
                <td>{{ $expense->expenseType->expense_type_name }}</td>
                <td>{{ $expense->description }}</td>
                <td>{{ $expense->price }}</td>
                <td>{{ $expense->qty }}</td>
                <td>{{ $expense->amount }}
                </td>
            </tr>
        @endforeach
        <tr height="30px">
            <td colspan="7">Total</td>
            <td>{{ $data['expenses']->sum('amount') }}</td>
        </tr>
    </tbody>
</table>
