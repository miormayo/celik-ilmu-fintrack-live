<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Profil Akaun #{{ $user->id }} - Celik Ilmu FinTrack</title>
    <style>
        @page { margin: 32px 38px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11.5px; color: #1e293b; line-height: 1.45; }
        .banner { background-color: #0f172a; color: #ffffff; padding: 18px 22px; border-bottom: 4px solid #f59e0b; border-radius: 6px 6px 0 0; }
        .card-body { border: 1px solid #cbd5e1; border-top: none; padding: 18px 22px; background-color: #f8fafc; border-radius: 0 0 6px 6px; }
        table.full { width: 100%; border-collapse: collapse; }
        .lbl { font-size: 9.5px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .val { font-size: 12.5px; font-weight: bold; color: #0f172a; margin-bottom: 8px; }
        table.children { width: 100%; border-collapse: collapse; margin-top: 18px; }
        table.children th { background-color: #1e3a8a; color: #ffffff; padding: 8px 10px; font-size: 10px; text-transform: uppercase; text-align: left; }
        table.children td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
    </style>
</head>
<body>
    <div class="banner">
        <div style="font-size: 17px; font-weight: bold;">KAD PENGESAHAN AKAUN PENGGUNA &amp; PENJAGA</div>
        <div style="font-size: 10.5px; color: #cbd5e1; margin-top: 2px;">Pusat Tuisyen Celik Ilmu MA &amp; Mior &bull; Sistem Celik Ilmu FinTrack</div>
    </div>
    <div class="card-body">
        <table class="full">
            <tr>
                <td style="width: 70%; vertical-align: top;">
                    <div class="lbl">Nama Penuh Pemegang Akaun</div>
                    <div class="val">{{ $user->name }}</div>

                    <div class="lbl">Alamat E-mel &amp; No. Telefon</div>
                    <div class="val">{{ $user->email }} &bull; {{ $user->phone ?? '-' }}</div>

                    <div class="lbl">Peranan &amp; Status Akaun</div>
                    <div class="val">{{ strtoupper($user->role) }} ({{ strtoupper($user->status) }})</div>

                    <div class="lbl">Alamat Kediaman</div>
                    <div style="font-size: 11px; color: #334155;">{{ $user->address ?? '-' }}</div>
                </td>
                <td style="width: 30%; text-align: right; vertical-align: top;">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="Profile QR" style="width: 115px; height: 115px; border: 1px solid #cbd5e1; background: #fff; padding: 4px;">
                        <div style="font-size: 9px; color: #64748b; margin-top: 4px;">ID Akaun: #{{ $user->id }}</div>
                    @endif
                </td>
            </tr>
        </table>

        @if($user->students->isNotEmpty())
            <h4 style="margin: 20px 0 6px 0; color: #1e3a8a; text-transform: uppercase; font-size: 11px;">Senarai Anak / Murid Di Bawah Jagaan</h4>
            <table class="children">
                <thead>
                    <tr>
                        <th>Kod Murid</th>
                        <th>Nama Penuh Murid</th>
                        <th>Pakej Program</th>
                        <th>Sekolah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->students as $st)
                        <tr>
                            <td><strong>{{ $st->student_code }}</strong></td>
                            <td>{{ $st->full_name }}</td>
                            <td>{{ $st->program?->code ?? '-' }}</td>
                            <td>{{ $st->school_name ?? '-' }}</td>
                            <td>{{ strtoupper($st->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <div style="margin-top: 16px; font-size: 9.5px; color: #64748b; text-align: center;">
        Slip pengesahan profil ini dijana pada {{ $generatedAt->format('d/m/Y h:i A') }}.
    </div>
</body>
</html>
