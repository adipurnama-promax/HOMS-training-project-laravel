<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Category;
use App\Models\Department;
use App\Models\IncidentPriority;
use App\Models\IncidentStatus;
use App\Models\Role;
use App\Models\ServiceLevelAgreement;
use App\Models\User;
use App\Models\WorkOrderStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class HomsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['admin','Administrator'], ['manager','Manager'], ['supervisor','Supervisor'], ['petugas','Petugas'], ['pegawai','Pegawai']] as [$name, $label]) {
            Role::firstOrCreate(['name' => $name], ['label' => $label, 'description' => 'Role '.$label, 'is_active' => true]);
        }
        foreach ([['Menunggu Verifikasi'], ['Terverifikasi'], ['Dalam Penanganan'], ['Selesai'], ['Ditolak'], ['Ditutup']] as [$name]) IncidentStatus::firstOrCreate(['name' => $name]);
        foreach ([['Ditugaskan'], ['Diterima'], ['Dalam Proses'], ['Menunggu Verifikasi'], ['Selesai'], ['Dibatalkan']] as [$name]) WorkOrderStatus::firstOrCreate(['name' => $name]);
        foreach ([['Rendah','success'], ['Sedang','info'], ['Tinggi','warning'], ['Darurat','danger']] as [$name, $color]) IncidentPriority::firstOrCreate(['name' => $name], ['color' => $color, 'description' => 'Prioritas '.$name]);
        $dept = Department::firstOrCreate(['code' => 'UMUM'], ['name' => 'Umum / Fasilitas', 'description' => 'Departemen default', 'is_active' => true]);
        $sla = ServiceLevelAgreement::firstOrCreate(['name' => 'SLA Standar'], ['response_minutes' => 60, 'resolution_minutes' => 1440, 'description' => 'SLA awal; sesuaikan dengan kebijakan rumah sakit.']);
        Category::firstOrCreate(['code' => 'KEBERSIHAN'], ['department_id' => $dept->id, 'sla_id' => $sla->id, 'name' => 'Kebersihan', 'icon' => 'broom', 'color' => 'success', 'is_active' => true]);
        Category::firstOrCreate(['code' => 'TEKNIS'], ['department_id' => $dept->id, 'sla_id' => $sla->id, 'name' => 'Kerusakan Teknis', 'icon' => 'wrench', 'color' => 'warning', 'is_active' => true]);
        Category::firstOrCreate(['code' => 'LAINNYA'], ['department_id' => $dept->id, 'sla_id' => $sla->id, 'name' => 'Lainnya', 'icon' => 'clipboard', 'color' => 'secondary', 'is_active' => true]);

        if (!User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->exists()) {
            $email = config('homs.admin_email'); $password = config('homs.admin_password');
            if (!$email || !$password || strlen($password) < 10) throw new RuntimeException('Atur HOMS_ADMIN_EMAIL dan HOMS_ADMIN_PASSWORD (minimal 10 karakter) di .env sebelum menjalankan db:seed.');
            User::create(['name' => config('homs.admin_name', 'Administrator HOMS'), 'email' => $email, 'password' => Hash::make($password), 'role_id' => Role::where('name', 'admin')->value('id'), 'department_id' => $dept->id, 'employee_number' => 'ADMIN-001', 'position' => 'Administrator', 'is_active' => true, 'email_verified_at' => now()]);
        }

        // A demo area is optional. Enable only if explicitly requested to avoid fake production records.
        if (config('homs.seed_demo_area', false)) Area::firstOrCreate(['code' => 'DEMO-AREA'], ['name' => 'Area Demo (ganti)', 'type' => 'Area', 'department_id' => $dept->id, 'qr_token' => Str::random(48), 'is_active' => true]);
    }
}
