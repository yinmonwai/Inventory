@foreach ($data['expenseGroup'] as $key => $expenses)
    <table>
        <thead>
            @if ($loop->first)
                <tr>
                    <th height="30px" colspan="8">
                        {{ config('app.name') }} {{ config('app.address') }}
                    </th>
                </tr>
                <tr>
                    <th height="30px" colspan="8">
                        Expense By Type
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
            @endif
            <tr>
                <th height="30px" align="left" colspan="8">
                    Expense Type: {{ $key }}
                </th>
            </tr>

            <tr>
                <th height="30px" align="left">Sr. No</th>
                <th align="left">Reg No</th>
                <th>Date</th>
                <th>Expense Type</th>
                <th>Description</th>
                <th align="right">Price</th>
                <th align="center">Qty</th>
                <th align="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($expenses as $index => $expense)
                <tr>
                    <td height="30px" align="center">{{ $index + 1 }}</td>
                    <td align="center">{{ $expense->id }}</td>
                    <td align="left">{{ $expense->expense_date }}</td>
                    <td align="left">{{ $expense->expenseType->expense_type_name }}</td>
                    <td align="left">{{ $expense->description }}</td>
                    <td align="right">{{ number_format($expense->price, 0, '.', ',') }}
                    </td>
                    <td align="center">{{ $expense->qty }}</td>
                    <td align="right">{{ number_format($expense->price * $expense->qty, 0, '.', ',') }}
                    </td>
                </tr>
            @endforeach
            <tr class="divide-x">
                <td height="30px" colspan="7" align="center">Total</td>
                <td colspan="1" align="right">
                    {{ number_format($expenses->sum('amount'), 0, '.', ',') }}
                </td>
            </tr>
        </tbody>
    </table>
@endforeach
