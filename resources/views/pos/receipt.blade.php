<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $order->invoice_no }}</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Courier New',monospace;background:#fff;color:#000;font-size:13px;}
        .receipt{max-width:320px;margin:0 auto;padding:20px 16px;}
        .hotel-name{text-align:center;font-size:18px;font-weight:bold;text-transform:uppercase;letter-spacing:2px;border-bottom:2px solid #000;padding-bottom:12px;margin-bottom:12px;}
        .hotel-sub{text-align:center;font-size:11px;color:#444;margin-top:4px;}
        .info-row{display:flex;justify-content:space-between;margin:4px 0;font-size:12px;}
        .divider{border-top:1px dashed #000;margin:10px 0;}
        .items-header{display:flex;font-weight:bold;font-size:12px;padding:4px 0;border-bottom:1px solid #000;}
        .item-row{display:flex;font-size:12px;padding:4px 0;border-bottom:1px dashed #ddd;}
        .col-name{flex:1;}
        .col-qty{width:40px;text-align:center;}
        .col-price{width:60px;text-align:right;}
        .col-total{width:70px;text-align:right;}
        .total-section{margin-top:10px;}
        .total-row{display:flex;justify-content:space-between;padding:3px 0;font-size:13px;}
        .grand-total{font-size:16px;font-weight:bold;border-top:2px solid #000;padding-top:8px;margin-top:6px;}
        .footer{text-align:center;margin-top:20px;font-size:11px;color:#666;border-top:1px solid #000;padding-top:12px;}
        @media print{body{margin:0;}button{display:none!important;}}
    </style>
</head>
<body>
    <div class="receipt">
        <div class="hotel-name">&#9813; Royal Grand Hotel</div>
        <div class="hotel-sub">POS Receipt</div>
        <br>
        <div class="info-row"><span>Invoice:</span><strong>{{ $order->invoice_no }}</strong></div>
        <div class="info-row"><span>Table:</span><span>{{ $order->table ? $order->table->name : 'Takeaway' }}</span></div>
        <div class="info-row"><span>Date:</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="info-row"><span>Payment:</span><span>{{ ucfirst($order->payment_method) }}</span></div>
        <div class="divider"></div>
        <div class="items-header">
            <span class="col-name">Item</span>
            <span class="col-qty">Qty</span>
            <span class="col-price">Price</span>
            <span class="col-total">Total</span>
        </div>
        @foreach($order->items as $item)
        <div class="item-row">
            <span class="col-name">{{ $item->product_name }}</span>
            <span class="col-qty">{{ $item->quantity }}</span>
            <span class="col-price">{{ number_format($item->price) }}</span>
            <span class="col-total">{{ number_format($item->subtotal) }}</span>
        </div>
        @endforeach
        <div class="total-section">
            <div class="total-row"><span>Subtotal:</span><span>Rs {{ number_format($order->subtotal) }}</span></div>
            @if($order->discount > 0)
            <div class="total-row"><span>Discount:</span><span>- Rs {{ number_format($order->discount) }}</span></div>
            @endif
            <div class="total-row grand-total"><span>TOTAL:</span><span>Rs {{ number_format($order->total) }}</span></div>
            <div class="total-row"><span>Paid:</span><span>Rs {{ number_format($order->paid_amount) }}</span></div>
            <div class="total-row"><span>Change:</span><span>Rs {{ number_format($order->change_amount) }}</span></div>
        </div>
        <div class="footer">
            <p>Thank you for visiting Royal Grand Hotel!</p>
            <p style="margin-top:4px;">{{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
    <div style="text-align:center;margin:20px;"><button onclick="window.print()" style="padding:10px 24px;background:#000;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;">&#128438; Print Receipt</button></div>
    <script>window.onload = () => window.print();</script>
</body>
</html>
