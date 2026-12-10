<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $search = trim((string) $request->query('search', ''));
        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('username', 'like', "%{$search}%")
                        ->orWhere('fullname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('fullname')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        User::create($validated);

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $user = User::findOrFail($id);
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['nullable', 'string', 'min:4', 'confirmed'],
        ]);

        $user->username = $validated['username'];
        $user->fullname = $validated['fullname'];
        $user->email = $validated['email'];
        $user->address = $validated['address'] ?? null;
        $user->role = $validated['role'];
        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        return back()->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $user = User::findOrFail($id);
        if ($request->user()->is($user)) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}
