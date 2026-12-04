<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice {{ $order->number }} — {{ \App\Models\Setting::get('site_name') ?: 'Daily Niyamat' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
<style>
    :root {
        --brand: #1f6f3d;
        --brand-deep: #134423;
        --brand-soft: #eaf5ee;
        --accent: #d97706;
        --accent-soft: #fef3c7;
        --ink: #0f172a;
        --ink-soft: #334155;
        --muted: #64748b;
        --line: #e2e8f0;
        --surface: #f8fafc;
        --font-sans: 'Plus Jakarta Sans', 'Hind Siliguri', 'Noto Sans Bengali', system-ui, -apple-system, sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: var(--font-sans);
        background: #0f172a;
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
        min-height: 100vh;
        padding: 76px 16px 48px;
    }

    /* Floating Viewer Toolbar (hidden in print & PDF export) */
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
    .doc-toolbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .doc-toolbar-title {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .doc-toolbar-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(34, 197, 94, 0.18);
        color: #4ade80;
        letter-spacing: 0.03em;
    }
    .doc-tabs {
        display: flex;
        gap: 4px;
        background: rgba(255,255,255,0.06);
        padding: 4px;
        border-radius: 10px;
    }
    .doc-tab {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 7px;
        transition: all .15s;
    }
    .doc-tab:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .doc-tab.active { color: #fff; background: var(--brand); }

    .doc-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tbtn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 16px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid transparent;
        text-decoration: none;
        transition: all .15s;
    }
    .tbtn-primary {
        background: #22c55e;
        color: #052e16;
        box-shadow: 0 4px 14px rgba(34, 197, 94, 0.3);
    }
    .tbtn-primary:hover { background: #16a34a; color: #fff; }
    .tbtn-ghost {
        background: rgba(255,255,255,0.08);
        color: #f1f5f9;
        border-color: rgba(255,255,255,0.14);
    }
    .tbtn-ghost:hover { background: rgba(255,255,255,0.15); }

    /* A4 Sheet */
    .sheet {
        width: 210mm;
        min-height: 296mm;
        max-width: 100%;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .top-accent {
        height: 7px;
        background: linear-gradient(90deg, #134423 0%, #229954 55%, #f59e0b 100%);
    }

    .sheet-body {
        padding: 34px 40px 28px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Header */
    .inv-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        padding-bottom: 22px;
        border-bottom: 1.5px solid var(--line);
        margin-bottom: 24px;
    }
    .brand-col img {
        max-height: 54px;
        max-width: 210px;
        object-fit: contain;
        display: block;
    }
    .brand-fallback {
        font-size: 25px;
        font-weight: 800;
        color: var(--brand-deep);
        letter-spacing: -0.02em;
    }
    .brand-meta {
        margin-top: 8px;
        font-size: 11.5px;
        color: var(--muted);
        line-height: 1.55;
    }

    .inv-title-col {
        text-align: right;
    }
    .inv-pill {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--brand);
        background: var(--brand-soft);
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 6px;
    }
    .inv-number {
        font-size: 22px;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.01em;
    }
    .inv-date {
        font-size: 12px;
        color: var(--muted);
        margin-top: 3px;
    }

    /* Info Cards Grid */
    .info-grid {
        display: grid;
        grid-template-columns: 1.12fr 0.88fr;
        gap: 18px;
        margin-bottom: 24px;
    }
    .info-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 15px 18px;
    }
    .info-card-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .info-card-label::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--brand);
    }
    .cust-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 4px;
    }
    .cust-detail {
        font-size: 12.5px;
        color: var(--ink-soft);
        line-height: 1.6;
    }

    .meta-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 12.5px;
    }
    .meta-row .k { color: var(--muted); font-weight: 500; }
    .meta-row .v { color: var(--ink); font-weight: 700; text-align: right; display: inline-flex; align-items: center; gap: 6px; }

    /* Status Badges */
    .sbadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
    }
    .sbadge::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }
    .sbadge-green  { background: #dcfce7; color: #166534; }
    .sbadge-amber  { background: #fef3c7; color: #b45309; }
    .sbadge-blue   { background: #dbeafe; color: #1e40af; }
    .sbadge-red    { background: #fee2e2; color: #991b1b; }

    /* Items Table */
    .items-wrap {
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 22px;
    }
    .items-table {
        width: 100%;
        border-collapse: collapse;
    }
    .items-table thead th {
        background: #f1f5f9;
        color: #475569;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        padding: 11px 14px;
        text-align: left;
        border-bottom: 1px solid var(--line);
    }
    .items-table th.center, .items-table td.center { text-align: center; }
    .items-table th.right,  .items-table td.right  { text-align: right; }

    .items-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: var(--ink);
        vertical-align: middle;
    }
    .items-table tbody tr:last-child td { border-bottom: none; }
    .items-table tbody tr:nth-child(even) td { background: #fcfcfd; }

    .item-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .item-thumb {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--line);
        background: #fff;
        flex-shrink: 0;
    }
    .item-thumb-ph {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--brand-soft);
        color: var(--brand);
        font-size: 11px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .item-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.4;
    }
    .item-variant {
        display: inline-block;
        margin-top: 3px;
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        background: #f1f5f9;
        padding: 1px 7px;
        border-radius: 5px;
    }
    .qty-pill {
        display: inline-block;
        min-width: 28px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #f1f5f9;
        font-weight: 700;
        font-size: 12.5px;
        color: var(--ink-soft);
    }

    /* Bottom Summary & Notes */
    .summary-row {
        display: grid;
        grid-template-columns: 1fr 290px;
        gap: 24px;
        align-items: start;
        margin-bottom: 24px;
    }
    .note-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 12.5px;
        color: #78350f;
        line-height: 1.55;
    }
    .note-box strong {
        display: block;
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #b45309;
        margin-bottom: 4px;
    }
    .payment-stamp {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1.5px dashed var(--line);
        background: var(--surface);
        font-size: 12px;
        color: var(--ink-soft);
        margin-top: 10px;
    }

    .totals-box {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 14px 16px;
    }
    .t-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        font-size: 13px;
        color: var(--ink-soft);
    }
    .t-line .val { font-weight: 700; color: var(--ink); }
    .t-line.discount { color: #15803d; }
    .t-line.discount .val { color: #15803d; }
    .t-grand {
        margin-top: 8px;
        padding-top: 10px;
        border-top: 2px solid var(--brand);
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }
    .t-grand .lbl {
        font-size: 14px;
        font-weight: 800;
        color: var(--ink);
    }
    .t-grand .val {
        font-size: 19px;
        font-weight: 800;
        color: var(--brand);
    }

    /* Footer */
    .inv-footer {
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        font-size: 11px;
        color: var(--muted);
        line-height: 1.6;
    }
    .inv-footer strong { color: var(--ink-soft); }
    .sig-box {
        text-align: right;
    }
    .sig-line {
        width: 140px;
        border-top: 1px dashed #cbd5e1;
        margin-left: auto;
        margin-bottom: 5px;
    }

    @media (max-width: 820px) {
        body { padding: 68px 8px 24px; }
        .doc-tabs { display: none; }
        .sheet { width: 100%; min-height: auto; }
        .sheet-body { padding: 20px 16px; }
        .info-grid, .summary-row { grid-template-columns: 1fr; }
    }

    @page {
        size: A4 portrait;
        margin: 0;
    }
    @media print {
        html, body {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .doc-toolbar { display: none !important; }
        .sheet {
            width: 100% !important;
            min-height: 100vh !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            margin: 0 !important;
        }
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
    $siteTagline = \App\Models\Setting::get('site_tagline') ?: 'Pure · Organic · Halal Groceries';
    $siteEmail   = \App\Models\Setting::get('contact_email') ?: 'admin@dailyniyamat.com';
    $sitePhone   = \App\Models\Setting::get('contact_phone') ?: '';
    $siteAddress = \App\Models\Setting::get('contact_address') ?: 'Dhaka, Bangladesh';
    $isAdmin     = auth()->check() && auth()->user()->is_admin;

    $statusTone = match($order->status) {
        'delivered' => 'green',
        'shipped', 'processing', 'confirmed' => 'blue',
        'cancelled' => 'red',
        default => 'amber',
    };
    $payMethodLabel = match($order->payment_method) {
        'cod'        => 'Cash on Delivery',
        'bkash'      => 'bKash',
        'nagad'      => 'Nagad',
        'rocket'     => 'Rocket',
        'sslcommerz' => 'Online Payment (SSLCommerz)',
        default      => ucfirst($order->payment_method),
    };
@endphp

{{-- Floating Studio Action Bar --}}
<div class="doc-toolbar">
    <div class="doc-toolbar-left">
        <div class="doc-toolbar-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Invoice · {{ $order->number }}</span>
            <span class="doc-toolbar-badge">Bangla Ready</span>
        </div>

        @if($isAdmin)
        <div class="doc-tabs">
            <a href="{{ route('order.invoice', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab active">Invoice</a>
            <a href="{{ route('order.packing-slip', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Packing Slip</a>
            <a href="{{ route('order.shipping-label', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Shipping Label</a>
        </div>
        @endif
    </div>

    <div class="doc-actions">
        <button type="button" id="btn-download-pdf" onclick="downloadInvoicePdf()" class="tbtn tbtn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span id="btn-download-label">Download PDF</span>
        </button>
        <button type="button" onclick="window.print()" class="tbtn tbtn-ghost">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print
        </button>
    </div>
</div>

{{-- Printable / Exportable A4 Sheet --}}
<div class="sheet" id="pdf-sheet">
    <div class="top-accent"></div>

    <div class="sheet-body">
        {{-- Header --}}
        <div class="inv-header">
            <div class="brand-col">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="{{ $siteName }}">
                @else
                    <div class="brand-fallback">{{ $siteName }}</div>
                @endif
                <div class="brand-meta">
                    @if($siteTagline)<div>{{ $siteTagline }}</div>@endif
                    <div>{{ $siteAddress }}@if($sitePhone) · {{ $sitePhone }}@endif</div>
                </div>
            </div>

            <div class="inv-title-col">
                <span class="inv-pill">Official Invoice</span>
                <div class="inv-number">#{{ $order->number }}</div>
                <div class="inv-date">Issued: {{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}</div>
            </div>
        </div>

        {{-- Customer & Order Metadata --}}
        <div class="info-grid">
            <div class="info-card">
                <div class="info-card-label">Billed &amp; Shipped To</div>
                <div class="cust-name">{{ $order->customer_name }}</div>
                <div class="cust-detail">
                    {{ $order->address_line }}<br>
                    @if($order->thana){{ $order->thana }}, @endif{{ $order->city }}<br>
                    <strong>Phone:</strong> {{ $order->customer_phone }}
                    @if($order->customer_email && !str_ends_with($order->customer_email, '@guest.local'))
                        <br><strong>Email:</strong> {{ $order->customer_email }}
                    @endif
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-label">Order &amp; Payment Info</div>
                <div class="meta-list">
                    <div class="meta-row">
                        <span class="k">Order Status</span>
                        <span class="v">
                            <span class="sbadge sbadge-{{ $statusTone }}">{{ ucfirst($order->status) }}</span>
                        </span>
                    </div>
                    <div class="meta-row">
                        <span class="k">Payment Status</span>
                        <span class="v">
                            <span class="sbadge sbadge-{{ $order->payment_status === 'paid' ? 'green' : 'amber' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </span>
                    </div>
                    <div class="meta-row">
                        <span class="k">Payment Method</span>
                        <span class="v">{{ $payMethodLabel }}</span>
                    </div>
                    @if($order->payment_ref)
                    <div class="meta-row">
                        <span class="k">Transaction ID</span>
                        <span class="v">{{ $order->payment_ref }}</span>
                    </div>
                    @endif
                    @if($order->courier_tracking)
                    <div class="meta-row">
                        <span class="k">Tracking ({{ ucfirst($order->courier ?: 'Courier') }})</span>
                        <span class="v">{{ $order->courier_tracking }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Line Items Table --}}
        <div class="items-wrap">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 38px;" class="center">#</th>
                        <th>Product / Description</th>
                        <th style="width: 72px;" class="center">Qty</th>
                        <th style="width: 110px;" class="right">Unit Price</th>
                        <th style="width: 115px;" class="right">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $i => $item)
                        @php
                            $itemImgBase64 = null;
                            $imgPath = null;
                            if ($item->product && $item->product->image) {
                                $imgPath = $item->product->image;
                            } elseif ($item->combo && $item->combo->image) {
                                $imgPath = $item->combo->image;
                            }
                            if ($imgPath) {
                                $cleanImg = ltrim(preg_replace('#^storage/#', '', $imgPath), '/');
                                $fullImgPath = storage_path('app/public/' . $cleanImg);
                                if (file_exists($fullImgPath)) {
                                    $ext  = strtolower(pathinfo($fullImgPath, PATHINFO_EXTENSION));
                                    $mime = match($ext) {
                                        'png'  => 'image/png',
                                        'webp' => 'image/webp',
                                        'gif'  => 'image/gif',
                                        default => 'image/jpeg',
                                    };
                                    $itemImgBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullImgPath));
                                }
                            }
                        @endphp
                        <tr>
                            <td class="center" style="color:#94a3b8;font-weight:600;">{{ $i + 1 }}</td>
                            <td>
                                <div class="item-cell">
                                    @if($itemImgBase64)
                                        <img src="{{ $itemImgBase64 }}" class="item-thumb" alt="">
                                    @else
                                        <div class="item-thumb-ph">{{ mb_substr($item->name, 0, 1) }}</div>
                                    @endif
                                    <div>
                                        <div class="item-title">{{ $item->name }}</div>
                                        @if($item->weight)
                                            <span class="item-variant">Variant: {{ $item->weight }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="center"><span class="qty-pill">{{ $item->qty }}</span></td>
                            <td class="right" style="font-weight:600;color:#334155;">৳{{ number_format($item->price) }}</td>
                            <td class="right" style="font-weight:800;color:#0f172a;">৳{{ number_format($item->line_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Notes + Totals --}}
        <div class="summary-row">
            <div>
                @if($order->notes)
                    <div class="note-box">
                        <strong>Customer Delivery Note</strong>
                        {{ $order->notes }}
                    </div>
                @endif

                <div class="payment-stamp">
                    @if($order->payment_status === 'paid')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span><strong>PAID IN FULL</strong> — Thank you for your payment!</span>
                    @elseif($order->payment_method === 'cod')
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span><strong>Amount Due on Delivery:</strong> <b style="color:#b45309;">৳{{ number_format($order->total) }}</b></span>
                    @else
                        <span><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</span>
                    @endif
                </div>
            </div>

            <div class="totals-box">
                <div class="t-line">
                    <span>Subtotal ({{ $order->items->sum('qty') }} items)</span>
                    <span class="val">৳{{ number_format($order->subtotal) }}</span>
                </div>
                <div class="t-line">
                    <span>Delivery Charge</span>
                    <span class="val" style="{{ $order->delivery == 0 ? 'color:#16a34a;' : '' }}">
                        {{ $order->delivery == 0 ? 'Free' : '৳' . number_format($order->delivery) }}
                    </span>
                </div>
                @if($order->discount > 0)
                    <div class="t-line discount">
                        <span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                        <span class="val">−৳{{ number_format($order->discount) }}</span>
                    </div>
                @endif
                <div class="t-grand">
                    <span class="lbl">Grand Total</span>
                    <span class="val">৳{{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="inv-footer">
            <div>
                <div>Thank you for shopping with <strong>{{ $siteName }}</strong>!</div>
                <div>Questions or support? Contact us at <strong>{{ $siteEmail }}</strong>@if($sitePhone) · <strong>{{ $sitePhone }}</strong>@endif</div>
                <div style="color:#94a3b8;margin-top:2px;">This is a computer-generated invoice and requires no physical signature.</div>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <div>Authorized · {{ $siteName }}</div>
            </div>
        </div>
    </div>
</div>

<script>
    function downloadInvoicePdf() {
        const sheet = document.getElementById('pdf-sheet');
        const label = document.getElementById('btn-download-label');
        const btn   = document.getElementById('btn-download-pdf');
        if (!window.html2pdf || !sheet) {
            window.print();
            return;
        }
        const origText = label.textContent;
        label.textContent = 'Generating PDF…';
        btn.disabled = true;

        const prevRadius = sheet.style.borderRadius;
        const prevShadow = sheet.style.boxShadow;
        sheet.style.borderRadius = '0';
        sheet.style.boxShadow = 'none';

        const opt = {
            margin:       0,
            filename:     'invoice-{{ $order->number }}.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2.5, useCORS: true, letterRendering: false, scrollY: 0 },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(sheet).save().then(() => {
            sheet.style.borderRadius = prevRadius;
            sheet.style.boxShadow = prevShadow;
            label.textContent = origText;
            btn.disabled = false;
        }).catch(() => {
            sheet.style.borderRadius = prevRadius;
            sheet.style.boxShadow = prevShadow;
            label.textContent = origText;
            btn.disabled = false;
        });
    }

    @if(!request()->boolean('preview'))
    window.addEventListener('load', function () {
        const ready = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
        ready.then(function () {
            setTimeout(function () {
                if (window.html2pdf) {
                    downloadInvoicePdf();
                }
            }, 350);
        });
    });
    @endif
</script>

</body>
</html>
