        <table class="report-table">

            <thead>

                <tr>

                    <th width="4%">
                        No
                    </th>

                    <th width="13%">
                        Agenda
                    </th>

                    <th width="17%">
                        Nomor Surat
                    </th>

                    <th width="11%">
                        Tanggal Surat
                    </th>

                    <th width="15%">
                        Tujuan
                    </th>

                    <th width="15%">
                        Kepada
                    </th>

                    <th>
                        Perihal
                    </th>

                    <th width="10%">
                        Prioritas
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
                            {{ $letter->letter_date?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $letter->recipient }}
                        </td>

                        <td>
                            {{ $letter->addressed_to ?: '-' }}
                        </td>

                        <td>
                            {{ $letter->regarding }}
                        </td>

                        <td class="text-center">
                            {{ $letter->priority }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center">

                            Tidak ada data surat keluar.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>
