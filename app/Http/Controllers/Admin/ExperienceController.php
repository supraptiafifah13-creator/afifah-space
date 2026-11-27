<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.Experience.index', compact('experiences'));
    }

    public function store(Request $request)
    {
        $data = $this->prepareExperienceData($request);

        Experience::create($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience berhasil ditambahkan.');
    }

    public function update(Request $request, $experience)
    {
        $model = $experience instanceof Experience
            ? $experience
            : Experience::findOrFail($experience);

        $data = $this->prepareExperienceData($request);

        $model->update($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience berhasil diperbarui.');
    }

    public function destroy($experience)
    {
        $model = $experience instanceof Experience
            ? $experience
            : Experience::findOrFail($experience);

        $model->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience berhasil dihapus.');
    }

    private function prepareExperienceData(Request $request): array
    {
        $validated = $request->validate([
            'role' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'period' => 'required|string|max:120',
            'sort_order' => 'nullable|integer|min:0',
            'responsibilities' => 'nullable|string',
            'responsibilities_items' => 'nullable|array',
            'responsibilities_items.*' => 'nullable|string|max:2000',
        ]);

        if (!empty($validated['responsibilities_items'])) {
            $lines = array_values(array_filter(
                array_map(fn ($item) => trim((string) $item), $validated['responsibilities_items']),
                fn ($item) => $item !== ''
            ));
            $responsibilitiesText = implode("\n", $lines);
        } else {
            $rawLines = preg_split('/\r\n|\r|\n/u', (string) ($validated['responsibilities'] ?? '')) ?: [];
            $lines = array_values(array_filter(
                array_map(fn ($item) => trim($item), $rawLines),
                fn ($item) => $item !== ''
            ));
            $responsibilitiesText = implode("\n", $lines);
        }

        if ($responsibilitiesText === '') {
            $request->validate([
                'responsibilities_required_check' => 'required',
            ], [
                'responsibilities_required_check.required' => 'Minimal satu poin tanggung jawab wajib diisi.',
            ]);
        }

        return [
            'role' => $validated['role'],
            'organization' => $validated['organization'],
            'period' => $validated['period'],
            'responsibilities' => $responsibilitiesText,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}