@extends('adminlte::page')

@section('title', 'Master Pejabat')

@section('content_header')
    <h1>Master Pejabat</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title">
            Daftar Pejabat
        </h3>

        @can('officials.create')

            <x-button-create :href="route('officials.create')">
                Tambah Pejabat
            </x-button-create>

        @endcan

    </div>

    <div class="card-body">

        <x-alert />

        <table class="table table-bordered table-striped">

            <thead>

                <tr>
                    <th width="60">No</th>
                    <th>Nama Pejabat</th>
                    <th>Jabatan</th>
                    <th width="120">Status</th>
                    <th width="180" class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($officials as $official)

                    <tr>

                        <td>{{ $officials->firstItem() + $loop->index }}</td>

                        <td>{{ $official->name }}</td>

                        <td>{{ $official->position }}</td>

                        <td>
                            @if($official->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>

                        <td class="text-center">

                            @can('officials.edit')

                                <x-button-edit
                                    :href="route('officials.edit', $official)" />

                            @endcan

                            @can('officials.delete')

                                <x-button-delete
                                    :action="route('officials.destroy', $official)" />

                            @endcan

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center text-muted">
                            Belum ada data pejabat.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3">

            {{ $officials->links() }}

        </div>

    </div>

</div>

@stop
