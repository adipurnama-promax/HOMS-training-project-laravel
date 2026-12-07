<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AreaController extends Controller
{
    public function index()
    {
        return view('areas.index', ['areas' => Area::with(['parent', 'department'])->withCount('incidents')->orderBy('name')->paginate(20)]);
    }

    public function create()
    {
        return view('areas.form', ['area' => new Area(), 'areas' => Area::orderBy('name')->get(), 'departments' => Department::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['qr_token'] = Str::random(48);
        $area = Area::create($data);
        $this->audit($request, 'area', 'create:'.$area->id);
        return redirect()->route('areas.index')->with('success', 'Area berhasil dibuat. QR/link laporan sudah tersedia.');
    }

    public function edit(Area $area)
    {
        return view('areas.form', ['area' => $area, 'areas' => Area::whereKeyNot($area->id)->orderBy('name')->get(), 'departments' => Department::where('is_active', true)->orderBy('name')->get()]);
    }

    public function update(Request $request, Area $area)
    {
        $data = $this->validated($request, $area);
        if (($data['parent_id'] ?? null) == $area->id) return back()->withErrors(['parent_id' => 'Area tidak boleh menjadi induk dirinya sendiri.'])->withInput();
        $area->update($data);
        $this->audit($request, 'area', 'update:'.$area->id);
        return redirect()->route('areas.index')->with('success', 'Area berhasil diperbarui.');
    }

    public function destroy(Request $request, Area $area)
    {
        if ($area->incidents()->exists() || $area->children()->exists()) return back()->withErrors(['delete' => 'Area memiliki laporan atau sub-area. Nonaktifkan area, jangan hapus.']);
        $area->delete();
        $this->audit($request, 'area', 'delete:'.$area->id);
        return back()->with('success', 'Area dihapus.');
    }

    private function validated(Request $request, ?Area $area = null): array
    {
        return $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:areas,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'code' => ['required', 'string', 'max:50', Rule::unique('areas', 'code')->ignore($area?->id)],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['Gedung', 'Lantai', 'Ruang', 'Area'])],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }

    private function audit(Request $request, string $module, string $action): void
    {
        ActivityLog::create(['user_id' => $request->user()->id, 'module' => $module, 'action' => $action, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]);
    }
}
