@extends('admin.layouts.app')

@section('title', 'Dashboard Administrativo')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-label">Total de Usuários</div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="d-flex gap-2 mt-2 small">
                <span class="text-primary">{{ $totalAdmins }} admin</span>
                <span class="text-muted">·</span>
                <span class="text-muted">{{ $totalClients }} corretores</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-label">Anúncios Gerados</div>
            <div class="stat-value">{{ $totalProperties }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.5 4.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1zm0 3h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1zm0 3h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-label">Créditos no Sistema</div>
            <div class="stat-value">{{ $totalCredits }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.5 2.687c.69-.444 1.513-.498 2.342-.316 2.024.444 3.364 2.337 3.364 4.66 0 2.598-2.137 4.909-5.206 6.197a.5.5 0 0 1-.322 0C5.137 11.94 3 9.628 3 7.032c0-2.323 1.34-4.216 3.364-4.66.83-.182 1.653-.128 2.342.316L8 2.687l.5.313.5-.313zM6.481 3.07c-1.56.345-2.702 1.87-2.702 3.746 0 2.122 1.727 3.978 4.221 4.96 2.494-.982 4.221-2.838 4.221-4.96 0-1.876-1.142-3.401-2.702-3.746L8 5.793 6.481 3.07z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-label">Média Créditos/Usuário</div>
            <div class="stat-value">{{ $totalUsers > 0 ? round($totalCredits / $totalUsers, 1) : 0 }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Últimas Gerações</h5>
        @if($latestProperties->count() > 0)
        <div class="table-responsive">
            <table id="properties-table" class="table table-hover align-middle display responsive nowrap" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>Usuário</th>
                        <th>E-mail</th>
                        <th>Input</th>
                        <th>Portal</th>
                        <th>Instagram</th>
                        <th>WhatsApp</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestProperties as $property)
                    <tr>
                        <td>{{ $property->user->name }}</td>
                        <td>{{ $property->user->email }}</td>
                        <td>{{ $property->raw_input }}</td>
                        <td>{{ $property->portal_text ? '✓' : '—' }}</td>
                        <td>{{ $property->instagram_text ? '✓' : '—' }}</td>
                        <td>{{ $property->whatsapp_text ? '✓' : '—' }}</td>
                        <td data-order="{{ $property->created_at->timestamp }}">{{ $property->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted text-center py-4">Nenhum anúncio gerado ainda.</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#properties-table').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        responsive: true,
        pageLength: 10,
        order: [[6, 'desc']],
        columnDefs: [
            { targets: [1,2], visible: false },
            { targets: [3,4,5], orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush