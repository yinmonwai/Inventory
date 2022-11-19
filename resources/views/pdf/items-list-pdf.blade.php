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
        <p>Items - {{ $data['list_type'] }}</p>
    </div>

    <div class="text-xs mb-5">
        Date: {{ $date }}
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf align="left">Sr. No</x-th-mpdf>
                <x-th-mpdf align="left">Item Code</x-th-mpdf>
                <x-th-mpdf align="left">Item</x-th-mpdf>
                <x-th-mpdf align="right">Unit</x-th-mpdf>
                <x-th-mpdf align="right">Sales Price</x-th-mpdf>
                <x-th-mpdf align="right">Reorder</x-th-mpdf>
                <x-th-mpdf align="right">Qty</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['items'] as $index => $item)
                <tr>
                    <x-td-mpdf align="left">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $item->item_code }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $item->item_name }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ $item->unit }}</x-td-mpdf>
                    <x-td-mpdf align="right">
                        {{ number_format($item->sales_price, 0, '.', ',') }}
                    </x-td-mpdf>
                    <x-td-mpdf align="right">{{ $item->reorder }}</x-td-mpdf>
                    <x-td-mpdf align="right">
                        {{ $item->current_qty }}
                    </x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
