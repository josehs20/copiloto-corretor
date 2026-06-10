@extends('admin.layouts.app')

@section('title', 'Gerenciar Usuários')

@section('content')
<div class="card border-0 shadow-soft">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <h5 class="fw-bold mb-0">Todos os Usuários</h5>
        </div>

        <div class="table-responsive">
            <table id="users-table" class="table table-hover align-middle display responsive nowrap" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>CRECI</th>
                        <th>WhatsApp</th>
                        <th>Função</th>
                        <th>Créditos</th>
                        <th>Cadastro</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->creci ?? '-' }}</td>
                        <td>{{ $user->whatsapp ?? '-' }}</td>
                        <td>
                            @if($user->role === 'admin')
                            <span class="badge bg-dark">Admin</span>
                            @else
                            <span class="badge bg-secondary">Corretor</span>
                            @endif
                        </td>
                        <td data-order="{{ $user->credits }}">
                            <span class="fw-bold {{ $user->credits > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $user->credits }}
                            </span>
                        </td>
                        <td data-order="{{ $user->created_at->timestamp }}">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                    Gerenciar
                                </a>
                                @if($user->role !== 'admin')
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Excluir este usuário e todos os seus anúncios?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#users-table').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        responsive: true,
        pageLength: 15,
        order: [[6, 'desc']],
        columnDefs: [
            { targets: [7], orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush