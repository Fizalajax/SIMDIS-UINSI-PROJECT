        <table class="report-table">

            <thead>

                <tr>

                    <th width="4%">
                        No
                    </th>

                    <th width="12%">
                        Agenda
                    </th>

                    <th width="16%">
                        Nomor Surat
                    </th>

                    <th width="11%">
                        Tanggal Terima
                    </th>

                    <th width="15%">
                        Pengirim
                    </th>

                    <th width="15%">
                        Ditujukan
                    </th>

                    <th width="12%">
                        Kontak
                    </th>

                    <th>
                        Perihal
                    </th>

                    <th width="8%">
                        Prioritas
                    </th>

                    <th width="9%">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($data as $letter)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $letter->agenda_number }}
                        </td>

                        <td>
                            {{ $letter->letter_number }}
                        </td>

                        <td class="text-center">
                            {{ $letter->received_date?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $letter->sender }}
                        </td>

                        <td>
                            {{ $letter->addressed_to }}
                        </td>

                        <td>
                            {{ $letter->contact }}
                        </td>

                        <td>
                            {{ $letter->regarding }}
                        </td>

                        <td class="text-center">
                            {{ $letter->priority }}
                        </td>

                        <td class="text-center">
                            {{ $letter->status }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="10"
                            class="text-center">

                            Tidak ada data surat masuk.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
