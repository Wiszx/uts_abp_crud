<div class="modal fade" id="modalEditBarang{{ $item['id_barang'] }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $item['id_barang'] }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-custom">
            <form method="POST" action="{{ route('barang.update', $item['id_barang']) }}" class="update-form">
                @csrf
                @method('PUT')
                <div class="modal-header modal-header-custom justify-content-center">
                    <h5 class="modal-title">
                        <i class="fa fa-edit me-2"></i><strong>Edit Barang</strong>
                    </h5>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body modal-body-custom">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control form-control-custom" value="{{ $item['nama_barang'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">Rp</span>
                            <input type="text" name="harga" class="form-control form-control-custom" value="{{ number_format($item['harga'], 0, ',', '.') }}" required oninput="formatRupiah(this)" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="text" name="stok" class="form-control form-control-custom" value="{{ number_format($item['stok'], 0, ',', '.') }}" required oninput="formatRupiah(this)" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama File Gambar</label>
                        <input type="text" name="gambar" class="form-control form-control-custom" value="{{ $item['gambar'] }}">
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="submit" class="btn btn-success btn-save">
                        <i class="fa fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
