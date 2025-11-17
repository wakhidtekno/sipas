<table class="table table-bordered">
    <tr>
        <td class="text-center">
            @if ($item->foto == url('storage'))
            <img src="{{asset('assets/dist/img/user.svg') }}" class="rounded-circle elevation-2" alt="User Image" width="200px" height="200px">
            @else
            <img src="{{url($item->foto)}}" class="rounded-circle elevation-2" alt="User Image" width="200px" height="200px">
            @endif
        </td>
        <td>
            <table style="width: 100%">
                <tr>
                    <th>Nama</th>
                    <td>{{ $item->nama }}</td>
                </tr>
                <tr>
                    <th>Username</th>
                    <td>{{ $item->username }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>{{ $item->role }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success">
                        @elseif ($item->status == 'inactive')
                            <span class="badge badge-warning">
                        @else
                            <span class="badge badge-danger">
                        @endif
                        {{ $item->status }} </span>
                    </td>
                </tr>
                <tr>
                    <th>Created_at</th>
                    <td>{{ $item->created_at}}</td>
                </tr>
                <tr>
                    <th>Deleted_at</th>
                    <td>{{ $item->deleted_at == '01-01-1970 07:00:00' ? '-' : $item->deleted_at}}</td>
                </tr>
            </table>
        </td>

    </tr>

</table>
