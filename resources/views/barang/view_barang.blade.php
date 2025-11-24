@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <!-- Untuk Memperlihatkan Pesan Error -->
    <!-- @if(isset($errorMsg) && $errorMsg)
    <div class="alert alert-danger">
        {{ $errorMsg }}
    </div>
    @endif -->

    <div class="header">
        <h2>📦 Daftar Barang</h2>
    </div>

    <!-- Tombol Tambah Barang -->
    <button class="btn btn-light mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahBarang"> <i class="fa fa-plus-circle"></i> Tambah Barang</button>

    <!-- Modal Tambah Barang -->
    @include('barang.modal.modal_tambah')

    <div class="table-wrapper">
        <table id="barangTable" class="display">
            <thead>
                <tr>
                    <th style="text-align:center;">No</th>
                    <th style="text-align:center;">Nama Barang</th>
                    <th style="text-align:center;">Harga</th>
                    <th style="text-align:center;">Stok</th>
                    <th style="text-align:center;">Gambar</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data barang -->
                @foreach($barang as $item)
                <tr>
                    <td style="text-align:center;">{{ $loop->iteration }}</td>
                    <td style="text-align:left;">{{ $item['nama_barang'] }}</td>
                    <td style="text-align:right;">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td style="text-align:center;">{{ number_format($item['stok'], 0, ',', '.') }}</td>
                    <td style="text-align: center;">
                        <a href="http://jayarana.my.id/img/{{ $item['gambar'] ?? 'default.jpg' }}" target="_blank" rel="noopener noreferrer">
                            <img src="http://jayarana.my.id/img/{{ $item['gambar'] ?? 'default.jpg' }}" width="150" style="display: block; margin: auto; cursor: pointer;" alt="Gambar {{ $item['nama_barang'] }}">
                        </a>
                    </td>

                    <td style="text-align:center;">
                        <!-- Tombol Detail/Edit/Hapus -->
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetailBarang{{ $item['id_barang'] }}"> <i class="fa fa-info-circle"></i></button>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $item['id_barang'] }}"><i class="fa fa-edit"></i></button>
                        <form method="POST" action="{{ route('barang.destroy', $item['id_barang']) }}" style="display:inline;" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Detail dan Edit tiap barang -->
    @foreach($barang as $item)
    @include('barang.modal.modal_detail', ['item' => $item])
    @include('barang.modal.modal_edit', ['item' => $item])
    @endforeach

</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            // timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: "{{ session('error') }}",
            // timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK'
        });
    });
</script>
@endif
<script>
    document.querySelectorAll('form.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('form.update-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // tunda submit
            Swal.fire({
                title: 'Yakin ingin mengupdate data ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, update',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@endsection