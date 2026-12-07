<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index() { return view('users.index', ['users' => User::with(['role', 'department'])->orderBy('name')->paginate(20)]); }
    public function create() { return view('users.form', ['staff' => new User(), 'roles' => Role::where('is_active', true)->orderBy('label')->get(), 'departments' => Department::where('is_active', true)->orderBy('name')->get()]); }
    public function store(Request $request)
    {
        $data = $this->validated($request, null, true);
        $user = User::create($data);
        $this->audit($request, 'user', 'create:'.$user->id);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dibuat.');
    }
    public function edit(User $user) { return view('users.form', ['staff' => $user, 'roles' => Role::where('is_active', true)->orderBy('label')->get(), 'departments' => Department::where('is_active', true)->orderBy('name')->get()]); }
    public function update(Request $request, User $user)
    {
        if ($request->user()->id === $user->id && !$request->boolean('is_active')) return back()->withErrors(['is_active' => 'Akun yang sedang digunakan tidak boleh menonaktifkan dirinya sendiri.'])->withInput();
        $user->update($this->validated($request, $user, false));
        $this->audit($request, 'user', 'update:'.$user->id);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }
    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun yang sedang dipakai.']);
        $user->update(['is_active' => false]);
        $this->audit($request, 'user', 'deactivate:'.$user->id);
        return back()->with('success', 'Pengguna dinonaktifkan. Riwayat transaksi tetap dipertahankan.');
    }
    private function validated(Request $request, ?User $user, bool $creating): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role_id' => ['required', 'integer', 'exists:roles,id'], 'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employee_number' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_number')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'], 'position' => ['nullable', 'string', 'max:100'], 'is_active' => ['nullable', 'boolean'],
        ];
        $rules['password'] = $creating ? ['required', 'string', 'min:10', 'confirmed'] : ['nullable', 'string', 'min:10', 'confirmed'];
        $data = $request->validate($rules);
        if (empty($data['password'])) unset($data['password']); else $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
    private function audit(Request $request, string $module, string $action): void { ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]); }
}
