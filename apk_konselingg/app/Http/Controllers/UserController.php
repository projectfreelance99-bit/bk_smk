<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ServerSideDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('draw')) {
            return ServerSideDataTable::response(
                $request,
                User::query(),
                [
                    null,
                    null,
                    'users.nama',
                    'users.username',
                    [
                        'search' => function ($query, string $value) {
                            $roles = [
                                'Administrator' => 'admin',
                                'Guru BK' => 'guru_bk',
                                'Wali Kelas' => 'wali_kelas',
                            ];

                            $query->where('users.role', $roles[$value] ?? $value);
                        },
                        'order' => 'users.role',
                    ],
                    'users.no_hp',
                    null,
                ],
                function ($query, string $search) {
                    $query->where('users.nama', 'like', '%'.$search.'%')
                        ->orWhere('users.username', 'like', '%'.$search.'%')
                        ->orWhere('users.role', 'like', '%'.$search.'%')
                        ->orWhere('users.no_hp', 'like', '%'.$search.'%');
                },
                'admin.user.index',
                'users',
                [],
                'users.id'
            );
        }

        $users = collect();

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|string|min:5',
            'role' => 'required|in:admin,guru_bk,wali_kelas',
            'no_hp' => 'nullable|string|max:20',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,'.$id,
            'password' => 'nullable|string|min:5',
            'role' => 'required|in:admin,guru_bk,wali_kelas',
            'no_hp' => 'nullable|string|max:20',
        ]);

        if ($validated['role'] !== 'wali_kelas' && $user->kelasWali()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'Role tidak dapat diubah karena user masih menjadi wali kelas. Pindahkan wali kelas pada data kelas terlebih dahulu.',
            ]);
        }

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if ((int) $id === (int) Auth::id()) {
            return redirect()
                ->route('admin.user.index')
                ->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil dihapus.');
    }
}
