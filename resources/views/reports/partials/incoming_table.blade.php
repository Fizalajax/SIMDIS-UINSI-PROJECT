        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-light">

                    <tr>

                        <th width="50">
                            No
                        </th>

                        <th>
                            Agenda
                        </th>

                        <th>
                            Nomor Surat
                        </th>

                        <th>
                            Tanggal Terima
                        </th>

                        <th>
                            Pengirim
                        </th>

                        <th>
                            Ditujukan
                        </th>

                        <th>
                            Kontak
                        </th>

                        <th>
                            Perihal
                        </th>

                        <th>
                            Prioritas
                        </th>

                        <th>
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

                                @can('incoming.view')

                                    <a
                                        href="{{ route('incoming-letters.show', $letter) }}"
                                        class="d-block font-weight-bold text-primary text-decoration-none py-1"
                                        title="Lihat detail surat masuk">

                                        {{ $letter->agenda_number }}

                                    </a>

                                @else

                                    {{ $letter->agenda_number }}

                                @endcan

                            </td>

                            <td>
                                {{ $letter->letter_number }}
                            </td>

                            <td>
                                {{ $letter->received_date?->translatedFormat('d F Y') ?? '-' }}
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

                            <td>

                                <x-page.badge.priority
                                    :value="$letter->priority" />

                            </td>

                            <td>

                                <x-page.badge.status
                                    :value="$letter->status" />

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="10"
                                class="text-center text-muted py-4">

                                Tidak ada data surat masuk.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
