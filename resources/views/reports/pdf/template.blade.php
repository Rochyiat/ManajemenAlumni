<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', sans-serif;
            font-size: 9px;
            color: #1a1a1a;
            background: #fff;
        }

        /* ── Kop Surat ── */
        .kop {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .kop-logo {
            width: 60px;
            height: 60px;
            margin-right: 14px;
            background: #1e3a8a;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }
        .kop-text { flex: 1; }
        .kop-text .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 0.5px;
        }
        .kop-text .school-sub {
            font-size: 10px;
            color: #374151;
            margin-top: 2px;
        }
        .kop-text .school-address {
            font-size: 8px;
            color: #6b7280;
            margin-top: 2px;
        }

        /* ── Report Title Block ── */
        .report-title-block {
            text-align: center;
            background: #1e3a8a;
            color: #fff;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .report-title-block h1 {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .report-title-block .subtitle {
            font-size: 10px;
            margin-top: 3px;
            color: #bfdbfe;
        }

        /* ── Meta Row ── */
        .meta-row {
            display: flex;
            justify-content: space-between;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 8px;
            color: #374151;
        }
        .meta-row span { display: inline-block; }

        /* ── Filter Summary ── */
        .filter-block {
            background: #eff6ff;
            border-left: 3px solid #3b82f6;
            padding: 6px 10px;
            margin-bottom: 10px;
            border-radius: 0 4px 4px 0;
        }
        .filter-block .filter-title {
            font-size: 8px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 3px;
        }
        .filter-block .filter-items {
            font-size: 8px;
            color: #374151;
        }

        /* ── Summary Cards ── */
        .summary-block {
            margin-bottom: 12px;
        }
        .summary-block h3 {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 6px;
            border-bottom: 1px solid #bfdbfe;
            padding-bottom: 3px;
        }
        .summary-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        .summary-item {
            display: table-cell;
            text-align: center;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 6px 8px;
            border-radius: 3px;
        }
        .summary-item .val {
            font-size: 14px;
            font-weight: bold;
            color: #1d4ed8;
            display: block;
        }
        .summary-item .lbl {
            font-size: 7px;
            color: #6b7280;
            display: block;
            margin-top: 1px;
        }

        /* ── Data Table ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            margin-top: 6px;
        }
        .data-table thead tr {
            background: #1e3a8a;
            color: #fff;
        }
        .data-table thead th {
            padding: 6px 7px;
            text-align: left;
            font-weight: bold;
            border-right: 1px solid #2d4fa3;
            white-space: nowrap;
        }
        .data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .data-table tbody tr:hover {
            background: #eff6ff;
        }
        .data-table tbody td {
            padding: 5px 7px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #f3f4f6;
            vertical-align: top;
        }
        .data-table tbody td:first-child {
            text-align: center;
            color: #6b7280;
            width: 28px;
        }
        .data-table .no-data {
            text-align: center;
            color: #9ca3af;
            padding: 20px;
            font-style: italic;
        }

        /* ── Footer ── */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 28px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            font-size: 7px;
            color: #9ca3af;
            background: #fff;
        }

        /* ── Record Count ── */
        .record-count {
            font-size: 8px;
            color: #374151;
            margin-bottom: 6px;
            font-style: italic;
        }

        @page {
            margin: 15mm 15mm 25mm 15mm;
        }
    </style>
</head>
<body>

    {{-- Kop Surat --}}
    <div class="kop">
        <div class="kop-logo">SMK</div>
        <div class="kop-text">
            <div class="school-name">SMKN 7 PONTIANAK</div>
            <div class="school-sub">Sistem Informasi Manajemen Alumni</div>
            <div class="school-address">Jl. Sungai Raya Dalam, Pontianak, Kalimantan Barat | Telp. (0561) 123456</div>
        </div>
    </div>

    {{-- Report Title --}}
    <div class="report-title-block">
        <h1>{{ strtoupper($title) }}</h1>
        @if(isset($subtitle) && $subtitle)
            <div class="subtitle">{{ $subtitle }}</div>
        @endif
    </div>

    {{-- Meta Info --}}
    <div class="meta-row">
        <span>📅 Digenerate: {{ $generatedAt }}</span>
        <span>👤 Oleh: {{ $generatedBy }}</span>
        <span>📊 Total Data: {{ $recordCount }} record</span>
    </div>

    {{-- Active Filters --}}
    @php
        $activeFilters = array_filter($filters ?? [], fn($v) => $v !== '' && $v !== null);
    @endphp
    @if(!empty($activeFilters))
    <div class="filter-block">
        <div class="filter-title">Filter yang Diterapkan:</div>
        <div class="filter-items">
            @foreach($activeFilters as $key => $value)
                <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}&nbsp;&nbsp;
            @endforeach
        </div>
    </div>
    @endif

    {{-- Summary Cards --}}
    @if(!empty($summary))
    <div class="summary-block">
        <h3>Ringkasan Data</h3>
        <table class="summary-grid">
            <tr>
                @foreach($summary as $key => $value)
                <td class="summary-item">
                    <span class="val">{{ $value }}</span>
                    <span class="lbl">{{ $key }}</span>
                </td>
                @endforeach
            </tr>
        </table>
    </div>
    @endif

    {{-- Record Count --}}
    <div class="record-count">Menampilkan {{ $recordCount }} data</div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="no-data">
                        Tidak ada data yang tersedia untuk filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <span>SMKN 7 Pontianak — SIM Alumni</span>
        <span>{{ $title }} | {{ $generatedAt }}</span>
        <span>Halaman <span class="pagenum"></span></span>
    </div>

</body>
</html>
