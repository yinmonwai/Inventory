<table>
    <thead>
        <tr height="50px" align="center" style="font-weight: bold; text-align: center;">
            <th colspan="7">
                {{ config('app.name') }} {{ config('app.address') }}
            </th>
        </tr>
        <tr height="40px" align="center" style="font-weight: bold;">
            <th colspan="7">
                Users
            </th>
        </tr>
        <tr height="30px">
            <th colspan="2">
                Date: {{ $date }}
            </th>
        </tr>
        <tr height="30px"></tr>

        <tr height="30px">
            <th>Sr. No</th>
            <th>User Code</th>
            <th>Name</th>
            <th>Role</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['users'] as $index => $user)
            <tr height="30px">
                <td>{{ $index + 1 }}</td>
                <td>{{ strtoupper($user->user_code) }}</td>
                <td>{{ ucwords($user->name) }}</td>
                <td>{{ $user->roleName() }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
