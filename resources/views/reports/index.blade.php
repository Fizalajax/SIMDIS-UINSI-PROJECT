@extends('adminlte::page')

@section('title', 'Laporan')

@section('content')

<x-page.header
    title="Laporan"
    subtitle="Laporan administrasi persuratan universitas" />


@if($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<x-page.card
    title="Filter Laporan"
    icon="fas fa-filter">

    <form
        action="{{ route('reports.index') }}"
        method="GET">

        <div class="row">

            {{-- Jenis Laporan --}}
            <div class="col-md-4">

                <div class="form-group">

                    <label for="type">
                        Jenis Laporan
                    </label>

                    <select
                        name="type"
                        id="type"
                        class="form-control">

                        <option
                            value="all"
                            {{ $type === 'all' ? 'selected' : '' }}>
                            Semua Jenis
                        </option>

                        <option
                            value="incoming"
                            {{ $type === 'incoming' ? 'selected' : '' }}>
                            Surat Masuk
                        </option>

                        <option
                            value="outgoing"
                            {{ $type === 'outgoing' ? 'selected' : '' }}>
                            Surat Keluar
                        </option>

                        <option
                            value="disposition"
                            {{ $type === 'disposition' ? 'selected' : '' }}>
                            Disposisi
                        </option>

                    </select>

                </div>

            </div>


            {{-- Dari Tanggal --}}
            <div class="col-md-2">

                <div class="form-group">

                    <label for="date_from">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        id="date_from"
                        class="form-control"
                        value="{{ $dateFrom }}">

                </div>

            </div>


            {{-- Sampai Tanggal --}}
            <div class="col-md-2">

                <div class="form-group">

                    <label for="date_to">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        id="date_to"
                        class="form-control"
                        value="{{ $dateTo }}">

                </div>

            </div>


            {{-- Status --}}
            <div class="col-md-2">

                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-control"
                        {{ $type === 'outgoing' ? 'disabled' : '' }}>

                        <option value="">
                            Semua Status
                        </option>

                        @if($type === 'incoming')

                            <option
                                value="Baru"
                                {{ $status === 'Baru' ? 'selected' : '' }}>
                                Baru
                            </option>

                            <option
                                value="Didisposisi"
                                {{ $status === 'Didisposisi' ? 'selected' : '' }}>
                                Didisposisi
                            </option>

                            <option
                                value="Selesai"
                                {{ $status === 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        @elseif($type === 'all')

                            <option
                                value="Baru"
                                {{ $status === 'Baru' ? 'selected' : '' }}>
                                Baru
                            </option>

                            <option
                                value="Didisposisi"
                                {{ $status === 'Didisposisi' ? 'selected' : '' }}>
                                Didisposisi
                            </option>

                            <option
                                value="Diproses"
                                {{ $status === 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option
                                value="Selesai"
                                {{ $status === 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        @elseif($type === 'disposition')

                            <option
                                value="Baru"
                                {{ $status === 'Baru' ? 'selected' : '' }}>
                                Baru
                            </option>

                            <option
                                value="Diproses"
                                {{ $status === 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option
                                value="Selesai"
                                {{ $status === 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        @endif

                    </select>

                </div>

            </div>


            {{-- Prioritas --}}
            <div class="col-md-2">

                <div class="form-group">

                    <label for="priority">
                        Prioritas
                    </label>

                    <select
                        name="priority"
                        id="priority"
                        class="form-control">

                        <option value="">
                            Semua Prioritas
                        </option>

                        @foreach([
                            'Biasa',
                            'Penting',
                            'Segera',
                            'Rahasia'
                        ] as $item)

                            <option
                                value="{{ $item }}"
                                {{ $priority === $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-12">

                <div class="form-group mb-0">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-search mr-1"></i>
                        Tampilkan

                    </button>

                    {{-- RESET --}}
                    <a
                        href="{{ route('reports.index') }}"
                        class="btn btn-secondary">

                        <i class="fas fa-sync-alt mr-1"></i>
                        Reset

                    </a>

                    {{-- PDF --}}
                    <a
                        href="{{ route('reports.pdf', [
                            'type' => $type,
                            'date_from' => $dateFrom,
                            'date_to' => $dateTo,
                            'status' => $status,
                            'priority' => $priority,
                        ]) }}"
                        class="btn btn-danger">

                        <i class="fas fa-file-pdf mr-1"></i>
                        PDF

                    </a>

                    {{-- Excel --}}
                    <a
                        href="{{ route('reports.excel', [
                            'type' => $type,
                            'date_from' => $dateFrom,
                            'date_to' => $dateTo,
                            'status' => $status,
                            'priority' => $priority,
                        ]) }}"
                        class="btn btn-success">

                        <i class="fas fa-file-excel mr-1"></i>
                        Excel

                    </a>

                </div>

            </div>

        </div>

    </form>

</x-page.card>


<x-page.card
<x-page.card
    title="Hasil Laporan"
    icon="fas fa-file-alt">

    <x-alert />


    @php
        $reportSections = $type === 'all'
            ? ['incoming', 'outgoing', 'disposition']
            : [$type];

        $reportLabels = [
            'incoming' => 'Surat Masuk',
            'outgoing' => 'Surat Keluar',
            'disposition' => 'Disposisi',
        ];

        $reportIcons = [
            'incoming' => 'fas fa-envelope',
            'outgoing' => 'fas fa-paper-plane',
            'disposition' => 'fas fa-share',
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

            <h6 class="font-weight-bold text-uppercase text-muted mt-4 mb-3">

                <i class="{{ $reportIcons[$section] }} mr-1"></i>

                {{ $reportLabels[$section] }}

                <span class="badge badge-light border ml-1">
                    {{ $reportData[$section]->count() }}
                </span>

            </h6>

        @endif

        @include('reports.partials.' . $section . '_table', [
            'data' => $reportData[$section],
        ])

    @endforeach


    <div class="mt-3 text-muted">

        <small>
            Total data:
            <strong>{{ $totalData }}</strong>
        </small>

    </div>

</x-page.card>

@stop
