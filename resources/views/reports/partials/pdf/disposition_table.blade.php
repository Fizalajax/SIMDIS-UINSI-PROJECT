        <table class="report-table">

            <thead>

                <tr>

                    <th width="4%">
                        No
                    </th>

                    <th width="12%">
                        Agenda
                    </th>

                    <th width="15%">
                        Nomor Surat
                    </th>

                    <th width="10%">
                        Tanggal
                    </th>

                    <th width="16%">
                        Pengirim
                    </th>

                    <th>
                        Perihal
                    </th>

                    <th width="9%">
                        Prioritas
                    </th>

                    <th width="9%">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($data as $disposition)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $disposition->agenda_number ?? $disposition->incomingLetter?->agenda_number ?? '-' }}
                        </td>

                        <td>
                            {{ $disposition->incomingLetter?->letter_number ?? '-' }}
                        </td>

                        <td class="text-center">
                            {{ $disposition->created_at?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $disposition->incomingLetter?->sender ?? '-' }}
                        </td>

                        <td>
                            {{ $disposition->incomingLetter?->regarding ?? '-' }}
                        </td>

                        <td class="text-center">
                            {{ $disposition->priority }}
                        </td>

                        <td class="text-center">
                            {{ $disposition->status }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center">

                            Tidak ada data disposisi.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
