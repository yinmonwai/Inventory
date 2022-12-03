<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">

    <title>Users</title>

    <link rel="stylesheet" href="{{ asset('css/mpdf.css') }}">

</head>

<body class="text-gray-700" style="background: white">
    <x-header-mpdf appName="{{ config('app.name') }}" appAddress="{{ config('app.address') }}" />

    <div class="text-center mt-8">
        <p>Users</p>
    </div>

    <div class="text-xs mb-5">
        Date: {{ $date }}
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse">
        <thead>
            <x-tr-mpdf-bg-primary>
                <x-th-mpdf width="80px">Sr. No</x-th-mpdf>
                <x-th-mpdf width="90px">User Code</x-th-mpdf>
                <x-th-mpdf>Name</x-th-mpdf>
                <x-th-mpdf>Role</x-th-mpdf>
                <x-th-mpdf>Username</x-th-mpdf>
                <x-th-mpdf>Email</x-th-mpdf>
                <x-th-mpdf>Phone</x-th-mpdf>
            </x-tr-mpdf-bg-primary>
        </thead>
        <tbody class="bg-white text-xs">
            @foreach ($data['users'] as $index => $user)
                <tr>
                    <x-td-mpdf align="center">{{ $index + 1 }}</x-td-mpdf>
                    <x-td-mpdf align="center">{{ strtoupper($user->user_code) }}</x-td-mpdf>
                    <x-td-mpdf>{{ ucwords($user->name) }}</x-td-mpdf>
                    <x-td-mpdf>{{ $user->roleName() }}</x-td-mpdf>
                    <x-td-mpdf>{{ $user->username }}</x-td-mpdf>
                    <x-td-mpdf>{{ $user->email }}</x-td-mpdf>
                    <x-td-mpdf>{{ $user->phone }}</x-td-mpdf>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-mpdf-page-footer />
</body>

</html>
