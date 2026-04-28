<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'client')
            ->withCount('consultas')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $consultas    = $user->consultas()->latest()->paginate(20);
        $transacoes   = $user->creditTransactions()->latest()->paginate(20);

        return view('admin.users.show', compact('user', 'consultas', 'transacoes'));
    }

    public function addCredits(Request $request, User $user)
    {
        $request->validate([
            'amount'      => 'required|integer|min:100',
            'description' => 'required|string|max:255',
        ]);

        $user->addCredits($request->integer('amount'), $request->input('description'), 'admin_manual');

        return back()->with('success', 'Créditos adicionados: R$ ' . number_format($request->integer('amount') / 100, 2, ',', '.'));
    }

    public function toggleActive(User $user)
    {
        $user->update(['active' => !$user->active]);
        return back()->with('success', 'Status do cliente atualizado.');
    }
}
