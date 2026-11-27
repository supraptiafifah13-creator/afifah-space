<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use Illuminate\Http\Request;

class CompetencyController extends Controller
{
    public function index()
    {
        $competencies = Competency::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.Competency.index', compact('competencies'));
    }

    public function store(Request $request)
    {
        $data = $this->prepareCompetencyData($request);

        Competency::create($data);

        return redirect()
            ->route('admin.competencies.index')
            ->with('success', 'Competency berhasil ditambahkan.');
    }

    public function update(Request $request, $competency)
    {
        $model = $competency instanceof Competency
            ? $competency
            : Competency::findOrFail($competency);

        $data = $this->prepareCompetencyData($request);

        $model->update($data);

        return redirect()
            ->route('admin.competencies.index')
            ->with('success', 'Competency berhasil diperbarui.');
    }

    public function destroy($competency)
    {
        $model = $competency instanceof Competency
            ? $competency
            : Competency::findOrFail($competency);

        $model->delete();

        return redirect()
            ->route('admin.competencies.index')
            ->with('success', 'Competency berhasil dihapus.');
    }

    private function prepareCompetencyData(Request $request): array
    {
        $validated = $request->validate([
            'category_title' => 'required|string|max:255',
            'type' => 'required|in:technical,soft',
            'sort_order' => 'nullable|integer|min:0',
            'skills' => 'nullable|string|max:2000',
            'skill_items' => 'nullable|array',
            'skill_items.*' => 'nullable|string|max:2000',
        ]);

        if (!empty($validated['skill_items'])) {
            $list = array_values(array_filter(
                array_map(fn ($item) => trim((string) $item), $validated['skill_items']),
                fn ($item) => $item !== ''
            ));
            $skillsClean = implode(', ', $list);
        } else {
            $raw = preg_split('/\s*,\s*|\r\n|\r|\n/u', (string) ($validated['skills'] ?? '')) ?: [];
            $list = array_values(array_filter(
                array_map(fn ($item) => trim($item), $raw),
                fn ($item) => $item !== ''
            ));
            $skillsClean = implode(', ', $list);
        }

        if ($skillsClean === '') {
            $request->validate([
                'skills_required_check' => 'required',
            ], [
                'skills_required_check.required' => 'Minimal satu skill / kompetensi wajib diisi.',
            ]);
        }

        validator(
            ['skills_combined' => $skillsClean],
            ['skills_combined' => 'max:2000'],
            ['skills_combined.max' => 'Total daftar skill maksimal 2.000 karakter.']
        )->validate();

        return [
            'category_title' => $validated['category_title'],
            'type' => $validated['type'],
            'skills' => $skillsClean,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}