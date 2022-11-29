<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Sale Invoice</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">

    @if (app('Store')->is_slip_printer)
        <header class="text-center">
            <table border="0" style="width: 100%; border-collapse: collapse">
                <thead>
                    <tr>
                        <th colspan="5" class="text-xxs font-normal">
                            {{ ucwords(app('Store')->store_name) }}
                        </th>
                    </tr>
                    @if (app('Store')->is_visible)
                        <tr>
                            <th colspan="5" class="text-xxs font-normal">
                                {{ app('Store')->address . '.' }}
                                {{ isset(app('Store')->phone) ? ' Phone: ' . app('Store')->phone : '' }}
                            </th>
                        </tr>
                    @endif

                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" class="text-xxs">
                            {{ $data['customer_name'] ?? '' }}
                        </td>
                        <td colspan="3" class="text-xxs" align="right">
                            {{ now()->format('d-m-y g:i A') }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-xxs">
                            Inv No. {{ $data['invoice_no'] }}
                        </td>
                        <td colspan="3" class="text-xxs" align="right">
                            Date {{ $data['date'] }}
                        </td>
                    </tr>

                    <tr>
                        <x-th-mpdf-slip class="border-b border-t" align="left" width="7mm">No.</x-th-mpdf-slip>
                        <x-th-mpdf-slip class="border-b border-t" align="left" width="30mm">Item</x-th-mpdf-slip>
                        <x-th-mpdf-slip class="border-b border-t" align="center" width="5mm">Qty</x-th-mpdf-slip>
                        <x-th-mpdf-slip class="border-b border-t" align="right" width="12mm">Price</x-th-mpdf-slip>
                        <x-th-mpdf-slip class="border-b border-t" align="right" width="12mm">Amount</x-th-mpdf-slip>
                    </tr>
                </thead>
            </table>
        </header>

        <table border="0" style="width: 100%; border-collapse: collapse">
            <tbody>
                @foreach ($data['saleDetails'] as $index => $detail)
                    <tr>
                        <x-td-mpdf-slip align="left" width="7mm">{{ $index + 1 . '.' }}</x-td-mpdf-slip>
                        <x-td-mpdf-slip align="left" width="30mm">{{ $detail['item_name'] }}</x-td-mpdf-slip>
                        <x-td-mpdf-slip align="center" width="5mm">{{ $detail['qty'] }}</x-td-mpdf-slip>
                        <x-td-mpdf-slip align="right" width="12mm">
                            {{ number_format($detail['price'], 0, '.', ',') }}</x-td-mpdf-slip>
                        <x-td-mpdf-slip align="right" width="12mm">
                            {{ number_format($detail['price'] * $detail['qty'], 0, '.', ',') }}
                        </x-td-mpdf-slip>
                    </tr>
                @endforeach

                <tr style="border: none">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right">Sub Total:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border: none" align="right">
                        {{ number_format($data['sub_total'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right"> Discount:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border: none" align="right">
                        {{ number_format($data['discount_amount'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
                <tr style="">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right">Tax:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border-top: none; border-right: none; border-left: none" align="right">
                        {{ number_format($data['tax_amount'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right">Total:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border: none" align="right">
                        {{ number_format($data['total'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
                <tr style="">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right">Payment:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border-top: none; border-right: none; border-left: none" align="right">
                        {{ number_format($data['payment'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf-slip style="border: none" colspan="4" align="right">Balance:</x-td-mpdf-slip>
                    <x-td-mpdf-slip style="border: none" align="right">
                        {{ number_format($data['balance'], 0, '.', ',') }}
                    </x-td-mpdf-slip>
                </tr>
            </tbody>
        </table>
    @else
        <x-header-auto-mpdf />

        <div class="mt-8 text-center">
            <p>Invoice</p>
        </div>

        <div style="padding-bottom: 3px">
            <div style="float: left; width: 50%;" class="text-xs">
                <div>
                    {{-- @isset($data['customer_name']) --}}
                    <div>
                        <span style="margin-right: 12px">Customer: </span>
                        {{ isset($data['customer_name']) ? $data['customer_name'] : '' }}
                    </div>
                    {{-- @endisset --}}
                    <div>
                        Invoice No: {{ $data['invoice_no'] }}
                    </div>
                </div>
            </div>

            <div style="float: right; width: 50%;" class="text-right text-xs">
                <div>
                    Date: {{ $data['date'] }}
                </div>
                <div>
                    Print Date Time: {{ now()->format('d-m-Y g:i A') }}
                </div>
            </div>
            <div style="clear: both; margin: 0pt; padding: 0pt; "></div>
        </div>


        {{-- <div class="mt-8">
        <div style="float: left; width: 50%;" class="text-xs">
            Printed Date: {{ now()->format('Y-m-d g:i A') }}
        </div>
        <div style="float: right; width: 50%;" class="text-right text-xs">
            User Name: {{ auth()->user()->name }}
        </div>
        <div style="clear: both; margin: 0pt; padding: 0pt; "></div>
    </div> --}}

        <table border="1" style="width: 100%; border-collapse: collapse">
            <thead>
                <x-tr-mpdf-bg-primary>
                    <x-th-mpdf width="50px">No</x-th-mpdf>
                    <x-th-mpdf>Item</x-th-mpdf>
                    <x-th-mpdf align="right">Price</x-th-mpdf>
                    <x-th-mpdf align="center">Qty</x-th-mpdf>
                    <x-th-mpdf align="right">Amount</x-th-mpdf>
                </x-tr-mpdf-bg-primary>
            </thead>
            <tbody class="bg-white text-xs">
                @foreach ($data['saleDetails'] as $index => $detail)
                    <tr>
                        <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                        <x-td-mpdf>{{ $detail['item_name'] }}</x-td-mpdf>
                        <x-td-mpdf align="right">{{ number_format($detail['price'], 0, '.', ',') }}</x-td-mpdf>
                        <x-td-mpdf align="center">{{ $detail['qty'] }}</x-td-mpdf>
                        <x-td-mpdf align="right">{{ number_format($detail['price'] * $detail['qty'], 0, '.', ',') }}
                        </x-td-mpdf>
                    </tr>
                @endforeach

                <tr style="border: none">
                    <x-td-mpdf style="border: none" colspan="4" align="right">Sub Total:</x-td-mpdf>
                    <x-td-mpdf style="border: none" align="right">
                        {{ number_format($data['sub_total'], 0, '.', ',') }}</x-td-mpdf>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf style="border: none" colspan="4" align="right"> Discount:</x-td-mpdf>
                    <x-td-mpdf style="border: none" align="right">
                        {{ number_format($data['discount_amount'], 0, '.', ',') }}</x-td-mpdf>
                </tr>
                <tr style="">
                    <x-td-mpdf style="border: none" colspan="4" align="right">Tax:</x-td-mpdf>
                    <x-td-mpdf style="border-top: none; border-right: none; border-left: none" align="right">
                        {{ number_format($data['tax_amount'], 0, '.', ',') }}
                    </x-td-mpdf>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf style="border: none" colspan="4" align="right">Total:</x-td-mpdf>
                    <x-td-mpdf style="border: none" align="right">{{ number_format($data['total'], 0, '.', ',') }}
                    </x-td-mpdf>
                </tr>
                <tr style="">
                    <x-td-mpdf style="border: none" colspan="4" align="right">Payment:</x-td-mpdf>
                    <x-td-mpdf style="border-top: none; border-right: none; border-left: none" align="right">
                        {{ number_format($data['payment'], 0, '.', ',') }}
                    </x-td-mpdf>
                </tr>
                <tr style="border: none">
                    <x-td-mpdf style="border: none" colspan="4" align="right">Balance:</x-td-mpdf>
                    <x-td-mpdf style="border: none" align="right">{{ number_format($data['balance'], 0, '.', ',') }}
                    </x-td-mpdf>
                </tr>
            </tbody>
        </table>
    @endif
</body>

</html>
