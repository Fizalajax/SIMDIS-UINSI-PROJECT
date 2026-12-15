<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan SIMDIS Universitas</title>

    <style>

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #555;
        }

        .filter-info {
            margin-bottom: 15px;
        }

        .filter-info table {
            width: auto;
            border-collapse: collapse;
        }

        .filter-info td {
            padding: 2px 8px 2px 0;
            border: none;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background: #eeeeee;
            border: 1px solid #555;
            padding: 6px;
            text-align: center;
            font-weight: bold;
        }

        .report-table td {
            border: 1px solid #777;
            padding: 5px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
            color: #555;
        }

    </style>

</head>

<body>

    <div class="header">

        <h2>
            LAPORAN ADMINISTRASI PERSURATAN
        </h2>

        <p>
            SIMDIS Universitas
        </p>

    </div>


    <div class="filter-info">

        <table>

            <tr>
                <td>
                    <strong>Jenis Laporan</strong>
                </td>

                <td>
                    :
                    @if($type === 'all')
                        Semua Jenis
                    @elseif($type === 'incoming')
                        Surat Masuk
                    @elseif($type === 'outgoing')
                        Surat Keluar
                    @elseif($type === 'disposition')
                        Disposisi
                    @endif
                </td>
            </tr>


            <tr>
                <td>
                    <strong>Periode</strong>
                </td>

                <td>
                    :
                    {{ $dateFrom ?: 'Semua tanggal' }}

                    @if($dateFrom || $dateTo)
                        s/d
                        {{ $dateTo ?: 'Sekarang' }}
                    @endif
                </td>
            </tr>


            @if($type !== 'outgoing')

                <tr>
                    <td>
                        <strong>Status</strong>
                    </td>

                    <td>
                        :
                        {{ $status ?: 'Semua Status' }}
                    </td>
                </tr>

            @endif


            <tr>
                <td>
                    <strong>Prioritas</strong>
                </td>

                <td>
                    :
                    {{ $priority ?: 'Semua Prioritas' }}
                </td>
            </tr>

        </table>

    </div>


    @php
        $reportSections = $type === 'all'
            ? ['incoming', 'outgoing', 'disposition']
            : [$type];

        $reportLabels = [
            'incoming' => 'Surat Masuk',
            'outgoing' => 'Surat Keluar',
            'disposition' => 'Disposisi',
        ];

        $reportData = $type === 'all'
            ? $data
            : [$type => $data];

        $totalData = collect($reportData)
            ->sum(function ($items) {
                return $items->count();
            });
    @endphp


    @foreach($reportSections as $section)

        @if($type === 'all')

            <h3 style="font-size: 13px; margin: 18px 0 8px;">
                {{ $reportLabels[$section] }}
            </h3>

        @endif

        @include('reports.partials.pdf.' . $section . '_table', [
            'data' => $reportData[$section],
        ])

    @endforeach




    <div class="footer">

        Total data:
        <strong>{{ $totalData }}</strong>

        <br>

        Dicetak:
        {{ now()->format('d-m-Y H:i') }}

    </div>

</body>
</html>