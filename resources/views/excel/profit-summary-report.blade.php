<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="8">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>

        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="8">
                Profit Summary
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
            <th colspan="3">Income</th>
            <th>Amount</th>
            <th colspan="3">Expense</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @for ($i = 0; $i < $data['range']; $i++)
            <tr height="30px">
                <td align="left" colspan="3">{{ isset($data['incomes'][$i]) ? $data['incomes'][$i]->income : '' }}</td>
                <td align="right">
                    {{ isset($data['incomes'][$i]) ? $data['incomes'][$i]->amount : '' }}
                </td>

                {{-- Expense --}}
                <td align="left" colspan="3">{{ isset($data['expenses'][$i]) ? $data['expenses'][$i]->expense : '' }}
                </td>
                <td align="right">
                    {{ isset($data['expenses'][$i]) ? $data['expenses'][$i]->amount : '' }}
                </td>
            </tr>
        @endfor
        <tr height="30px">
            <td align="left" colspan="3"><span>Total Income</span></td>
            <td align="right"><span>{{ $data['total_income'] }}</span>
            </td>
            <td align="left" colspan="3"><span>Total Expense</span></td>
            <td align="right"><span>{{ $data['total_expense'] }}</span>
            </td>
        </tr>
        <tr height="30px">
            <td align="center" colspan=7><span>Profit</span></td>
            <td align="right">
                <span>{{ $data['profit'] }}</span>
            </td>
        </tr>
    </tbody>
</table>
