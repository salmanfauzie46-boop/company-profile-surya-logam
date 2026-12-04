<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use HandlesUpload;

    public function edit()
    {
        return view('admin.profile.form', ['profile' => CompanyProfile::firstOrFail()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'tagline' => ['required', 'string', 'max:200'],
            'about' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'founded_year' => ['required', 'digits:4'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'regex:/^08[0-9\-]{8,15}$/'],
            'website' => ['required', 'string', 'max:100'],
            'nib' => ['required', 'string', 'max:50'],
            'sppkp' => ['required', 'string', 'max:100'],
        ], $this->messages, $this->names);

        CompanyProfile::firstOrFail()->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil perusahaan berhasil diubah.');
    }
}
