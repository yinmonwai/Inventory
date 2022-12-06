<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Purchase Credit Settle</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>
            Purchase Credit Settle {{ isset($data['filter']) ? '( Supplier: ' . $data['filter'] . ' )' : '' }}
        </p>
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
                <x-th-mpdf width="120px">Date</x-th-mpdf>
                <x-th-mpdf width="300px">Supplier</x-th-mpdf>
                <x-th-mpdf align="center" width="120px">Payment</x-th-mpdf>
                <x-th-mpdf width="300px">Remark</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['pcss'] as $index => $pcs)
                <tr>
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf>{{ $pcs->payment_date }}</x-td-mpdf>
                    <x-td-mpdf>{{ $pcs->supplier->supplier_name }}</x-td-mpdf>
                    <x-td-mpdf align="right">{{ number_format($pcs->amount) }}</x-td-mpdf>
                    <x-td-mpdf>{{ $pcs->remark }}</x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
