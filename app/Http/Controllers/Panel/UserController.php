<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\StaffLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $search = trim((string) $request->query('search', ''));

        $query = User::latest('id');

        if (in_array($role, ['admin', 'staff', 'user'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'staff' => User::where('role', 'staff')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('panel.users.index', compact('users', 'role', 'search', 'counts'));
    }

    public function create()
    {
        return view('panel.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'staff', 'user'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        StaffLog::record(
            'tambah_user',
            "Menambahkan akun {$user->role}: {$user->name} ({$user->email}, ID: {$user->id})."
        );

        return redirect()->route('panel.users.index')
            ->with('success', "Akun \"{$user->name}\" ({$user->role}) berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('panel.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'staff', 'user'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri yang sedang login.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
        ];

        $passwordResetNote = '';
        if ($request->filled('password')) {
            $data['password'] = $validated['password'];
            $passwordResetNote = ' (termasuk reset password)';
        }

        $user->update($data);

        StaffLog::record(
            'edit_user',
            "Mengubah akun {$user->role}: {$user->name} ({$user->email}, ID: {$user->id}){$passwordResetNote}."
        );

        return redirect()->route('panel.users.index')
            ->with('success', "Akun \"{$user->name}\" berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('panel.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $name = $user->name;
        $email = $user->email;
        $role = $user->role;
        $id = $user->id;

        $user->delete();

        StaffLog::record(
            'hapus_user',
            "Menghapus akun {$role}: {$name} ({$email}, ID: {$id})."
        );

        return redirect()->route('panel.users.index')
            ->with('success', "Akun \"{$name}\" berhasil dihapus.");
    }
}
