<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportsExport implements FromCollection, WithHeadings
{
    protected string $type;

    protected array|Collection $data;

    public function __construct(
        string $type,
        array|Collection $data
    ) {
        $this->type = $type;
        $this->data = $data;
    }

    /**
     * Data yang akan diexport.
     */
    public function collection(): Collection
    {
        /*
        |--------------------------------------------------------------------------
        | Semua Jenis
        |--------------------------------------------------------------------------
        */

        if ($this->type === 'all') {

            $rows = [];

            foreach ($this->data['incoming']->values() as $letter) {

                $rows[] = [
                    'jenis' => 'Surat Masuk',
                    'agenda_number' => $letter->agenda_number,
                    'letter_number' => $letter->letter_number,
                    'date' => $letter->received_date
                        ?->format('d-m-Y') ?? '-',
                    'counterpart' => $letter->sender,
                    'regarding' => $letter->regarding,
                    'priority' => $letter->priority,
                    'status' => $letter->status,
                ];
            }

            foreach ($this->data['outgoing']->values() as $letter) {

                $rows[] = [
                    'jenis' => 'Surat Keluar',
                    'agenda_number' => $letter->agenda_number,
                    'letter_number' => $letter->letter_number,
                    'date' => $letter->letter_date
                        ?->format('d-m-Y') ?? '-',
                    'counterpart' => $letter->recipient,
                    'regarding' => $letter->regarding,
                    'priority' => $letter->priority,
                    'status' => '-',
                ];
            }

            foreach ($this->data['disposition']->values() as $disposition) {

                $rows[] = [
                    'jenis' => 'Disposisi',
                    'agenda_number' =>
                        $disposition->agenda_number ?? $disposition->incomingLetter?->agenda_number ?? '-',

                    'letter_number' =>
                        $disposition->incomingLetter?->letter_number ?? '-',

                    'date' => $disposition->created_at
                        ?->format('d-m-Y') ?? '-',

                    'counterpart' =>
                        $disposition->incomingLetter?->sender ?? '-',

                    'regarding' =>
                        $disposition->incomingLetter?->regarding ?? '-',

                    'priority' => $disposition->priority,
                    'status' => $disposition->status,
                ];
            }

            return collect($rows)->values()->map(
                function ($row, $index) {

                    return ['no' => $index + 1] + $row;

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Surat Masuk
        |--------------------------------------------------------------------------
        */

        if ($this->type === 'incoming') {

            return $this->data
                ->values()
                ->map(function ($letter, $index) {

                    return [
                        'no' => $index + 1,
                        'agenda_number' => $letter->agenda_number,
                        'letter_number' => $letter->letter_number,
                        'received_date' => $letter->received_date
                            ?->format('d-m-Y') ?? '-',
                        'sender' => $letter->sender,
                        'addressed_to' => $letter->addressed_to,
                        'contact' => $letter->contact,
                        'regarding' => $letter->regarding,
                        'priority' => $letter->priority,
                        'status' => $letter->status,
                    ];

                });
        }

        /*
        |--------------------------------------------------------------------------
        | Surat Keluar
        |--------------------------------------------------------------------------
        */

        if ($this->type === 'outgoing') {

            return $this->data
                ->values()
                ->map(function ($letter, $index) {

                    return [
                        'no' => $index + 1,
                        'agenda_number' => $letter->agenda_number,
                        'letter_number' => $letter->letter_number,
                        'letter_date' => $letter->letter_date
                            ?->format('d-m-Y') ?? '-',
                        'recipient' => $letter->recipient,
                        'addressed_to' => $letter->addressed_to,
                        'regarding' => $letter->regarding,
                        'priority' => $letter->priority,
                    ];

                });
        }

        /*
        |--------------------------------------------------------------------------
        | Disposisi
        |--------------------------------------------------------------------------
        */

        if ($this->type === 'disposition') {

            return $this->data
                ->values()
                ->map(function ($disposition, $index) {

                    return [
                        'no' => $index + 1,
                        'agenda_number' =>
                            $disposition->agenda_number ?? $disposition->incomingLetter?->agenda_number ?? '-',

                        'letter_number' =>
                            $disposition->incomingLetter?->letter_number ?? '-',

                        'date' => $disposition->created_at
                            ?->format('d-m-Y') ?? '-',

                        'sender' =>
                            $disposition->incomingLetter?->sender ?? '-',

                        'regarding' =>
                            $disposition->incomingLetter?->regarding ?? '-',

                        'priority' => $disposition->priority,

                        'status' => $disposition->status,
                    ];

                });
        }

        return collect();
    }

    /**
     * Header kolom Excel.
     */
    public function headings(): array
    {
        if ($this->type === 'all') {

            return [
                'No',
                'Jenis',
                'Nomor Agenda',
                'Nomor Surat',
                'Tanggal',
                'Pengirim / Tujuan',
                'Perihal',
                'Prioritas',
                'Status',
            ];
        }

        if ($this->type === 'incoming') {

            return [
                'No',
                'Nomor Agenda',
                'Nomor Surat',
                'Tanggal Terima',
                'Pengirim',
                'Ditujukan',
                'Kontak',
                'Perihal',
                'Prioritas',
                'Status',
            ];
        }

        if ($this->type === 'outgoing') {

            return [
                'No',
                'Nomor Agenda',
                'Nomor Surat',
                'Tanggal Surat',
                'Tujuan',
                'Kepada',
                'Perihal',
                'Prioritas',
            ];
        }

        if ($this->type === 'disposition') {

            return [
                'No',
                'Nomor Agenda',
                'Nomor Surat',
                'Tanggal',
                'Pengirim',
                'Perihal',
                'Prioritas',
                'Status',
            ];
        }

        return [];
    }
}