<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Purchases List</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Purchases List</p>
    </div>

    <div class="mb-5">
        <div style="float: left; width: 40%;" class="text-xs">
            <div>
                Date From: {{ $data['date_from'] }}
            </div>
            <div>
                Date To: {{ $data['date_to'] }}
            </div>
        </div>
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf width="80px">Sr. No</x-th-mpdf>
                <x-th-mpdf width="90px">Invoice No</x-th-mpdf>
                <x-th-mpdf width="80px">Date</x-th-mpdf>
                <x-th-mpdf>Supplier</x-th-mpdf>
                <x-th-mpdf width="90px" align="center">Due Date</x-th-mpdf>
                <x-th-mpdf align="center" width="80px">Payment</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Discount</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Total</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['purchases'] as $index => $purchase)
                <tr>
                    <x-td-mpdf>{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf>{{ $purchase->invoice_no }}</x-td-mpdf>
                    <x-td-mpdf>{{ $purchase->purchase_date }}</x-td-mpdf>
                    <x-td-mpdf>{{ $purchase->supplier?->supplier_name }}</x-td-mpdf>
                    <x-td-mpdf>{{ $purchase->due_date }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ $purchase->paymentType->payment_type_name }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($purchase->discount_amount) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($purchase->total) }}</x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
