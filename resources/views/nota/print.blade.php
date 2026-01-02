<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Servis - {{ $nota->nowo }}</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.4;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .container {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            background: white;
            box-sizing: border-box;
            position: relative;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }
        .company-info h1 {
            color: #2c3e50;
            margin: 0 0 5px 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .company-info p {
            margin: 0;
            color: #7f8c8d;
            font-size: 12px;
        }
        .invoice-details {
            text-align: right;
        }
        .invoice-details h2 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 28px;
            font-weight: 300;
        }
        .invoice-details .meta-data {
            font-size: 13px;
        }
        .invoice-details .meta-data span {
            display: inline-block;
            min-width: 100px;
            color: #7f8c8d;
        }
        .invoice-details .meta-data strong {
            color: #333;
        }
        
        .client-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-box {
            width: 48%;
        }
        .info-box h3 {
            font-size: 14px;
            color: #7f8c8d;
            text-transform: uppercase;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .info-box p {
            margin: 0 0 3px 0;
            font-weight: 500;
        }
        .info-box .sub {
            color: #555;
            font-weight: 400;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #2c3e50;
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-weight: 500;
            font-size: 13px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
        }
        .items-table tr:last-child td {
            border-bottom: none;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .summary-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 50px;
        }
        .summary-table {
            width: 40%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 8px 10px;
            text-align: right;
        }
        .summary-table .label {
            color: #7f8c8d;
        }
        .summary-table .amount {
            font-weight: bold;
            color: #333;
        }
        .summary-table .grand-total td {
            border-top: 2px solid #333;
            padding-top: 15px;
            font-size: 18px;
            color: #2c3e50;
        }

        .diagnosa-box {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
            font-size: 13px;
        }
        .diagnosa-box strong {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-box p {
            margin-bottom: 70px;
            font-weight: 500;
            color: #555;
        }
        .signature-box .name {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .terms {
            margin-top: 50px;
            border-top: 1px solid #eee;
            padding-top: 15px;
            font-size: 11px;
            color: #95a5a6;
            text-align: center;
        }

        /* Screen only */
        @media screen {
            body {
                background: #f0f0f0;
                padding: 20px;
            }
            .container {
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
        }
        /* Print only */
        @media print {
            body {
                background: none;
            }
            .container {
                width: 100%;
                height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <img src="{{ asset('images/logo regist.png') }}" alt="Logo" style="height: 60px; margin-bottom: 10px;">
                <h1>BENGKEL NUSANTARA</h1>
                <p>Jl. Raya Rengasdengklok, DKI Jakarta</p>
                <p>Telp: (021) 9819201 | Email: support@bengkelnusantara.com</p>
            </div>
            <div class="invoice-details">
                <h2>NOTA SERVIS</h2>
                <div class="meta-data">
                    <p><span>No. WO</span> <strong>#{{ $nota->nowo }}</strong></p>
                    <p><span>Tanggal</span> <strong>{{ \Carbon\Carbon::parse($nota->tanggalinput)->format('d F Y') }}</strong></p>
                    <p><span>Status</span> <strong>{{ $nota->status ?? 'Draft' }}</strong></p>
                    <p><span>Mekanik</span> <strong>{{ $nota->pegawai->namapegawai ?? '-' }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Client & Vehicle Info -->
        <div class="client-section">
            <div class="info-box">
                <h3>Pelanggan</h3>
                <p>{{ $nota->kendaraan->pemilik->nama ?? 'Umum' }}</p>
                <p class="sub">{{ $nota->kendaraan->pemilik->alamat ?? '-' }}</p>
                <p class="sub">{{ $nota->kendaraan->pemilik->nohp ?? '-' }}</p>
            </div>
            <div class="info-box" style="text-align: right;">
                <h3>Kendaraan</h3>
                <p>{{ $nota->kendaraan->nopol ?? '-' }}</p>
                <p class="sub">{{ $nota->kendaraan->merk ?? '' }} {{ $nota->kendaraan->unit ?? '' }}</p>
                <p class="sub">Tahun: {{ $nota->kendaraan->tahun ?? '-' }}</p>
            </div>
        </div>

        <!-- Diagnosa -->
        <div class="diagnosa-box">
            <strong>Keluhan & Standar Pengerjaan:</strong>
            <p style="margin: 0; margin-bottom: 5px;">Keluhan: {{ $nota->keluhan ?? '-' }}</p>
            <p style="margin: 0; margin-bottom: 5px;">Peron: {{ $nota->peron ?? '-' }}</p>
            <p style="margin: 0;">Standar Pengerjaan: {{ $nota->standar_pengerjaan ?? '-' }}</p>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Deskripsi Item</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $detailTotal = 0; @endphp
                @forelse ($nota->detailNota as $detail)
                @php
                    $subtotal = $detail->subtotal;
                    $hargaSatuan = $detail->quantity > 0 ? $detail->subtotal / $detail->quantity : 0;
                    $detailTotal += $subtotal;
                @endphp
                <tr>
                    <td>
                        <strong>{{ $detail->sparepartDanJasa->namabarangdanjasa ?? 'Item Terhapus' }}</strong><br>
                        <small style="color: #777;">{{ $detail->sparepartDanJasa->jenis ?? '-' }}</small>
                    </td>
                    <td class="text-right">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 20px;">Belum ada item transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary-section">
            <table class="summary-table">
                <tr>
                    <td class="label">Total Item</td>
                    <td class="amount">Rp {{ number_format($detailTotal, 0, ',', '.') }}</td>
                </tr>
                @if($nota->subtotalsparepart > 0 || $nota->subtotalservice > 0)
                <tr>
                    <td class="label">Biaya Tambahan</td>
                    <td class="amount">Rp {{ number_format(($nota->subtotalsparepart ?? 0) + ($nota->subtotalservice ?? 0), 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="grand-total">
                    <td class="label">GRAND TOTAL</td>
                    <td class="amount">Rp {{ number_format($nota->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="signature-box">
                <p>Hormat Kami,</p>
                <div class="name">{{ $admin->namapegawai ?? 'Administrator' }}</div>
            </div>
            <div class="signature-box">
                <p>Pelanggan,</p>
                <div class="name">{{ $nota->kendaraan->pemilik->nama ?? '..........................' }}</div>
            </div>
        </div>

        <div class="terms">
            <p>Terima kasih atas kepercayaan Anda kepada Bengkel Nusantara.</p>
            <p>Garansi servis berlaku 1 minggu sejak tanggal nota. Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>

    </div>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>