@extends('layouts.app')
@section('title', 'POS Billing')
@section('page-title', 'POS Billing')

@push('styles')
<style>
.pos-wrap{display:grid;grid-template-columns:1fr 380px;gap:20px;height:calc(100vh - 130px);}
.pos-left{display:flex;flex-direction:column;gap:16px;overflow:hidden;}
.pos-right{background:#fff;border-radius:12px;border:1px solid #e5e5e5;display:flex;flex-direction:column;overflow:hidden;}
/* Category Tabs */
.cat-tabs{display:flex;gap:8px;flex-wrap:wrap;padding:16px;background:#fff;border-radius:12px;border:1px solid #e5e5e5;}
.cat-tab{padding:8px 18px;border-radius:8px;background:#f5f5f5;border:1.5px solid #e5e5e5;cursor:pointer;font-size:13px;font-weight:600;color:#555;transition:all 0.2s;}
.cat-tab.active,.cat-tab:hover{background:#000;color:#fff;border-color:#000;}
/* Products Grid */
.products-grid{flex:1;overflow-y:auto;background:#fff;border-radius:12px;border:1px solid #e5e5e5;padding:16px;}
.products-grid-inner{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;}
.product-btn{background:#f8f8f8;border:2px solid #e5e5e5;border-radius:10px;padding:16px 12px;cursor:pointer;text-align:center;transition:all 0.2s;position:relative;}
.product-btn:hover{border-color:#000;background:#fff;transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.product-btn .p-name{font-size:13px;font-weight:700;color:#000;margin-bottom:4px;}
.product-btn .p-price{font-size:14px;font-weight:800;color:#000;}
.product-btn .p-cat{font-size:11px;color:#aaa;margin-bottom:6px;}
/* Cart (Right Panel) */
.cart-header{padding:16px 20px;border-bottom:1px solid #e5e5e5;background:#000;color:#fff;}
.cart-header h4{font-size:16px;font-weight:700;margin:0;}
.cart-table-select{padding:12px 16px;border-bottom:1px solid #e5e5e5;}
.cart-table-select select{width:100%;padding:9px 12px;border:1.5px solid #e5e5e5;border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;}
.cart-items{flex:1;overflow-y:auto;padding:12px 16px;}
.cart-empty{text-align:center;padding:40px 20px;color:#aaa;}
.cart-empty i{font-size:40px;display:block;margin-bottom:12px;}
.cart-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #f5f5f5;}
.cart-item:last-child{border-bottom:none;}
.cart-item-name{flex:1;font-size:13px;font-weight:600;color:#000;}
.cart-item-qty{display:flex;align-items:center;gap:6px;}
.qty-btn{width:26px;height:26px;border-radius:6px;border:1.5px solid #ddd;background:#fff;cursor:pointer;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;transition:all 0.15s;}
.qty-btn:hover{background:#000;color:#fff;border-color:#000;}
.qty-input{width:32px;text-align:center;border:1.5px solid #ddd;border-radius:6px;padding:3px;font-size:13px;font-weight:700;}
.cart-item-price{font-size:13px;font-weight:700;color:#000;min-width:65px;text-align:right;}
.remove-btn{width:22px;height:22px;border-radius:4px;background:#ffe0e0;border:none;color:#dc3545;cursor:pointer;font-size:12px;display:flex;align-items:center;justify-content:center;}
.cart-footer{padding:16px;border-top:1px solid #e5e5e5;background:#f8f8f8;}
.total-row{display:flex;justify-content:space-between;align-items:center;padding:4px 0;font-size:14px;}
.total-row.grand{font-size:18px;font-weight:800;color:#000;padding:10px 0;border-top:2px solid #000;margin-top:6px;}
.payment-inputs{margin-top:12px;display:flex;flex-direction:column;gap:8px;}
.payment-inputs input{width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;font-weight:600;font-family:'Inter',sans-serif;}
.payment-inputs input:focus{outline:none;border-color:#000;}
.complete-btn{width:100%;padding:14px;background:#000;color:#fff;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.2s;font-family:'Inter',sans-serif;margin-top:10px;display:flex;align-items:center;justify-content:center;gap:8px;}
.complete-btn:hover{background:#222;}
.complete-btn:disabled{background:#888;cursor:not-allowed;}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:999;align-items:center;justify-content:center;}
.modal-overlay.show{display:flex;}
.modal-box{background:#fff;border-radius:16px;padding:40px;max-width:480px;width:90%;text-align:center;}
.modal-box h3{font-size:24px;font-weight:800;margin-bottom:8px;}
.modal-box p{color:#888;margin-bottom:24px;}
.modal-invoice{background:#f8f8f8;border-radius:10px;padding:16px;margin-bottom:20px;text-align:left;font-size:14px;}
.modal-actions{display:flex;gap:12px;justify-content:center;}
</style>
@endpush

@section('content')
<div class="pos-wrap">
    <!-- LEFT: Products -->
    <div class="pos-left">
        <!-- Category Tabs -->
        <div class="cat-tabs">
            <button class="cat-tab active" data-cat="all">All Items</button>
            @foreach($categories as $cat)
                <button class="cat-tab" data-cat="{{ $cat->id }}">{{ $cat->name }}</button>
            @endforeach
        </div>
        <!-- Products Grid -->
        <div class="products-grid">
            <div class="products-grid-inner" id="productsGrid">
                @foreach($categories as $cat)
                    @foreach($cat->products as $product)
                    <div class="product-btn" data-cat="{{ $cat->id }}" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}">
                        <div class="p-cat">{{ $cat->name }}</div>
                        <div class="p-name">{{ $product->name }}</div>
                        <div class="p-price">Rs {{ number_format($product->price) }}</div>
                    </div>
                    @endforeach
                @endforeach
            </div>
            @if($categories->sum(fn($c) => $c->products->count()) === 0)
            <div class="empty-state"><i class="fas fa-box-open"></i><p>No products added yet. <a href="{{ route('products.create') }}">Add Products</a></p></div>
            @endif
        </div>
    </div>

    <!-- RIGHT: Cart -->
    <div class="pos-right">
        <div class="cart-header">
            <h4><i class="fas fa-shopping-cart"></i> &nbsp;Order Summary</h4>
        </div>
        <div class="cart-table-select">
            <select id="tableSelect" style="width:100%;padding:9px 12px;border:1.5px solid #e5e5e5;border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;">
                <option value="">-- Select Table (Optional) --</option>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}">{{ $table->name }} ({{ ucfirst($table->status) }})</option>
                @endforeach
            </select>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="cart-empty" id="cartEmpty">
                <i class="fas fa-utensils"></i>
                <p>Click on items to add to order</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="total-row"><span style="color:#888;">Subtotal</span><span id="subtotalDisplay">Rs 0</span></div>
            <div class="total-row">
                <span style="color:#888;">Discount</span>
                <input type="number" id="discountInput" style="width:90px;padding:4px 8px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;text-align:right;" value="0" min="0" oninput="recalculate()">
            </div>
            <div class="total-row grand"><span>Total</span><span id="totalDisplay">Rs 0</span></div>
            <div class="payment-inputs">
                <input type="number" id="paidAmount" placeholder="Paid Amount (Rs)" oninput="calcChange()" min="0">
                <input type="text" id="changeAmount" placeholder="Change: Rs 0" readonly style="background:#f5f5f5;color:#888;">
                <select id="paymentMethod" style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;font-family:'Inter',sans-serif;">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="online">Online Transfer</option>
                </select>
            </div>
            <button class="complete-btn" id="completeBtn" disabled>
                <i class="fas fa-check-circle"></i> Complete Sale & Print
            </button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal-overlay" id="successModal">
    <div class="modal-box">
        <div style="font-size:56px;margin-bottom:16px;">&#9989;</div>
        <h3>Sale Complete!</h3>
        <p>Order has been placed successfully</p>
        <div class="modal-invoice" id="modalDetails"></div>
        <div class="modal-actions">
            <button id="receiptBtn" class="btn btn-dark" style="border:none;cursor:pointer;" onclick="printReceipt()" ><i class="fas fa-print"></i> Print Receipt</button>
            <button id="kotBtn" class="btn btn-outline" style="border:none;cursor:pointer;" onclick="printKOT()"><i class="fas fa-utensils"></i> Print KOT</button>
            <button id="newOrderBtn" class="btn" style="background:#000;color:#fff;border:none;cursor:pointer;"><i class="fas fa-plus"></i> New Order</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = [];
let total = 0;
let subtotal = 0;

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.product-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            addToCart(parseInt(this.dataset.id, 10), this.dataset.name, parseFloat(this.dataset.price));
        });
    });

    document.querySelectorAll('.cat-tab').forEach(btn => {
        btn.addEventListener('click', function() {
            filterCategory(this, this.dataset.cat);
        });
    });

    const completeBtn = document.getElementById('completeBtn');
    if (completeBtn) {
        completeBtn.addEventListener('click', completeSale);
    }

    document.getElementById('receiptBtn').addEventListener('click', function() {
        const receiptUrl = this.dataset.url;
        if (receiptUrl) window.open(receiptUrl, '_blank');
    });

    document.getElementById('kotBtn').addEventListener('click', function() {
        const kotUrl = this.dataset.url;
        if (kotUrl) window.open(kotUrl, '_blank');
    });

    document.getElementById('newOrderBtn').addEventListener('click', function() {
        window.location.href = '{{ route("pos.index") }}';
    });

    const cartItems = document.getElementById('cartItems');
    if (cartItems) {
        cartItems.addEventListener('click', function(event) {
            const plus = event.target.closest('.qty-btn');
            if (plus) {
                const idx = parseInt(plus.dataset.idx, 10);
                if (!Number.isNaN(idx)) changeQty(idx, plus.dataset.delta === '1' ? 1 : -1);
                return;
            }
            const remove = event.target.closest('.remove-btn');
            if (remove) {
                const idx = parseInt(remove.dataset.idx, 10);
                if (!Number.isNaN(idx)) removeItem(idx);
            }
        });
    }
});

function filterCategory(tab, catId) {
    document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.product-btn').forEach(p => {
        if (catId === 'all' || p.dataset.cat == catId) p.style.display = '';
        else p.style.display = 'none';
    });
}

function addToCart(id, name, price) {
    const existing = cart.find(i => i.id === id);
    if (existing) { existing.qty++; existing.subtotal = existing.qty * existing.price; }
    else { cart.push({ id, name, price, qty: 1, subtotal: price }); }
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="cart-empty" id="cartEmpty">
                <i class="fas fa-utensils"></i>
                <p>Click on items to add to order</p>
            </div>
        `;
        recalculate();
        document.getElementById('completeBtn').disabled = true;
        return;
    }
    
    let html = '';
    cart.forEach((item, idx) => {
        html += `<div class="cart-item">
            <div class="cart-item-name">${item.name}</div>
            <div class="cart-item-qty">
                <button class="qty-btn" data-idx="${idx}" data-delta="-1">-</button>
                <input type="number" class="qty-input" value="${item.qty}" min="1" onchange="setQty(${idx}, this.value)">
                <button class="qty-btn" data-idx="${idx}" data-delta="1">+</button>
            </div>
            <div class="cart-item-price">Rs ${(item.price * item.qty).toLocaleString()}</div>
            <button class="remove-btn" data-idx="${idx}"><i class="fas fa-times"></i></button>
        </div>`;
    });
    container.innerHTML = html;
    recalculate();
    document.getElementById('completeBtn').disabled = false;
}

function changeQty(idx, delta) {
    cart[idx].qty = Math.max(1, cart[idx].qty + delta);
    cart[idx].subtotal = cart[idx].qty * cart[idx].price;
    renderCart();
}
function setQty(idx, val) {
    cart[idx].qty = Math.max(1, parseInt(val) || 1);
    cart[idx].subtotal = cart[idx].qty * cart[idx].price;
    renderCart();
}
function removeItem(idx) { cart.splice(idx, 1); renderCart(); }

function recalculate() {
    subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    total = Math.max(0, subtotal - discount);
    document.getElementById('subtotalDisplay').textContent = 'Rs ' + subtotal.toLocaleString();
    document.getElementById('totalDisplay').textContent = 'Rs ' + total.toLocaleString();
    calcChange();
}

function calcChange() {
    const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
    const change = Math.max(0, paid - total);
    document.getElementById('changeAmount').value = 'Change: Rs ' + change.toLocaleString();
}

function completeSale() {
    if (cart.length === 0) return;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    if (paidAmount < total) { alert('Paid amount is less than total!'); return; }
    const btn = document.getElementById('completeBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    const data = {
        items: cart,
        table_id: document.getElementById('tableSelect').value || null,
        discount: document.getElementById('discountInput').value || 0,
        paid_amount: paidAmount,
        payment_method: document.getElementById('paymentMethod').value,
        _token: document.querySelector('meta[name="csrf-token"]').content
    };
    fetch('{{ route("pos.store") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': data._token},
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            document.getElementById('modalDetails').innerHTML = `
                <strong>Invoice:</strong> ${res.invoice_no}<br>
                <strong>Total:</strong> Rs ${total.toLocaleString()}<br>
                <strong>Paid:</strong> Rs ${paidAmount.toLocaleString()}<br>
                <strong>Change:</strong> Rs ${Math.max(0, paidAmount - total).toLocaleString()}
            `;
            document.getElementById('receiptBtn').dataset.url = '{{ url("pos/receipt") }}/' + res.order_id;
            document.getElementById('kotBtn').dataset.url = '{{ url("pos/kot") }}/' + res.order_id;
            document.getElementById('successModal').classList.add('show');
            window.open('{{ url("pos/receipt") }}/' + res.order_id, '_blank');
        } else { alert('Error: ' + res.message); }
    })
    .catch(e => { alert('Error occurred. Please try again.'); })
    .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-check-circle"></i> Complete Sale & Print'; });
}

function newOrder() {
    window.location.reload();
}
</script>
@endpush
