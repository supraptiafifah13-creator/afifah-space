<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
        $categoryCounts = array_fill_keys(array_keys(Project::CATEGORY_LABELS), 0);

        foreach ($projects as $project) {
            foreach ($project->categories ?? [] as $category) {
                if (array_key_exists($category, $categoryCounts)) {
                    $categoryCounts[$category]++;
                }
            }
        }

        return view('admin.Project.index', [
            'projects' => $projects,
            'categoryOptions' => Project::CATEGORY_LABELS,
            'categoryCounts' => $categoryCounts,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->prepareProjectData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio/projects', 'public');
        }

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project Experience berhasil ditambahkan.');
    }

    public function update(Request $request, $project)
    {
        $model = $project instanceof Project
            ? $project
            : Project::findOrFail($project);

        $oldImagePath = $model->image_path;
        $data = $this->prepareProjectData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio/projects', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $model->update($data);

        if ($oldImagePath && ($request->hasFile('image') || $request->boolean('remove_image'))
            && Storage::disk('public')->exists($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project Experience berhasil diperbarui.');
    }

    public function destroy($project)
    {
        $model = $project instanceof Project
            ? $project
            : Project::findOrFail($project);

        if ($model->image_path && Storage::disk('public')->exists($model->image_path)) {
            Storage::disk('public')->delete($model->image_path);
        }

        $model->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project Experience berhasil dihapus.');
    }

    private function prepareProjectData(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'role' => 'required|string|max:255',
            'categories' => 'required|array|min:1',
            'categories.*' => ['required', 'string', 'distinct', Rule::in(array_keys(Project::CATEGORY_LABELS))],
            'badge_label' => 'nullable|string|max:80',
            'summary' => 'required|string',
            'tech_stack' => 'required|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
            'highlights' => 'nullable|string',
            'highlight_items' => 'nullable|array',
            'highlight_items.*' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'nullable|boolean',
        ]);
        $categories = array_values(array_unique($validated['categories']));

        // Rapikan daftar teknologi (dipisahkan koma)
        $techList = array_values(array_filter(
            array_map('trim', explode(',', (string) $validated['tech_stack'])),
            fn ($t) => $t !== ''
        ));
        $techStackClean = implode(', ', $techList);

        // Rapikan poin highlights (1 baris = 1 poin)
        if (!empty($validated['highlight_items'])) {
            $lines = array_values(array_filter(
                array_map(fn ($item) => trim((string) $item), $validated['highlight_items']),
                fn ($item) => $item !== ''
            ));
            $highlightsText = implode("\n", $lines);
        } else {
            $rawLines = preg_split('/\r\n|\r|\n/u', (string) ($validated['highlights'] ?? '')) ?: [];
            $lines = array_values(array_filter(
                array_map(fn ($item) => trim($item), $rawLines),
                fn ($item) => $item !== ''
            ));
            $highlightsText = implode("\n", $lines);
        }

        if ($highlightsText === '') {
            $request->validate([
                'highlights_required_check' => 'required',
            ], [
                'highlights_required_check.required' => 'Minimal satu poin detail / highlights wajib diisi.',
            ]);
        }

        return [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'role' => $validated['role'],
            'category' => $categories[0],
            'categories' => $categories,
            'badge_label' => $validated['badge_label'] ?? null,
            'summary' => $validated['summary'],
            'tech_stack' => $techStackClean,
            'highlights' => $highlightsText,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}