<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Department;
use App\Models\ServiceLevelAgreement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index() { return view('categories.index', ['categories' => Category::with(['department', 'sla'])->withCount('incidents')->orderBy('name')->paginate(20)]); }
    public function create() { return view('categories.form', ['category' => new Category(), 'departments' => Department::where('is_active', true)->orderBy('name')->get(), 'slas' => ServiceLevelAgreement::orderBy('name')->get()]); }
    public function store(Request $request) { $category = Category::create($this->validated($request)); $this->audit($request, 'category', 'create:'.$category->id); return redirect()->route('categories.index')->with('success', 'Kategori berhasil dibuat.'); }
    public function edit(Category $category) { return view('categories.form', ['category' => $category, 'departments' => Department::where('is_active', true)->orderBy('name')->get(), 'slas' => ServiceLevelAgreement::orderBy('name')->get()]); }
    public function update(Request $request, Category $category) { $category->update($this->validated($request, $category)); $this->audit($request, 'category', 'update:'.$category->id); return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.'); }
    public function destroy(Request $request, Category $category) { if ($category->incidents()->exists()) return back()->withErrors(['delete' => 'Kategori telah digunakan di laporan. Nonaktifkan kategori.']); $category->delete(); $this->audit($request, 'category', 'delete:'.$category->id); return back()->with('success', 'Kategori dihapus.'); }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'sla_id' => ['nullable', 'integer', 'exists:slas,id'],
            'code' => ['required', 'string', 'max:50', Rule::unique('categories', 'code')->ignore($category?->id)],
            'name' => ['required', 'string', 'max:150'], 'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:30'], 'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
    private function audit(Request $request, string $module, string $action): void { ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]); }
}
