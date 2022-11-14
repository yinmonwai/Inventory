<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Sales Detail</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Sales Detail</p>
    </div>

    <div class="mb-5">
        <div style="float: left; width: 40%;" class="text-xs">
            <div>
                Date From: {{ $data['date_from'] }}
            </div>
            <div>
                Date To: {{ $data['date_to'] }}
            </div>
            <div>
                {{-- Selected Reports: {{ $data['selected_reports'] }} --}}
            </div>
            {{-- <div>
                Check Out: {{ $data['departure'] }}
            </div> --}}
        </div>
        <div style="float: right; width: 50%;" class="text-xs">
        </div>
        <div style="float: right; width: 50%;" class="text-right text-xs"></div>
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
                <x-th-mpdf width="80px" align="center">Sr. No</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Invoice No</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Date</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Code</x-th-mpdf>
                <x-th-mpdf>Item</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Price</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Qty</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Amount</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['saleDetails'] as $index => $detail)
                <tr>
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $detail->sale->invoice_no }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $detail->sale->sale_date }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $detail->item->item_code }}</x-td-mpdf>
                    <x-td-mpdf>{{ $detail->item->item_name }}</x-td-mpdf>
                    <x-td-mpdf align="right">
                        {{ number_format($detail->price, 0, '.', ',') }}
                    </x-td-mpdf>
                    <x-td-mpdf align="center">{{ $detail->qty }}</x-td-mpdf>
                    <x-td-mpdf align="right">
                        {{ number_format($detail->price * $detail->qty, 0, '.', ',') }}
                    </x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
