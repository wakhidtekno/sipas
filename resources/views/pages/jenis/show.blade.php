<table class="table table-bordered">

                <tr>
                    <th>Kode</th>
                    <td>{{ $item->kode }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $item->nama }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $item->keterangan }}</td>
                </tr>
                    <th>Created_at</th>
                    <td>{{ $item->created_at}}</td>
                </tr>
                @if (Auth::user()->role === 'superadmin')
                <tr>
                    <th>Deleted_at</th>
                    <td>{{ $item->deleted_at == '01-01-1970 07:00:00' ? '-' : $item->deleted_at}}</td>
                </tr>
                @endif


</table>
