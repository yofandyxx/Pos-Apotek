@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4">
    <h1 class="h2 fw-bold text-primary"><i class="fas fa-cart-plus me-2"></i>Transaksi Penjualan</h1>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        @foreach($errors->all() as $error)
            <i class="fas fa-exclamation-circle me-2"></i>{{ $error }}<br>
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Obat</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="cartTable">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th>Harga</th>
                                <th width="150">Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartItems">
                            <!-- Items will be added here dynamically -->
                        </tbody>
                    </table>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <select class="form-select" id="obatSelect">
                            <option value="">Pilih Obat...</option>
                            @foreach($obats as $obat)
                                <option value="{{ $obat->id }}" 
                                        data-nama="{{ $obat->nama_obat }}" 
                                        data-harga="{{ $obat->harga_jual }}"
                                        data-stok="{{ $obat->stok }}">
                                    {{ $obat->nama_obat }} - Rp {{ number_format($obat->harga_jual, 0, ',', '.') }} (Stok: {{ $obat->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control" id="quantity" placeholder="Jumlah" min="1" value="1">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary w-100" onclick="addToCart()">
                            <i class="fas fa-plus me-2"></i>Tambah
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Total Pembayaran</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('penjualan.store') }}" method="POST" id="transactionForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Total Harga</label>
                        <input type="text" class="form-control bg-light" id="totalHarga" value="Rp 0" readonly>
                        <input type="hidden" name="total_harga" id="totalHargaHidden" value="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="bayar" class="form-label">Bayar</label>
                        <input type="number" class="form-control" id="bayar" name="bayar" required min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" class="form-control bg-light" id="kembalian" value="Rp 0" readonly>
                    </div>
                    
                    <div id="itemsContainer">
                        <!-- Hidden inputs for items will be added here -->
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 py-2" id="submitBtn" disabled>
                        <i class="fas fa-check me-2"></i>Proses Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = [];

function addToCart() {
    const select = document.getElementById('obatSelect');
    const selectedOption = select.options[select.selectedIndex];
    const obatId = select.value;
    const quantity = parseInt(document.getElementById('quantity').value);
    
    if (!obatId || quantity < 1) {
        alert('Pilih obat dan masukkan jumlah yang valid!');
        return;
    }
    
    const stok = parseInt(selectedOption.getAttribute('data-stok'));
    if (quantity > stok) {
        alert(`Stok tidak mencukupi! Stok tersedia: ${stok}`);
        return;
    }
    
    const existingItem = cart.find(item => item.obat_id === obatId);
    if (existingItem) {
        existingItem.jumlah += quantity;
        if (existingItem.jumlah > stok) {
            alert(`Stok tidak mencukupi! Stok tersedia: ${stok}`);
            existingItem.jumlah -= quantity;
            return;
        }
        existingItem.subtotal = existingItem.jumlah * existingItem.harga_satuan;
    } else {
        cart.push({
            obat_id: obatId,
            nama_obat: selectedOption.getAttribute('data-nama'),
            harga_satuan: parseFloat(selectedOption.getAttribute('data-harga')),
            jumlah: quantity,
            subtotal: parseFloat(selectedOption.getAttribute('data-harga')) * quantity
        });
    }
    
    updateCartDisplay();
    select.value = '';
    document.getElementById('quantity').value = 1;
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const itemsContainer = document.getElementById('itemsContainer');
    const totalHarga = document.getElementById('totalHarga');
    const totalHargaHidden = document.getElementById('totalHargaHidden');
    const kembalian = document.getElementById('kembalian');
    const submitBtn = document.getElementById('submitBtn');
    
    cartItems.innerHTML = '';
    itemsContainer.innerHTML = '';
    
    let total = 0;
    
    cart.forEach((item, index) => {
        total += item.subtotal;
        
        // Add to cart table
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.nama_obat}</td>
            <td>Rp ${item.harga_satuan.toLocaleString('id-ID')}</td>
            <td>
                <input type="number" class="form-control form-control-sm" 
                       value="${item.jumlah}" min="1" 
                       onchange="updateQuantity(${index}, this.value)">
            </td>
            <td>Rp ${item.subtotal.toLocaleString('id-ID')}</td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" 
                        onclick="removeFromCart(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        cartItems.appendChild(row);
        
        // Add hidden inputs for form submission
        itemsContainer.innerHTML += `
            <input type="hidden" name="items[${index}][obat_id]" value="${item.obat_id}">
            <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">
        `;
    });
    
    totalHarga.value = `Rp ${total.toLocaleString('id-ID')}`;
    totalHargaHidden.value = total;
    
    // Update kembalian
    const bayar = parseFloat(document.getElementById('bayar').value) || 0;
    updateKembalian(total, bayar);
    
    // Enable/disable submit button
    submitBtn.disabled = cart.length === 0;
}

function updateQuantity(index, newQuantity) {
    newQuantity = parseInt(newQuantity);
    if (newQuantity < 1) return;
    
    const item = cart[index];
    const select = document.getElementById('obatSelect');
    const options = select.options;
    let stok = 0;
    
    for (let i = 0; i < options.length; i++) {
        if (options[i].value == item.obat_id) {
            stok = parseInt(options[i].getAttribute('data-stok'));
            break;
        }
    }
    
    if (newQuantity > stok) {
        alert(`Stok tidak mencukupi! Stok tersedia: ${stok}`);
        document.querySelector(`#cartItems tr:nth-child(${index + 1}) input`).value = item.jumlah;
        return;
    }
    
    item.jumlah = newQuantity;
    item.subtotal = item.jumlah * item.harga_satuan;
    updateCartDisplay();
}

function updateKembalian(total, bayar) {
    const kembalian = document.getElementById('kembalian');
    const kembalianValue = bayar - total;
    
    if (kembalianValue >= 0) {
        kembalian.value = `Rp ${kembalianValue.toLocaleString('id-ID')}`;
        kembalian.classList.remove('bg-danger', 'text-white');
        kembalian.classList.add('bg-light');
    } else {
        kembalian.value = `Rp ${Math.abs(kembalianValue).toLocaleString('id-ID')} (Kurang)`;
        kembalian.classList.remove('bg-light');
        kembalian.classList.add('bg-danger', 'text-white');
    }
}

document.getElementById('bayar').addEventListener('input', function() {
    const total = parseFloat(document.getElementById('totalHargaHidden').value) || 0;
    const bayar = parseFloat(this.value) || 0;
    updateKembalian(total, bayar);
});

// Initialize
updateCartDisplay();
</script>
@endpush