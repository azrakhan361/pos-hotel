<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>KOT - {{ $order->invoice_no }}</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Courier New',monospace;background:#fff;color:#000;}
        .kot{max-width:300px;margin:0 auto;padding:20px 16px;border:3px double #000;}
        .kot-title{text-align:center;font-size:22px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;background:#000;color:#fff;padding:8px;margin-bottom:12px;}
        .kot-hotel{text-align:center;font-size:14px;font-weight:bold;margin-bottom:4px;}
        .divider{border-top:2px dashed #000;margin:10px 0;}
        .info-row{display:flex;justify-content:space-between;margin:4px 0;font-size:13px;}
        .token-no{text-align:center;font-size:48px;font-weight:bold;margin:16px 0;border:3px solid #000;padding:10px;}
        .item-row{display:flex;justify-content:space-between;padding:6px 0;font-size:14px;font-weight:bold;border-bottom:1px dashed #ddd;}
        .footer{text-align:center;margin-top:16px;font-size:11px;border-top:1px solid #000;padding-top:10px;}
        @media print{body{margin:0;}button{display:none!important;}}
    </style>
</head>
<body>
    <div class="kot">
        <div class="kot-title">KOT TOKEN</div>
        <div class="kot-hotel">&#9813; Royal Grand Hotel</div>
        <div class="divider"></div>
        <div class="info-row"><span>Invoice:</span><strong>{{ $order->invoice_no }}</strong></div>
        <div class="info-row"><span>Table:</span><strong>{{ $order->table ? $order->table->name : 'Takeaway' }}</strong></div>
        <div class="info-row"><span>Time:</span><span>{{ $order->created_at->format('H:i d/m/Y') }}</span></div>
        <div class="divider"></div>
        <div class="token-no">#{{ $order->id }}</div>
        <div class="divider"></div>
        <div style="font-weight:bold;font-size:12px;margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;">Order Items:</div>
        @foreach($order->items as $item)
        <div class="item-row">
            <span>{{ $item->product_name }}</span>
            <span>x {{ $item->quantity }}</span>
        </div>
        @endforeach
        <div class="footer">
            <p>KITCHEN COPY - DO NOT DISCARD</p>
            <p>{{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
    <div style="text-align:center;margin:20px;"><button onclick="window.print()" style="padding:10px 24px;background:#000;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;">&#128438; Print KOT</button></div>
    <script>window.onload = () => window.print();</script>
</body>
</html>
