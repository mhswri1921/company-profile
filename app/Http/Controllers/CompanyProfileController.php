<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $company = CompanyProfile::first();

        if (!$company) {
            $company = new CompanyProfile();
        }

        return view('admin.company-profile.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'about' => 'required|string',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',

            // Logo
            'logo' => 'nullable|file|mimetypes:image/jpeg,image/png,image/svg+xml|max:2048',
        ], [
            'logo.file' => 'File logo tidak valid.',
            'logo.mimetypes' => 'Logo harus berformat JPG, JPEG, PNG, atau SVG.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $company = CompanyProfile::first();

        if (!$company) {
            $company = new CompanyProfile();
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Logo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');

            // Hapus logo lama jika ada
            if (
                !empty($company->logo) &&
                Storage::disk('public')->exists($company->logo)
            ) {
                Storage::disk('public')->delete($company->logo);
            }

            // Simpan logo baru ke storage/app/public/logos
            $company->logo = $logo->store('logos', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan Data Company Profile
        |--------------------------------------------------------------------------
        */

        $company->company_name = $validated['company_name'];
        $company->email = $validated['email'];
        $company->phone = $validated['phone'];
        $company->address = $validated['address'];
        $company->about = $validated['about'];
        $company->history = $validated['history'] ?? null;
        $company->vision = $validated['vision'] ?? null;
        $company->mission = $validated['mission'] ?? null;

        $company->save();

        return redirect()
            ->route('company-profile.edit')
            ->with('success', 'Company Profile berhasil diperbarui!');
    }
}