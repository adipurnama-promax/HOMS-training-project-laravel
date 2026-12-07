<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index() { return view('departments.index', ['departments' => Department::withCount(['users', 'areas', 'categories', 'workOrders'])->orderBy('name')->paginate(20)]); }
    public function create() { return view('departments.form', ['department' => new Department()]); }
    public function store(Request $request) { $department = Department::create($this->validated($request)); $this->audit($request, 'department', 'create:'.$department->id); return redirect()->route('departments.index')->with('success', 'Departemen berhasil dibuat.'); }
    public function edit(Department $department) { return view('departments.form', compact('department')); }
    public function update(Request $request, Department $department) { $department->update($this->validated($request, $department)); $this->audit($request, 'department', 'update:'.$department->id); return redirect()->route('departments.index')->with('success', 'Departemen berhasil diperbarui.'); }
    public function destroy(Request $request, Department $department)
    {
        if ($department->users()->exists() || $department->areas()->exists() || $department->categories()->exists() || $department->workOrders()->exists()) return back()->withErrors(['delete' => 'Departemen sudah digunakan. Ubah status menjadi nonaktif agar riwayat tetap utuh.']);
        $department->delete(); $this->audit($request, 'department', 'delete:'.$department->id); return back()->with('success', 'Departemen dihapus.');
    }
    private function validated(Request $request, ?Department $department = null): array
    {
        return $request->validate(['code' => ['required', 'string', 'max:50', Rule::unique('departments', 'code')->ignore($department?->id)], 'name' => ['required', 'string', 'max:150'], 'description' => ['nullable', 'string', 'max:2000'], 'is_active' => ['nullable', 'boolean']]) + ['is_active' => $request->boolean('is_active')];
    }
    private function audit(Request $request, string $module, string $action): void { ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]); }
}
