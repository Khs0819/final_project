@extends('dashboard.layout.app')

@section('title', 'Admins | ' . env('APP_NAME'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">All Admins</h1>
    </div>

    <div class="container my-3">
        @if (session('msg'))
            <div class="alert alert-{{ session('type') ?? 'success' }} alert-dismissible fade show" role="alert">
                {{ session('msg') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr class="bg-dark text-white">
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $admin)
                        <tr>
                            <td>{{ $admin->id }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td><span class="badge badge-success">Admin</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    onclick="demoteAdmin({{ $admin->id }}, '{{ $admin->name }}')">
                                    <i class="fas fa-user-minus"></i> Demote to Customer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No Admins Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $admins->links() }}
        </div>
    </div>
@endsection

@section('js')
    <script>
        function demoteAdmin(id, name) {
            if (!confirm('Are you sure you want to demote "' + name + '" to Customer?')) return;

            fetch('{{ url('dashboard/admins') }}/' + id + '/role', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        role: 'customer'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(() => alert('Something went wrong'));
        }
    </script>
@endsection
