@extends('layouts.app')

@section('title', 'Master Role & Permission')

@section('content')

@push('styles')
<style>
    /* Toggle switch hijau */
    .form-check-input:checked {
        background-color: #2e7d32 !important;
        border-color: #2e7d32 !important;
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(46,125,50,0.25) !important;
        border-color: #2e7d32 !important;
    }
    /* Badge role */
    .badge.bg-primary {
        background-color: #2e7d32 !important;
    }
</style>
@endpush


{{-- NOTIFIKASI --}}
@if(session('success'))
<div class="modal fade" id="modalSuccess" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center border-0 shadow">
            <div class="modal-body py-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
                <h5 class="fw-bold mt-2">Berhasil!</h5>
                <p class="text-muted">{{ session('success') }}</p>
                <button class="btn btn-success px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

<div class="header-section d-flex justify-content-between align-items-center">
    <h2 class="mb-0 fw-bold">
        <i class="bi bi-shield-lock me-2"></i>Master Role & Permission
    </h2>
</div>

<div class="card">
    <div class="card-body">
        @foreach($roles as $role)
        {{-- Hanya superadmin yang bisa edit permission --}}
        <div class="mb-4">
            <h5 class="fw-bold mb-3">
                <span class="badge bg-primary me-2">{{ ucfirst($role->nama_role) }}</span>
                Akses Menu
            </h5>

            <form action="/master/role/{{ $role->nama_role }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                   @foreach($actions as $key => $label)
<div class="col-md-4 mb-2">

    <div class="form-check form-switch">

        <input class="form-check-input"
               type="checkbox"
               name="permissions[]"
               value="{{ $key }}"
               id="{{ $role->nama_role }}_{{ $key }}"

               @if(isset($permissions[$role->nama_role]) &&
                   $permissions[$role->nama_role]->contains('action', $key))
                   checked
               @endif

               {{ $role->nama_role === 'superadmin' ? 'disabled checked' : '' }}>

        <label class="form-check-label"
               for="{{ $role->nama_role }}_{{ $key }}">

            {{ $label }}

        </label>

    </div>

</div>
@endforeach
                </div>

                @if($role->nama_role !== 'superadmin')
                <button class="btn btn-primary btn-sm mt-2">
                    <i class="bi bi-save me-1"></i>Simpan Permission
                </button>
                @endif

            </form>
        </div>
        <hr>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            new bootstrap.Modal(document.getElementById('modalSuccess')).show();
        @endif
    });
</script>

@endsection
