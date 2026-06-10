<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('creci', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return view('admin.users.index', compact('users', 'search'));
    }

    public function edit(User $user)
    {
        $properties = Property::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('admin.users.edit', compact('user', 'properties'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'creci' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'credits' => 'required|integer|min:0',
            'role' => 'required|in:client,admin',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Não é possível excluir um administrador.');
        }

        $user->properties()->delete();
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuário excluído com sucesso.');
    }
}