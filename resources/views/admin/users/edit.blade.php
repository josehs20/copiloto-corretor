@extends('admin.layouts.app')

@section('title', 'Editar Usuário - ' . $user->name)

@section('content')
<div class="row g-4">
    <!-- Edit User Form -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-soft">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Dados do Usuário</h5>
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="creci" class="form-label">CRECI</label>
                            <input type="text" id="creci" name="creci" class="form-control" value="{{ old('creci', $user->creci) }}">
                        </div>
                        <div class="col-sm-6">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="{{ old('whatsapp', $user->whatsapp) }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="credits" class="form-label fw-bold text-primary">Créditos</label>
                            <input type="number" id="credits" name="credits" class="form-control form-control-lg @error('credits') is-invalid @enderror" value="{{ old('credits', $user->credits) }}" min="0" required>
                            @error('credits')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Altere manualmente para ajustar o saldo.</div>
                        </div>
                        <div class="col-sm-6">
                            <label for="role" class="form-label">Função</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
                                <option value="client" {{ $user->role === 'client' ? 'selected' : '' }}>Corretor</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Properties History -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-soft">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Histórico de Anúncios</h5>
                <p class="text-muted small mb-3">Total: {{ $properties->count() }} anúncios gerados</p>

                @if($properties->count() > 0)
                <div class="table-responsive">
                    <table id="history-table" class="table table-sm align-middle display responsive nowrap" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>Input</th>
                                <th>Portal</th>
                                <th>Instagram</th>
                                <th>WhatsApp</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($properties as $property)
                            <tr>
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
                <p class="text-muted text-center py-4">Nenhum anúncio gerado por este usuário.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#history-table').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        responsive: true,
        pageLength: 10,
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [1,2,3], orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush