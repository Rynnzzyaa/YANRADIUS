<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'pageTitle' => 'Pengaturan Sistem, Template WA & Role User',
            'settings' => SystemSetting::pluck('value', 'key')->toArray(),
            'templates' => WhatsappTemplate::orderBy('id')->get(),
            'users' => User::orderBy('id')->get(),
        ]);
    }

    public function updateGeneral(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'company_phone' => ['required', 'string', 'max:40'],
            'company_address' => ['required', 'string', 'max:255'],
            'default_ppn_percent' => ['required', 'numeric', 'min:0', 'max:30'],
            'isolir_redirect_url' => ['required', 'url', 'max:255'],
        ]);

        foreach ($data as $key => $val) {
            SystemSetting::setValue($key, (string) $val);
        }

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function updateTemplate(Request $request, WhatsappTemplate $template)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1500'],
        ]);

        $template->update([
            'body' => $data['body'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Template WhatsApp '{$template->name}' diperbarui.");
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:super_admin,noc_teknisi,kasir_billing'],
            'shift_name' => ['required', 'string', 'max:64'],
            'shift_hours' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['shift_location'] = 'Kantor Pusat NusaLink';
        $data['checkin_time'] = now()->format('H:i') . ' WIB';
        $data['attendance_status'] = 'Hadir · Tepat Waktu';

        User::create($data);
        return back()->with('success', "Akun operator {$data['name']} berhasil dibuat.");
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:super_admin,noc_teknisi,kasir_billing'],
        ]);

        $user->update(['role' => $data['role']]);
        return back()->with('success', "Role {$user->name} diubah ke {$user->roleLabel()}.");
    }
}
