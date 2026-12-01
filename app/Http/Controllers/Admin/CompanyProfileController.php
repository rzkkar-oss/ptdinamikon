<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::first() ?? new CompanyProfile(config('company'));
        return view('admin.company.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'vision' => ['nullable', 'string', 'max:3000'],
            'mission' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
        ]);
        CompanyProfile::updateOrCreate(['id' => 1], $data);
        return back()->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function destroy()
    {
        CompanyProfile::query()->delete();
        return redirect()->route('admin.company.edit')->with('success', 'Data profil dihapus. Situs kembali memakai nilai bawaan config/company.php.');
    }
}
