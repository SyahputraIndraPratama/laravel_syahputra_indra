@extends('layouts.app')

@section('content')
    @include('sweetalert::alert')
    <div class="container-fluid">
        <h2 class="mb-4">Daftar Rumah Sakit</h2>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card Body -->
                    <div class="card-body">
                        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahRS">
                            + Tambah Rumah Sakit
                        </button>

                        <!-- Table Responsive -->
                        <div class="table-responsive">
                            <table id="example2" class="table table-bordered table-hover align-middle">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Rumah Sakit</th>
                                        <th>Alamat</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $index => $rs)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $rs->nama_rumah_sakit }}</td>
                                            <td>{{ $rs->alamat }}</td>
                                            <td>{{ $rs->email }}</td>
                                            <td style="white-space: nowrap;">{{ $rs->telepon }}</td>
                                            <td>
                                                <div class="d-grid gap-2 d-md-flex">
                                                    <!-- Tombol Edit -->
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $rs->id }}">
                                                        Edit
                                                    </button>

                                                    <button class="btn btn-danger btn-sm" type="button"
                                                        onclick="hapusRumahSakit({{ $rs->id }})">
                                                        Hapus
                                                    </button>

                                                    <form id="delete-form-{{ $rs->id }}"
                                                        action="{{ route('rumah-sakit.destroy', $rs->id) }}" method="POST"
                                                        style="display:none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Rumah Sakit -->
    <div class="modal fade" id="modalTambahRS" tabindex="-1" aria-labelledby="modalTambahRSLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <form method="POST" action="{{ route('rumah-sakit.tambah') }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahRSLabel">Tambah Rumah Sakit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Rumah Sakit</label>
                            <input type="text" name="nama_rumah_sakit" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Telepon</label>
                            <input type="text" name="telepon" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Rumah Sakit -->
    @foreach ($data as $rs)
        <div class="modal fade" id="editModal{{ $rs->id }}" tabindex="-1"
            aria-labelledby="editModalLabel{{ $rs->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <form method="POST" action="{{ route('rumah-sakit.update', $rs->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $rs->id }}">Edit Rumah Sakit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Nama Rumah Sakit</label>
                                <input type="text" name="nama_rumah_sakit" class="form-control"
                                    value="{{ $rs->nama_rumah_sakit }}" required>
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required>{{ $rs->alamat }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $rs->email }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Telepon</label>
                                <input type="text" name="telepon" class="form-control" value="{{ $rs->telepon }}"
                                    required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function hapusRumahSakit(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data rumah sakit ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
