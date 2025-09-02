@extends('layouts.app')

@section('content')
    @include('sweetalert::alert')
    <div class="container-fluid">
        <h2 class="mb-4">Daftar Pasien</h2>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card Body -->
                    <div class="card-body">
                        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahPasien">
                            + Tambah Pasien
                        </button>

                        <!-- Table Responsive -->
                        <div class="table-responsive">
                            <table id="example2" class="table table-bordered table-hover align-middle">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pasien</th>
                                        <th>Alamat</th>
                                        <th>No Telepon</th>
                                        <th>Rumah Sakit</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pasiens as $index => $p)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $p->nama_pasien }}</td>
                                            <td>{{ $p->alamat }}</td>
                                            <td style="white-space: nowrap;">{{ $p->no_telpon }}</td>
                                            <td>{{ $p->rumahSakit->nama_rumah_sakit }}</td>
                                            <td>
                                                <div class="d-grid gap-2 d-md-flex">
                                                    <!-- Tombol Edit -->
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $p->id }}">
                                                        Edit
                                                    </button>

                                                    <button class="btn btn-danger btn-sm" type="button"
                                                        onclick="hapusPasien({{ $p->id }})">
                                                        Hapus
                                                    </button>

                                                    <form id="delete-form-{{ $p->id }}"
                                                        action="{{ route('pasien.destroy', $p->id) }}" method="POST"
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

    <!-- Modal Tambah Pasien -->
    <div class="modal fade" id="modalTambahPasien" tabindex="-1" aria-labelledby="modalTambahPasienLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <form method="POST" action="{{ route('pasien.tambah') }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahPasienLabel">Tambah Pasien</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Pasien</label>
                            <input type="text" name="nama_pasien" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>No Telepon</label>
                            <input type="text" name="no_telpon" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Rumah Sakit</label>
                            <select name="rumah_sakit_id" class="form-control" required>
                                <option value="">-- Pilih Rumah Sakit --</option>
                                @foreach ($rumahSakit as $rs)
                                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                                @endforeach
                            </select>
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

    <!-- Modal Edit Pasien -->
    @foreach ($pasiens as $p)
        <div class="modal fade" id="editModal{{ $p->id }}" tabindex="-1"
            aria-labelledby="editModalLabel{{ $p->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <form method="POST" action="{{ route('pasien.update', $p->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $p->id }}">Edit Pasien</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Nama Pasien</label>
                                <input type="text" name="nama_pasien" class="form-control" value="{{ $p->nama_pasien }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required>{{ $p->alamat }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>No Telepon</label>
                                <input type="text" name="no_telpon" class="form-control" value="{{ $p->no_telpon }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Rumah Sakit</label>
                                <select name="rumah_sakit_id" class="form-control" required>
                                    <option value="">-- Pilih Rumah Sakit --</option>
                                    @foreach ($rumahSakit as $rs)
                                        <option value="{{ $rs->id }}"
                                            {{ $p->rumah_sakit_id == $rs->id ? 'selected' : '' }}>
                                            {{ $rs->nama_rumah_sakit }}
                                        </option>
                                    @endforeach
                                </select>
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
        function hapusPasien(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data pasien ini akan dihapus secara permanen!",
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
