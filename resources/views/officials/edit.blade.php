@extends('adminlte::page')

@section('title', 'Edit Pejabat')

@section('content_header')
    <h1>Edit Pejabat</h1>
@stop

@section('content')

<div class="card">

    <form action="{{ route('officials.update', $official) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group">

                <label>Nama Pejabat</label>

                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Masukkan nama lengkap pejabat..."
                    value="{{ old('name', $official->name) }}">

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="form-group">

                <label>Jabatan</label>

                <input
                    type="text"
                    name="position"
                    class="form-control @error('position') is-invalid @enderror"
                    placeholder="Contoh: Dekan, Wakil Dekan I"
                    value="{{ old('position', $official->position) }}">

                @error('position')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="form-group">

                <label>Status</label>

                <input type="hidden" name="is_active" value="0">

                <div class="form-check">

                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_active', $official->is_active))>

                    <label class="form-check-label" for="is_active">
                        Aktif
                    </label>

                </div>

                @error('is_active')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('officials.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

@stop
