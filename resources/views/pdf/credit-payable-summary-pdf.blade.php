<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Payables Summary</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Payables Summary</p>
    </div>

    <div class="mb-5">
        <div style="float: left; width: 40%;" class="text-xs">
            <div>
                From: {{ $data['fromDate'] }}
            </div>
            <div>
                To: {{ $data['toDate'] }}
            </div>
        </div>
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf width="80px">Sr. No</x-th-mpdf>
                <x-th-mpdf>Supplier</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Opening</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Credit Purchases</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Payment</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Closing</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['payables'] as $index => $payable)
                <tr>
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf>{{ $payable['supplier_name'] }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($payable['opening']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($payable['credit_purchases']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($payable['payment']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($payable['closing']) }}</x-td-mpdf>
                </tr>
            @endforeach
            <tr>
                <x-td-mpdf align="right" colspan="5">Total</x-td-mpdf>
                <x-td-mpdf align="right">{{ number_format($data['total']) }}</x-td-mpdf>
            </tr>
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
