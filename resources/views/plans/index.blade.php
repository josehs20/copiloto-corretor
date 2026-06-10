@extends('layouts.app')

@section('title', 'Planos - Copiloto Corretor')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Escolha seu Plano</h3>
            <p class="text-muted">Créditos para gerar anúncios inteligentes com IA</p>
        </div>

        <div class="row g-4">
            <!-- Plano Básico -->
            <div class="col-md-4">
                <div class="card border-0 shadow-soft h-100">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Básico</h5>
                        <div class="display-4 fw-bold text-primary mb-2">5</div>
                        <p class="text-muted mb-4">créditos</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2">✓ 5 gerações de anúncios</li>
                            <li class="mb-2">✓ Anúncios para Portais</li>
                            <li class="mb-2">✓ Anúncios para Instagram</li>
                            <li class="mb-2">✓ Anúncios para WhatsApp</li>
                            <li class="mb-2">✓ Ficha Técnica em PDF</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary w-100 py-3 fw-semibold">
                            Adquirir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Plano Profissional -->
            <div class="col-md-4">
                <div class="card border-0 shadow-soft h-100 position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle badge bg-primary px-3 py-2" style="font-size: 0.75rem;">
                        MAIS POPULAR
                    </div>
                    <div class="card-body p-4 text-center pt-5">
                        <h5 class="fw-bold mb-3">Profissional</h5>
                        <div class="display-4 fw-bold text-primary mb-2">20</div>
                        <p class="text-muted mb-4">créditos</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2">✓ 20 gerações de anúncios</li>
                            <li class="mb-2">✓ Anúncios para Portais</li>
                            <li class="mb-2">✓ Anúncios para Instagram</li>
                            <li class="mb-2">✓ Anúncios para WhatsApp</li>
                            <li class="mb-2">✓ Ficha Técnica em PDF</li>
                            <li class="mb-2">✓ Suporte prioritário</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 py-3 fw-semibold">
                            Adquirir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Plano Premium -->
            <div class="col-md-4">
                <div class="card border-0 shadow-soft h-100">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Premium</h5>
                        <div class="display-4 fw-bold text-primary mb-2">50</div>
                        <p class="text-muted mb-4">créditos</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2">✓ 50 gerações de anúncios</li>
                            <li class="mb-2">✓ Anúncios para Portais</li>
                            <li class="mb-2">✓ Anúncios para Instagram</li>
                            <li class="mb-2">✓ Anúncios para WhatsApp</li>
                            <li class="mb-2">✓ Ficha Técnica em PDF</li>
                            <li class="mb-2">✓ Suporte prioritário</li>
                            <li class="mb-2">✓ Logo personalizada no PDF</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary w-100 py-3 fw-semibold">
                            Adquirir
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <p class="text-muted small">
                Seu saldo atual: <strong class="text-primary">{{ auth()->user()->credits }} créditos</strong>
            </p>
        </div>
    </div>
</div>
@endsection