<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Disposisi - {{ $disposition->agenda_number ?? '-' }}</title>

    <style>

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #000;
            margin: 24px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 4px;
            font-size: 18px;
        }

        .header p {
            margin: 0;
            font-size: 12px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        table.detail {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        table.detail th,
        table.detail td {
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
        }

        table.detail th {
            width: 30%;
            font-weight: normal;
        }

        table.detail td {
            width: 70%;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }

        table.data th {
            background: #f2f2f2;
        }

        .section-title {
            font-weight: bold;
            margin: 18px 0 8px;
        }

        .signature {
            width: 100%;
            margin-top: 40px;
        }

        .signature td {
            width: 50%;
            vertical-align: top;
        }

        .signature .space {
            height: 80px;
        }

        .no-print {
            margin-bottom: 16px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }

    </style>

</head>

<body>

    <div class="no-print">

        <button onclick="window.print()">Cetak</button>

        <button onclick="window.close()">Tutup</button>

    </div>

    <div class="header">

        <h2>SISTEM INFORMASI MANAJEMEN DISPOSISI SURAT</h2>

        <p>Lembar Disposisi Surat Masuk</p>

    </div>

    <div class="title">

        LEMBAR DISPOSISI

    </div>

    <table class="detail">

        <tr>
            <th>Nomor Agenda Disposisi</th>
            <td>{{ $disposition->agenda_number ?? '-' }}</td>
        </tr>

        <tr>
            <th>Nomor Agenda Surat</th>
            <td>{{ $disposition->incomingLetter?->agenda_number ?? '-' }}</td>
        </tr>

        <tr>
            <th>Nomor Surat</th>
            <td>{{ $disposition->incomingLetter?->letter_number ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Surat</th>
            <td>{{ $disposition->incomingLetter?->letter_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>

        <tr>
            <th>Tanggal Diterima</th>
            <td>{{ $disposition->incomingLetter?->received_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>

        <tr>
            <th>Pengirim</th>
            <td>{{ $disposition->incomingLetter?->sender ?? '-' }}</td>
        </tr>

        <tr>
            <th>Perihal</th>
            <td>{{ $disposition->incomingLetter?->regarding ?? '-' }}</td>
        </tr>

        <tr>
            <th>Prioritas</th>
            <td>{{ $disposition->priority }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ $disposition->status }}</td>
        </tr>

        <tr>
            <th>Pejabat yang Mendisposisi</th>
            <td>
                @if($disposition->official)
                    {{ $disposition->official->name }}
                    <br>
                    {{ $disposition->official->position }}
                @else
                    -
                @endif
            </td>
        </tr>

        <tr>
            <th>Instruksi</th>
            <td>{{ $disposition->instruction ?: '-' }}</td>
        </tr>

        <tr>
            <th>Catatan</th>
            <td>{{ $disposition->note ?: '-' }}</td>
        </tr>

    </table>

    <div class="section-title">

        Daftar Staf Pelaksana

    </div>

    <table class="data">

        <thead>

            <tr>
                <th width="40">No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

            @forelse($disposition->recipients as $recipient)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $recipient->user?->full_name ?? '-' }}</td>
                    <td>{{ $recipient->user?->position?->name ?? '-' }}</td>
                    <td>{{ $recipient->status }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="4">Belum ada staf pelaksana.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <table class="signature">

        <tr>

            <td>
                Penginput,
                <div class="space"></div>
                {{ $disposition->createdBy?->full_name ?? '-' }}
            </td>

            <td>
                Pejabat yang Mendisposisi,
                <div class="space"></div>
                {{ $disposition->official?->name ?? '-' }}
            </td>

        </tr>

    </table>

</body>

</html>
