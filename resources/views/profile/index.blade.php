@extends('layouts.app')

@section('title', 'Meu Perfil - Copiloto Corretor')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-soft">
            <div class="card-body p-5">
                <h5 class="fw-bold mb-4">Meu Perfil</h5>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label">Nome completo</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                        <div class="form-text">O e-mail não pode ser alterado.</div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <label for="creci" class="form-label">CRECI</label>
                            <input type="text" id="creci" name="creci" class="form-control @error('creci') is-invalid @enderror" value="{{ old('creci', auth()->user()->creci) }}" placeholder="Ex: 123456">
                            @error('creci')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp', auth()->user()->whatsapp) }}" placeholder="(11) 99999-8888">
                            @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block">Saldo de Créditos</strong>
                                <small class="text-muted">Créditos disponíveis para gerar anúncios</small>
                            </div>
                            <span class="fs-4 fw-bold text-primary">{{ auth()->user()->credits }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection