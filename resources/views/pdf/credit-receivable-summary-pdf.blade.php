<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Receivable Summary</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Receivable Summary</p>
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
                <x-th-mpdf>Customer</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Opening</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Credit Sales</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Payment</x-th-mpdf>
                <x-th-mpdf align="center" width="150px">Closing</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['receivables'] as $index => $receivable)
                <tr>
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf>{{ $receivable['customer_name'] }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($receivable['opening']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($receivable['credit_sales']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($receivable['payments']) }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($receivable['closing']) }}</x-td-mpdf>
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
