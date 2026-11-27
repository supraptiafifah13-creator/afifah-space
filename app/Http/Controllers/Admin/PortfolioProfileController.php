<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioProfileController extends Controller
{
    public function index()
    {
        $profile = PortfolioProfile::first();

        return view('admin.PortfolioProfile.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProfile($request);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('portfolio', 'public');
        }

        if ($request->hasFile('cv')) {
            $data['cv_path'] = $request->file('cv')->store('portfolio/cv', 'public');
        }

        unset($data['photo'], $data['cv']);

        PortfolioProfile::create($data);

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil & IPK berhasil dibuat.');
    }

    public function update(Request $request, PortfolioProfile $profile)
    {
        $data = $this->validateProfile($request);

        if ($request->hasFile('photo')) {
            if ($profile->photo_path && Storage::disk('public')->exists($profile->photo_path)) {
                Storage::disk('public')->delete($profile->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('portfolio', 'public');
        }

        if ($request->hasFile('cv')) {
            $newCvPath = $request->file('cv')->store('portfolio/cv', 'public');

            if ($profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
                Storage::disk('public')->delete($profile->cv_path);
            }

            $data['cv_path'] = $newCvPath;
        }

        unset($data['photo'], $data['cv']);

        $profile->update($data);

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil & IPK berhasil diperbarui.');
    }

    public function destroy(PortfolioProfile $profile)
    {
        if ($profile->photo_path && Storage::disk('public')->exists($profile->photo_path)) {
            Storage::disk('public')->delete($profile->photo_path);
        }

        if ($profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
            Storage::disk('public')->delete($profile->cv_path);
        }

        $profile->delete();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Data profil berhasil dihapus.');
    }

    private function validateProfile(Request $request): array
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'short_name' => 'required|string|max:120',
            'headline_role' => 'required|string|max:255',
            'gpa' => 'required|string|max:50',
            'education_degree' => 'required|string|max:255',
            'education_school' => 'required|string|max:255',
            'education_years' => 'nullable|string|max:120',
            'summary' => 'required|string',
            'about_paragraph_1' => 'required|string',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'github_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'languages' => 'required_without:languages_text|array|min:1',
            'languages.*' => 'required|string|max:255',
            'languages_text' => 'required_without:languages|nullable|string',
            'photo' => 'nullable|image|max:3072',
            'cv' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if (isset($data['languages'])) {
            $data['languages_text'] = implode("\n", array_map('trim', $data['languages']));
            unset($data['languages']);
        } else {
            $languages = preg_split('/\s*·\s*|\r\n|\r|\n/u', trim($data['languages_text']), -1, PREG_SPLIT_NO_EMPTY);
            $data['languages_text'] = implode("\n", array_map('trim', $languages));
        }

        return $data;
    }
}