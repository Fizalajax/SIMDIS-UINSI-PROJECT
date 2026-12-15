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
                            Tanggal Surat
                        </th>

                        <th>
                            Tujuan
                        </th>

                        <th>
                            Kepada
                        </th>

                        <th>
                            Perihal
                        </th>

                        <th>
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

                                @can('outgoing.view')

                                    <a
                                        href="{{ route('outgoing-letters.show', $letter) }}"
                                        class="d-block font-weight-bold text-primary text-decoration-none py-1"
                                        title="Lihat detail surat keluar">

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
                                {{ $letter->letter_date?->translatedFormat('d F Y') ?? '-' }}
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

                            <td>

                                <x-page.badge.priority
                                    :value="$letter->priority" />

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-4">

                                Tidak ada data surat keluar.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
