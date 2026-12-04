<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Packing Slip {{ $order->number }} — {{ \App\Models\Setting::get('site_name') ?: 'Daily Niyamat' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
<style>
    :root {
        --brand: #1f6f3d;
        --brand-deep: #134423;
        --brand-soft: #eaf5ee;
        --ink: #0f172a;
        --ink-soft: #334155;
        --muted: #64748b;
        --line: #cbd5e1;
        --surface: #f8fafc;
        --font-sans: 'Plus Jakarta Sans', 'Hind Siliguri', 'Noto Sans Bengali', system-ui, -apple-system, sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: var(--font-sans);
        background: #0f172a;
        color: var(--ink);
        min-height: 100vh;
        padding: 76px 16px 48px;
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
    .doc-toolbar-title { font-size: 14px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px; }
    .doc-tabs { display: flex; gap: 4px; background: rgba(255,255,255,0.06); padding: 4px; border-radius: 10px; }
    .doc-tab { color: #cbd5e1; text-decoration: none; font-size: 12.5px; font-weight: 600; padding: 5px 12px; border-radius: 7px; transition: all .15s; }
    .doc-tab:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .doc-tab.active { color: #fff; background: var(--brand); }
    .doc-actions { display: flex; align-items: center; gap: 10px; }
    .tbtn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: 9px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: all .15s; }
    .tbtn-primary { background: #22c55e; color: #052e16; }
    .tbtn-primary:hover { background: #16a34a; color: #fff; }
    .tbtn-ghost { background: rgba(255,255,255,0.08); color: #f1f5f9; border-color: rgba(255,255,255,0.14); }
    .tbtn-ghost:hover { background: rgba(255,255,255,0.15); }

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
    }

    .top-bar {
        height: 7px;
        background: repeating-linear-gradient(135deg, #134423 0 14px, #f59e0b 14px 28px);
    }

    .sheet-body {
        padding: 34px 40px 28px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .ps-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--ink);
        margin-bottom: 22px;
    }
    .ps-header img { max-height: 50px; max-width: 200px; object-fit: contain; }
    .brand-fallback { font-size: 24px; font-weight: 800; color: var(--brand-deep); }
    .ps-tag {
        display: inline-block;
        background: var(--ink);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.12em;
        padding: 5px 12px;
        border-radius: 6px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .ps-ord { font-size: 21px; font-weight: 800; color: var(--ink); }
    .ps-date { font-size: 12px; color: var(--muted); margin-top: 2px; }

    /* KPI Summary Strip */
    .kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .kpi-box {
        background: var(--surface);
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 10px 14px;
    }
    .kpi-box span { display: block; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); }
    .kpi-box b { display: block; font-size: 14.5px; font-weight: 800; color: var(--ink); margin-top: 3px; }

    .ship-card {
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 15px 18px;
        margin-bottom: 18px;
        background: #fff;
    }
    .ship-card-lbl { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: var(--brand); margin-bottom: 6px; }
    .ship-name { font-size: 16px; font-weight: 800; color: var(--ink); }
    .ship-addr { font-size: 13px; color: var(--ink-soft); line-height: 1.55; margin-top: 3px; }

    .note-alert {
        background: #fef9c3;
        border: 1.5px solid #facc15;
        border-radius: 9px;
        padding: 11px 15px;
        margin-bottom: 18px;
        font-size: 13px;
        color: #713f12;
    }

    /* Checklist Table */
    .pack-table-wrap {
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 22px;
    }
    .pack-table { width: 100%; border-collapse: collapse; }
    .pack-table th {
        background: #0f172a;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 11px 14px;
        text-align: left;
    }
    .pack-table th.center, .pack-table td.center { text-align: center; }
    .pack-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13.5px;
        vertical-align: middle;
    }
    .pack-table tr:last-child td { border-bottom: none; }

    .p-row { display: flex; align-items: center; gap: 12px; }
    .p-thumb { width: 40px; height: 40px; border-radius: 7px; object-fit: cover; border: 1px solid #e2e8f0; }
    .p-thumb-ph { width: 40px; height: 40px; border-radius: 7px; background: var(--brand-soft); color: var(--brand); font-weight: 800; font-size: 12px; display: flex; align-items: center; justify-content: center; }
    .p-name { font-weight: 700; color: var(--ink); line-height: 1.35; }
    .p-var { font-size: 11.5px; color: var(--muted); font-weight: 600; margin-top: 2px; }
    .qty-big {
        display: inline-block;
        min-width: 36px;
        padding: 4px 10px;
        border-radius: 7px;
        background: var(--brand-soft);
        color: var(--brand-deep);
        font-size: 15px;
        font-weight: 800;
    }
    .chk {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #475569;
        border-radius: 5px;
        background: #fff;
    }

    /* Sign-off Footer */
    .signoff {
        margin-top: auto;
        padding-top: 22px;
        border-top: 1.5px dashed #cbd5e1;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .sign-field {
        padding-top: 28px;
        border-bottom: 1.5px solid #94a3b8;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--muted);
        padding-bottom: 6px;
    }

    @page { size: A4 portrait; margin: 0; }
    @media print {
        html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .doc-toolbar { display: none !important; }
        .sheet { width: 100% !important; min-height: 100vh !important; box-shadow: none !important; border-radius: 0 !important; }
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
    $siteName = \App\Models\Setting::get('site_name') ?: 'Daily Niyamat';
    $isAdmin  = auth()->check() && auth()->user()->is_admin;
@endphp

<div class="doc-toolbar">
    <div class="doc-toolbar-left">
        <div class="doc-toolbar-title">
            <span>Packing Slip · {{ $order->number }}</span>
        </div>
        @if($isAdmin)
        <div class="doc-tabs">
            <a href="{{ route('order.invoice', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Invoice</a>
            <a href="{{ route('order.packing-slip', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab active">Packing Slip</a>
            <a href="{{ route('order.shipping-label', ['number' => $order->number, 'preview' => 1]) }}" class="doc-tab">Shipping Label</a>
        </div>
        @endif
    </div>
    <div class="doc-actions">
        <button type="button" id="btn-download-pdf" onclick="downloadSlipPdf()" class="tbtn tbtn-primary">
            <span id="btn-download-label">Download PDF</span>
        </button>
        <button type="button" onclick="window.print()" class="tbtn tbtn-ghost">Print</button>
    </div>
</div>

<div class="sheet" id="pdf-sheet">
    <div class="top-bar"></div>
    <div class="sheet-body">
        <div class="ps-header">
            <div>
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="{{ $siteName }}">
                @else
                    <div class="brand-fallback">{{ $siteName }}</div>
                @endif
                <div style="font-size:11.5px;color:#64748b;margin-top:5px;">Warehouse Fulfillment &amp; Quality Checklist</div>
            </div>
            <div style="text-align:right;">
                <span class="ps-tag">Packing Slip</span>
                <div class="ps-ord">#{{ $order->number }}</div>
                <div class="ps-date">{{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}</div>
            </div>
        </div>

        <div class="kpi-strip">
            <div class="kpi-box">
                <span>Total Units</span>
                <b>{{ $order->items->sum('qty') }} pcs ({{ $order->items->count() }} SKUs)</b>
            </div>
            <div class="kpi-box">
                <span>Payment</span>
                <b>{{ strtoupper($order->payment_method) }} · {{ ucfirst($order->payment_status) }}</b>
            </div>
            <div class="kpi-box">
                <span>Courier</span>
                <b>{{ $order->courier ? ucfirst($order->courier) : 'Standard' }}</b>
            </div>
            <div class="kpi-box">
                <span>COD to Collect</span>
                <b style="color:{{ $order->payment_method === 'cod' && $order->payment_status !== 'paid' ? '#b45309' : '#15803d' }};">
                    {{ $order->payment_method === 'cod' && $order->payment_status !== 'paid' ? '৳' . number_format($order->total) : '৳0 (Prepaid)' }}
                </b>
            </div>
        </div>

        <div class="ship-card">
            <div class="ship-card-lbl">Deliver To Recipient</div>
            <div class="ship-name">{{ $order->customer_name }} — {{ $order->customer_phone }}</div>
            <div class="ship-addr">
                {{ $order->address_line }}, @if($order->thana){{ $order->thana }}, @endif{{ $order->city }}
                @if($order->courier_tracking)
                    <br><strong>Consignment / Tracking ID:</strong> {{ $order->courier_tracking }}
                @endif
            </div>
        </div>

        @if($order->notes)
        <div class="note-alert">
            <strong>Special Packing / Delivery Instruction:</strong> {{ $order->notes }}
        </div>
        @endif

        <div class="pack-table-wrap">
            <table class="pack-table">
                <thead>
                    <tr>
                        <th style="width:38px;" class="center">#</th>
                        <th>Item &amp; Variant</th>
                        <th style="width:90px;" class="center">Qty</th>
                        <th style="width:80px;" class="center">QC Pass</th>
                        <th style="width:80px;" class="center">Packed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $i => $item)
                        @php
                            $itemImgBase64 = null;
                            $imgPath = ($item->product && $item->product->image) ? $item->product->image : (($item->combo && $item->combo->image) ? $item->combo->image : null);
                            if ($imgPath) {
                                $cleanImg = ltrim(preg_replace('#^storage/#', '', $imgPath), '/');
                                $fullImgPath = storage_path('app/public/' . $cleanImg);
                                if (file_exists($fullImgPath)) {
                                    $ext  = strtolower(pathinfo($fullImgPath, PATHINFO_EXTENSION));
                                    $mime = $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg');
                                    $itemImgBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullImgPath));
                                }
                            }
                        @endphp
                        <tr>
                            <td class="center" style="color:#64748b;font-weight:700;">{{ $i + 1 }}</td>
                            <td>
                                <div class="p-row">
                                    @if($itemImgBase64)
                                        <img src="{{ $itemImgBase64 }}" class="p-thumb" alt="">
                                    @else
                                        <div class="p-thumb-ph">{{ mb_substr($item->name, 0, 1) }}</div>
                                    @endif
                                    <div>
                                        <div class="p-name">{{ $item->name }}</div>
                                        @if($item->weight)<div class="p-var">Variant / Weight: {{ $item->weight }}</div>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="center"><span class="qty-big">× {{ $item->qty }}</span></td>
                            <td class="center"><span class="chk"></span></td>
                            <td class="center"><span class="chk"></span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="signoff">
            <div class="sign-field">Picked &amp; Packed By</div>
            <div class="sign-field">Quality Checked By</div>
            <div class="sign-field">Dispatch Date &amp; Time</div>
        </div>
    </div>
</div>

<script>
    function downloadSlipPdf() {
        const sheet = document.getElementById('pdf-sheet');
        const label = document.getElementById('btn-download-label');
        const btn   = document.getElementById('btn-download-pdf');
        if (!window.html2pdf || !sheet) { window.print(); return; }
        label.textContent = 'Generating PDF…';
        btn.disabled = true;
        sheet.style.borderRadius = '0';
        sheet.style.boxShadow = 'none';

        html2pdf().set({
            margin: 0,
            filename: 'packing-slip-{{ $order->number }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2.5, useCORS: true, letterRendering: false, scrollY: 0 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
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
        ready.then(() => setTimeout(() => { if (window.html2pdf) downloadSlipPdf(); }, 350));
    });
    @endif
</script>

</body>
</html>
