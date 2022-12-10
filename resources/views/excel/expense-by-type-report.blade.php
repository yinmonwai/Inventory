@foreach ($data['expenseGroup'] as $key => $expenses)
    <table>
        <thead>
            @if ($loop->first)
                <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
                    <th colspan="8">
                        {{ config('app.name') }} {{ config('app.address') }}
                    </th>
                </tr>
                <tr height="40px" align="center" style="font-weight: bold;">
                    <th colspan="8">
                        Expense By Type
                    </th>
                </tr>
                <tr height="30px">
                    <th colspan="8">
                        Date From: {{ $data['date_from'] }}
                    </th>
                </tr>
                <tr height="30px">
                    <th colspan="8">
                        Date To: {{ $data['date_to'] }}
                    </th>
                </tr>

                <tr height="30px"></tr>
            @endif
            <tr height="30px">
                <th colspan="8">
                    Expense Type: {{ $key }}
                </th>
            </tr>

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
            @foreach ($expenses as $index => $expense)
                <tr height="30px">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $expense->id }}</td>
                    <td>{{ $expense->expense_date }}</td>
                    <td>{{ $expense->expenseType->expense_type_name }}</td>
                    <td>{{ $expense->description }}</td>
                    <td>{{ $expense->price }}
                    </td>
                    <td>{{ $expense->qty }}</td>
                    <td>{{ $expense->price * $expense->qty }}
                    </td>
                </tr>
            @endforeach
            <tr height="30px">
                <td colspan="7" style="text-align: right">Total</td>
                <td colspan="1">
                    {{ $expenses->sum('amount') }}
                </td>
            </tr>
        </tbody>
    </table>
@endforeach
