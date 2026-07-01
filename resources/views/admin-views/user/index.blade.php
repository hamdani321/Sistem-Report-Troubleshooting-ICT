@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Data Users</h3>
            </div>

            <div class="card-body">

                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('error-message'))
                    <div class="alert alert-danger">
                        {{ session('error-message') }}
                    </div>
                @endif

                <a href="{{ url('/admin/users/tambah') }}" class="btn btn-sm btn-primary mb-3">Tambah User</a>

                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp

                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->role }}</td>
                                <td>
                                    <span
                                        class="badge @if ($user->status == 'Logout') bg-secondary @endif @if ($user->status == 'Login') bg-success @endif">{{ $user->status }}</span>
                                </td>
                                <td>

                                    <button onclick='HapusUser({{ json_encode($user) }})'
                                        class="btn btn-sm btn-danger">Hapus</button>

                                </td>
                            </tr>
                            {{-- @if ($user->role_id == 2)
                                <tr>
                                    <td>{{ $nomor++ }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span
                                            class="badge @if ($user->status == 'Logout') bg-secondary @endif @if ($user->status == 'Login') bg-success @endif">{{ $user->status }}</span>
                                    </td>
                                    <td>

                                        <button onclick='HapusUser({{ json_encode($user) }})'
                                            class="btn btn-sm btn-danger">Hapus</button>

                                    </td>
                                </tr>
                            @endif --}}
                        @endforeach

                    </tbody>
                </table>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    @push('script')
        <script>
            function HapusUser(user) {

                Swal.fire({
                    title: `Hapus ${user.username}`,
                    showCancelButton: true,
                    confirmButtonText: "Hapus",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "delete",
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            url: `{{ url('/admin/users/hapus') }}`,
                            data: {
                                id: user.id
                            },
                            dataType: "json",
                            success: function(response) {
                                console.log(response);

                                if (response.status == 200) {
                                    Swal.fire({
                                        title: response.message,
                                        icon: "success",
                                    });
                                } else {
                                    Swal.fire({
                                        title: response.message,
                                        icon: "error",
                                    });
                                }


                            },
                            error: function(error) {
                                Swal.fire({
                                    title: error.responseJSON.message,
                                    icon: "error",
                                });
                            }
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection
