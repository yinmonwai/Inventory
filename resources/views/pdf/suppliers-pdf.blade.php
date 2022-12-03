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
        <p>Suppliers</p>
    </div>

    <div class="text-xs mb-5">
        Date: {{ $date }}
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf align="left">Sr. No</x-th-mpdf>
                <x-th-mpdf align="left">Supplier</x-th-mpdf>
                <x-th-mpdf align="left">Phone No.</x-th-mpdf>
                <x-th-mpdf align="left">Email</x-th-mpdf>
                <x-th-mpdf align="left">Address</x-th-mpdf>
                <x-th-mpdf align="right">Credit Day</x-th-mpdf>
                <x-th-mpdf align="right">Credit Limit</x-th-mpdf>
                <x-th-mpdf align="right">Credit Amount</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['suppliers'] as $index => $supplier)
                <tr>
                    <x-td-mpdf align="left">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $supplier->supplier_name }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $supplier->phone }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $supplier->email }}</x-td-mpdf>
                    <x-td-mpdf align="left">{{ $supplier->address }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ $supplier->credit_day }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($supplier->credit_amt) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($supplier->current_credit_amt) }}</x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
