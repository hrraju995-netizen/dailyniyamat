<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shipping Label {{ $order->number }} — {{ \App\Models\Setting::get('site_name') ?: 'Daily Niyamat' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
<style>
    :root {
        --font-sans: 'Plus Jakarta Sans', 'Hind Siliguri', 'Noto Sans Bengali', system-ui, sans-serif;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: var(--font-sans);
        background: #0f172a;
        color: #000;
        min-height: 100vh;
        padding: 80px 16px 40px;
        -webkit-font-smoothing: antialiased;
    }

    .doc-toolbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 60px;
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255,255,255,0.09);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        z-index: 100;
        color: #f8fafc;
    }
    .doc-toolbar-left { display: flex; align-items: center; gap: 14px; }
    .doc-toolbar-title { font-size: 14px; font-weight: 700; color: #fff; }
    .doc-tabs { display: flex; gap: 4px; background: rgba(255,255,255,0.06); padding: 4px; border-radius: 10px; }
    .doc-tab { color: #cbd5e1; text-decoration: none; font-size: 12.5px; font-weight: 600; padding: 5px 12px; border-radius: 7px; transition: all .15s; }
    .doc-tab:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .doc-tab.active { color: #fff; background: #1f6f3d; }
    .doc-actions { display: flex; align-items: center; gap: 10px; }
    .tbtn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: 9px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: all .15s; }
    .tbtn-primary { background: #22c55e; color: #052e16; }
    .tbtn-primary:hover { background: #16a34a; color: #fff; }
    .tbtn-ghost { background: rgba(255,255,255,0.08); color: #f1f5f9; border-color: rgba(255,255,255,0.14); }

    /* 4x6 inch (101.6mm x 152.4mm) Thermal Label */
    .label-sheet {
        width: 101.6mm;
        min-height: 152.4mm;
        margin: 0 auto;
        background: #ffffff;
        padding: 12px;
        border-radius: 10px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    }

    .label-frame {
        border: 2.5px solid #000;
        border-radius: 6px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: calc(152.4mm - 24px);
    }

    .lbl-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border-bottom: 2px solid #000;
        background: #f8fafc;
    }
    .lbl-top img { max-height: 34px; max-width: 130px; object-fit: contain; }
    .lbl-brand { font-size: 16px; font-weight: 800; color: #000; }
    .courier-pill {
        background: #000;
        color: #fff;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 4px 9px;
        border-radius: 4px;
    }

    /* Visual Barcode Strip */
    .barcode-box {
        text-align: center;
        padding: 10px 12px;
        border-bottom: 2px dashed #64748b;
    }
    .barcode-bars {
        height: 34px;
        width: 82%;
        margin: 0 auto 4px;
        background: repeating-linear-gradient(
            90deg,
            #000 0px, #000 2px,
            transparent 2px, transparent 4px,
            #000 4px, #000 5px,
            transparent 5px, transparent 8px,
            #000 8px, #000 11px,
            transparent 11px, transparent 13px,
            #000 13px, #000 14px,
            transparent 14px, transparent 17px
        );
    }
    .barcode-num {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.16em;
    }

    /* Ship To */
    .shipto-box {
        padding: 12px 14px;
        border-bottom: 2px solid #000;
        flex: 1;
    }
    .sec-tag {
        display: inline-block;
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        background: #e2e8f0;
        padding: 2px 7px;
        border-radius: 3px;
        margin-bottom: 6px;
    }
    .to-name {
        font-size: 18px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 4px;
    }
    .to-phone {
        display: inline-block;
        font-size: 15px;
        font-weight: 800;
        background: #f1f5f9;
        border: 1.5px solid #000;
        padding: 3px 9px;
        border-radius: 5px;
        margin: 4px 0 7px;
    }
    .to-addr {
        font-size: 13px;
        font-weight: 600;
        line-height: 1.45;
        color: #111;
    }
    .to-zone {
        margin-top: 6px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* COD / Payment Banner */
    .cod-banner {
        background: #000;
        color: #fff;
        padding: 10px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cod-banner .k {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .cod-banner .v {
        font-size: 19px;
        font-weight: 800;
    }

    /* Meta + Sender Footer */
    .lbl-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: 1.5px solid #000;
        font-size: 11px;
    }
    .lbl-meta > div {
        padding: 7px 12px;
    }
    .lbl-meta > div:first-child { border-right: 1.5px solid #000; }
    .lbl-meta span { display: block; color: #475569; font-size: 9.5px; font-weight: 700; text-transform: uppercase; }
    .lbl-meta b { font-size: 12px; font-weight: 800; }

    .from-foot {
        padding: 8px 12px;
        font-size: 10.5px;
        line-height: 1.45;
        background: #f8fafc;
    }

    @page {
        size: 101.6mm 152.4mm;
        margin: 0;
    }
    @media print {
        html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .doc-toolbar { display: none !important; }
        .label-sheet { box-shadow: none !important; border-radius: 0 !important; margin: 0 !important; }
    }
</style>
</head>
<body>

@php
    $siteLogoPath = \App\Models\Setting::get('site_logo');
    $logoBase64   = null;
    if ($siteLogoPath) {
        $cleanLogo = ltrim(preg_replace('#^storage/#', '', $siteLogoPath), '/');
        $fullPath  = storage_path('app/public/' . $cleanLogo);
        if (file_exists($fullPath)) {
            $ext  = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            $mime = $ext === 'png' ? 'image/png' : ($ext === 'svg' ? 'image/svg+xml' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg'));
            $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
        }
    }
    $siteName    = \App\Models\Setting::get('site_name') ?: 'Daily Niyamat';
    $sitePhone   = \App\Models\Setting::get('contact_phone') ?: '';
    $siteAddress = \App\Models\Setting::get('contact_address') ?: 'Dhaka, Bangladesh';
    $isAdmin     = auth()->check() && auth()->user()->is_admin;
    $isCodDue    = $order->payment_method === 'cod' && $order->payment_status !== 'paid';
@endphp

<div class="doc-toolbar">
    <div class="doc-toolbar-left">
        <div class="doc-toolbar-title">Shipping Label (4×6") · {{ $order->number }}</div>
        @if($isAdmin)
        <div class="doc-tabs">
            <a href="{{ route('order.invoice', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Invoice</a>
            <a href="{{ route('order.packing-slip', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Packing Slip</a>
            <a href="{{ route('order.shipping-label', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab active">Shipping Label</a>
        </div>
        @endif
    </div>
    <div class="doc-actions">
        <button type="button" id="btn-download-pdf" onclick="downloadLabelPdf()" class="tbtn tbtn-primary">
            <span id="btn-download-label">Download PDF</span>
        </button>
        <button type="button" onclick="window.print()" class="tbtn tbtn-ghost">Print Label</button>
    </div>
</div>

<div class="label-sheet" id="pdf-sheet">
    <div class="label-frame">
        <div class="lbl-top">
            <div>
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="{{ $siteName }}">
                @else
                    <div class="lbl-brand">{{ $siteName }}</div>
                @endif
            </div>
            <span class="courier-pill">{{ $order->courier ? strtoupper($order->courier) : 'EXPRESS' }}</span>
        </div>

        <div class="barcode-box">
            <div class="barcode-bars"></div>
            <div class="barcode-num">{{ $order->courier_tracking ?: $order->number }}</div>
        </div>

        <div class="shipto-box">
            <span class="sec-tag">Deliver To</span>
            <div class="to-name">{{ $order->customer_name }}</div>
            <div class="to-phone">☎ {{ $order->customer_phone }}</div>
            <div class="to-addr">
                {{ $order->address_line }}
            </div>
            <div class="to-zone">
                📍 @if($order->thana){{ $order->thana }}, @endif{{ $order->city }}
            </div>
            @if($order->notes)
                <div style="margin-top:7px;font-size:11px;padding:4px 7px;border:1px dashed #64748b;border-radius:4px;">
                    <strong>Note:</strong> {{ \Illuminate\Support\Str::limit($order->notes, 90) }}
                </div>
            @endif
        </div>

        <div class="cod-banner">
            @if($isCodDue)
                <span class="k">Cash on Delivery</span>
                <span class="v">৳{{ number_format($order->total) }}</span>
            @else
                <span class="k">Prepaid Order</span>
                <span class="v">৳0 DUE</span>
            @endif
        </div>

        <div class="lbl-meta">
            <div>
                <span>Order Ref &amp; Date</span>
                <b>{{ $order->number }} · {{ ($order->placed_at ?? $order->created_at)->format('d M y') }}</b>
            </div>
            <div>
                <span>Package Contents</span>
                <b>{{ $order->items->sum('qty') }} Item(s) · Groceries</b>
            </div>
        </div>

        <div class="from-foot">
            <strong>Return / Sender:</strong> {{ $siteName }} — {{ $siteAddress }}@if($sitePhone) ({{ $sitePhone }})@endif
        </div>
    </div>
</div>

<script>
    function downloadLabelPdf() {
        const sheet = document.getElementById('pdf-sheet');
        const label = document.getElementById('btn-download-label');
        const btn   = document.getElementById('btn-download-pdf');
        if (!window.html2pdf || !sheet) { window.print(); return; }
        label.textContent = 'Generating…';
        btn.disabled = true;
        sheet.style.borderRadius = '0';
        sheet.style.boxShadow = 'none';

        html2pdf().set({
            margin: 0,
            filename: 'label-{{ $order->number }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 3, useCORS: true, letterRendering: false, scrollY: 0 },
            jsPDF: { unit: 'mm', format: [101.6, 152.4], orientation: 'portrait' }
        }).from(sheet).save().finally(() => {
            sheet.style.borderRadius = '';
            sheet.style.boxShadow = '';
            label.textContent = 'Download PDF';
            btn.disabled = false;
        });
    }

    @if(!request()->boolean('preview'))
    window.addEventListener('load', function () {
        const ready = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
        ready.then(() => setTimeout(() => { if (window.html2pdf) downloadLabelPdf(); }, 350));
    });
    @endif
</script>

</body>
</html>
