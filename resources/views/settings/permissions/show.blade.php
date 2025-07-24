@extends('layouts.app')

@section('title', 'Detail Akses')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Detail Akses: {{ $permission->display_name }}</h3>
                    <div>
                        @can('update', $permission)
                            @if(!$permission->is_system)
                                <a href="{{ route('settings.permissions.edit', $permission) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endif
                        @endcan
                        <a href="{{ route('settings.permissions.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Akses</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nama:</strong></td>
                                    <td>{{ $permission->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Tampilan:</strong></td>
                                    <td>{{ $permission->display_name }}</td>
                                </tr>
                                <tr>