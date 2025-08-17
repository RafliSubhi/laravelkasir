@extends('layout')

@section('title', 'Transaksi')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Transaksi Baru</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST" onsubmit="return submitForm()">
        @csrf

        <div class="mb-3">
            <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
            <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="jenis_produk" class="form-label">Jumlah Jenis Produk Dibeli</label>
            <input type="number" id="jenis_produk" class="form-control" min="1" onchange="generateProdukInputs()" required>
        </div>

        <div id="produkContainer"></div>

        <div class="mb-3">
            <label for="totalHarga" class="form-label">Total Harga</label>
            <input type="text" id="totalHargaDisplay" class="form-control" readonly>
            <input type="hidden" id="totalHarga" name="total" value="0">
        </div>

        <button type="submit" class="btn btn-primary">Konfirmasi Pembelian</button>
    </form>
</div>

<!-- Modal Cari Produk -->
<div class="modal fade" id="modalCariProduk" tabindex="-1" aria-labelledby="modalCariProdukLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCariProdukLabel">Cari Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="input-cari" class="form-control mb-3" placeholder="Ketik nama produk...">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Pilih</th>
                </tr>
            </thead>
            <tbody id="hasil-pencarian"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
    const produks = @json($produks);
    let currentIndexForModal = null;

    function generateProdukInputs() {
        const jumlah = parseInt(document.getElementById('jenis_produk').value);
        const produkContainer = document.getElementById('produkContainer');
        produkContainer.innerHTML = '';

        if(isNaN(jumlah) || jumlah < 1) return;

        for (let i = 0; i < jumlah; i++) {
            let div = document.createElement('div');
            div.classList.add('mb-3');
            div.innerHTML = `
                <label>Pilih Produk ${i + 1}</label>
                <div class="d-flex gap-2">
                    <select name="produk[${i}][id]" class="form-select produk-select" data-index="${i}" onchange="updateStokDanHarga(${i})" required>
                        <option value="">-- Pilih Produk --</option>
                        ${produks.map(p => `<option value="${p.id}" data-harga="${p.harga}" data-stok="${p.stok}">${p.nama}</option>`).join('')}
                    </select>
                    <button type="button" class="btn btn-outline-primary" onclick="bukaModal(${i})"><i class="fas fa-search"></i></button>
                </div>

                <label>Jumlah Beli</label>
                <input type="number" name="produk[${i}][jumlah]" id="jumlah_${i}" class="form-control" min="1" onchange="updateTotalHarga()" required>

                <small class="text-muted" id="stok_info_${i}">Stok: -</small>
                <br><br>
            `;
            produkContainer.appendChild(div);
        }
        updateTotalHarga();
    }

    function bukaModal(index) {
        currentIndexForModal = index;
        document.getElementById('input-cari').value = '';
        document.getElementById('hasil-pencarian').innerHTML = '';
        const modal = new bootstrap.Modal(document.getElementById('modalCariProduk'));
        modal.show();
    }

    document.getElementById('input-cari').addEventListener('keyup', function () {
    const keyword = this.value.trim();
    const tbody = document.getElementById('hasil-pencarian');

    if(keyword.length < 2) {
        tbody.innerHTML = '<tr><td colspan="3">Ketik minimal 2 karakter</td></tr>';
        return;
    }

    fetch(`{{ url('/produk/cari') }}?q=${encodeURIComponent(keyword)}`)
        .then(res => {
            if (!res.ok) throw new Error('Gagal memuat data produk.');
            return res.json();
        })
        .then(data => {
            tbody.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3">Produk tidak ditemukan</td></tr>';
                return;
            }

            data.forEach(produk => {
                const harga = parseInt(produk.harga) || 0;
                tbody.innerHTML += `
                    <tr>
                        <td>${produk.nama}</td>
                        <td>Rp${harga.toLocaleString('id-ID')}</td>
                        <td>
                            <button type="button" class="btn btn-success btn-sm"
                                onclick="pilihProdukDariModal(${produk.id}, '${produk.nama.replace(/'/g, "\\'")}', ${harga}, ${produk.stok})">
                                Pilih
                            </button>
                        </td>
                    </tr>`;
            });
        })
        .catch(err => {
            console.error(err);
            tbody.innerHTML = '<tr><td colspan="3">Terjadi kesalahan saat mencari produk.</td></tr>';
        });
});

    function pilihProdukDariModal(id, nama, harga, stok) {
        const select = document.querySelector(`select[data-index="${currentIndexForModal}"]`);
        if (!select) return;

        // Cek apakah produk sudah tersedia dalam dropdown
        let found = false;
        for (let i = 0; i < select.options.length; i++) {
            if (parseInt(select.options[i].value) === id) {
                select.selectedIndex = i;
                found = true;
                break;
            }
        }

        // Jika belum ditemukan, tambahkan option baru
        if (!found) {
            const newOption = document.createElement('option');
            newOption.value = id;
            newOption.textContent = nama;
            newOption.setAttribute('data-harga', harga);
            newOption.setAttribute('data-stok', stok);
            newOption.selected = true;
            select.appendChild(newOption);
        }

        document.getElementById(`stok_info_${currentIndexForModal}`).innerText = `Stok: ${stok}`;
        document.getElementById(`jumlah_${currentIndexForModal}`).value = 1;
        updateTotalHarga();
        bootstrap.Modal.getInstance(document.getElementById('modalCariProduk')).hide();
    }

    function updateStokDanHarga(index) {
        const select = document.querySelector(`select[data-index="${index}"]`);
        const selected = select.options[select.selectedIndex];
        const stok = selected ? selected.getAttribute('data-stok') : '-';
        document.getElementById(`stok_info_${index}`).innerText = `Stok: ${stok}`;
        updateTotalHarga();
    }

    function updateTotalHarga() {
        let total = 0;

        document.querySelectorAll('.produk-select').forEach((select, index) => {
            const selected = select.options[select.selectedIndex];
            if(!selected || !selected.value) return;

            const harga = selected.getAttribute('data-harga') ? parseFloat(selected.getAttribute('data-harga')) : 0;
            const jumlahInput = document.getElementById(`jumlah_${index}`);
            const jumlah = jumlahInput ? parseInt(jumlahInput.value) : 0;

            if (!isNaN(harga) && !isNaN(jumlah) && jumlah > 0) {
                total += harga * jumlah;
            }
        });

        document.getElementById('totalHargaDisplay').value = total.toLocaleString('id-ID', {style: 'currency', currency: 'IDR'});
        document.getElementById('totalHarga').value = total;
    }

    function submitForm() {
        let valid = true;
        document.querySelectorAll('.produk-select').forEach((select, index) => {
            const selected = select.options[select.selectedIndex];
            if(!selected || !selected.value) {
                alert(`Produk nomor ${index + 1} belum dipilih.`);
                valid = false;
                return false;
            }
            const stok = parseInt(selected.getAttribute('data-stok')) || 0;
            const jumlahInput = document.getElementById(`jumlah_${index}`);
            const jumlah = jumlahInput ? parseInt(jumlahInput.value) : 0;

            if(jumlah > stok) {
                alert(`Stok tidak cukup untuk produk nomor ${index + 1}. Stok tersedia: ${stok}`);
                valid = false;
                return false;
            }
            if(jumlah < 1) {
                alert(`Jumlah beli minimal 1 untuk produk nomor ${index + 1}.`);
                valid = false;
                return false;
            }
        });
        return valid;
    }
</script>
@endsection
