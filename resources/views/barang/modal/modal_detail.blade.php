<div class="modal fade" id="modalDetailBarang{{ $item['id_barang'] }}" tabindex="-1" aria-labelledby="modalDetailLabel{{ $item['id_barang'] }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-custom">
            <div class="modal-header modal-header-custom justify-content-center">
                <h5 class="modal-title">
                    <i class="fa fa-info-circle me-2"></i><strong>Detail Barang</strong>
                </h5>
                <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body modal-body-custom">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control form-control-custom" value="{{ $item['nama_barang'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">Rp</span>
                        <input type="text" class="form-control form-control-custom" value="{{ number_format($item['harga'], 0, ',', '.') }}" readonly />
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Stok</label>
                    <input type="text" name="stok" class="form-control form-control-custom" value="{{ number_format($item['stok'], 0, ',', '.') }}" readonly oninput="formatRupiah(this)" />
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama File Gambar</label>
                    <input type="text" name="gambar" class="form-control form-control-custom" value="{{ $item['gambar'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Gambar</label><br>
                    <a href="http://jayarana.my.id/img/{{ $item['gambar'] ?? 'default.jpg' }}" target="_blank" rel="noopener noreferrer" title="Klik untuk melihat gambar besar">
                        <img src="http://jayarana.my.id/img/{{ $item['gambar'] ?? 'default.jpg' }}" width="150" class="rounded shadow-sm" alt="Gambar Barang" style="cursor: pointer;">
                    </a>
                </div>
                <div class="text-center mt-3">
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $item['id_barang'] }}">
                        <i class="fa fa-edit me-1"></i> Edit Barang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>