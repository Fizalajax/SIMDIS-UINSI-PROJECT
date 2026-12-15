        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-light">

                    <tr>

                        <th width="50">
                            No
                        </th>

                        <th>
                            Agenda Surat
                        </th>

                        <th>
                            Nomor Surat
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Pengirim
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

                    @forelse($data as $disposition)

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                @if($disposition->incomingLetter)

                                    @can('disposition.view')

                                        <a
                                            href="{{ route('dispositions.show', $disposition) }}"
                                            class="d-block font-weight-bold text-primary text-decoration-none py-1"
                                            title="Lihat detail disposisi">

                                            {{ $disposition->agenda_number ?? $disposition->incomingLetter->agenda_number }}

                                        </a>

                                    @else

                                        {{ $disposition->agenda_number ?? $disposition->incomingLetter->agenda_number }}

                                    @endcan

                                @else

                                    -

                                @endif

                            </td>

                            <td>
                                {{ $disposition->incomingLetter?->letter_number ?? '-' }}
                            </td>

                            <td>
                                {{ $disposition->created_at?->translatedFormat('d F Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $disposition->incomingLetter?->sender ?? '-' }}
                            </td>

                            <td>
                                {{ $disposition->incomingLetter?->regarding ?? '-' }}
                            </td>

                            <td>

                                <x-page.badge.priority
                                    :value="$disposition->priority" />

                            </td>

                            <td>

                                <x-page.badge.status
                                    :value="$disposition->status" />

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-4">

                                Tidak ada data disposisi.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
