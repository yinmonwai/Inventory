<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Room Invoice</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-auto-mpdf />

    <div class="text-center mt-8">
        <p>Invoice</p>
    </div>

    <div style="padding-bottom: 3px">
        <div style="float: left; width: 50%;" class="text-xs">
            <div>
                {{-- @isset($data['customer_name']) --}}
                <div>
                    <span style="margin-right: 12px">Customer: </span> {{ isset($data['customer_name']) ? $data['customer_name'] : '' }}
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
                    <x-td-mpdf>{{ $detail->item->item_name }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($detail->price, 0, '.', ',') }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $detail->qty }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($detail->price * $detail->qty, 0, '.', ',') }}</x-td-mpdf>
                </tr>
            @endforeach

            <tr style="border: none">
                <x-td-mpdf style="border: none" colspan="4" align="right">Sub Total:</x-td-mpdf>
                <x-td-mpdf style="border: none" align="right">{{ number_format($data['sub_total'], 0, '.', ',') }}</x-td-mpdf>
            </tr>
            <tr style="border: none">
                <x-td-mpdf style="border: none" colspan="4" align="right"> Discount:</x-td-mpdf>
                <x-td-mpdf style="border: none" align="right">
                    {{ number_format(($data['discount_amount'] + $data['saleDetails']->sum('discount_amount') * -1) * -1, 0, '.', ',') }}
                </x-td-mpdf>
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

    {{-- <x-mpdf-page-footer /> --}}
</body>

</html>
