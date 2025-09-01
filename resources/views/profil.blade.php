@extends('layouts.app') {{-- Sesuaikan dengan layout kamu --}}

@section('content')
<div class="container mt-4">
    <h2>Kelola Pengguna</h2>
    <hr>

    <!-- Tombol Tambah -->
    <div class="mb-3">
        <a href="#" class="btn btn-success">+ Tambah Pengguna</a>
    </div>

    <!-- Form Pencarian -->
    <form action="{{ route('user.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <!-- Filter Role -->
    <div class="mb-3">
        <select name="role" id="roleFilter" class="form-select" onchange="filterByRole()">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="peserta" {{ request('role') == 'peserta' ? 'selected' : '' }}>Peserta</option>
        </select>
    </div>

    <!-- Tabel Pengguna -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Unit</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'primary' : ($user->role === 'peserta' ? 'success' : 'warning') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->unit ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $user->status === 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <a href="#" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pengguna ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $users->links() }}
    </div>
</div>

<script>
    function filterByRole() {
        const role = document.getElementById('roleFilter').value;
        let url = "{{ route('user.index') }}";

        if (role) {
            url += "?role=" + role;
        }

        window.location.href = url;
    }
</script>
@endsection