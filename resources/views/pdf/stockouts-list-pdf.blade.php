<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Stockouts</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Stockouts {{ isset($data['selected_type']) ? '(' . $data['selected_type'] . ')' : '' }}</p>
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf width="80px">Sr. No</x-th-mpdf>
                <x-th-mpdf width="80px">Reg No</x-th-mpdf>
                <x-th-mpdf width="100px">Date</x-th-mpdf>
                <x-th-mpdf width="150px">Item</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Qty</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Cost</x-th-mpdf>
                <x-th-mpdf width="80px" align="center">Amount</x-th-mpdf>
                <x-th-mpdf>Stockout Type</x-th-mpdf>
                <x-th-mpdf width="300px" align="center">Remark</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['stockouts'] as $index => $stockout)
                <tr
                    class="divide-x bg-white text-gray-900">
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $stockout->id }}</x-td-mpdf>
                    <x-td-mpdf>{{ $stockout->stock_out_date }}</x-td-mpdf>
                    <x-td-mpdf>{{ $stockout->item->item_name }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $stockout->qty }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($stockout->price, 0, '.', ',') }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($stockout->price * $stockout->qty, 0, '.', ',') }}
                    </x-td-mpdf>
                    <x-td-mpdf>{{ $stockout->stockOutType->stockout_type_name }}</x-td-mpdf>
                    <x-td-mpdf>{{ $stockout->remark }}</x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>

    <x-mpdf-page-footer />
</body>

</html>
