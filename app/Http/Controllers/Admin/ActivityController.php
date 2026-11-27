<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.Activity.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $data = $this->validateActivity($request);

        $images = $data['images'];
        unset($data['images']);

        if ($images) {
            $data['image_paths'] = array_map(
                fn ($image) => $image->store('activities', 'public'),
                $images
            );
        }

        Activity::create($data);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, $activity)
    {
        $model = $activity instanceof Activity
            ? $activity
            : Activity::findOrFail($activity);

        $data = $this->validateActivity($request);
        $images = $data['images'];
        unset($data['images']);

        if ($images) {
            $oldImagePaths = $model->allImagePaths();
            $data['image_paths'] = array_map(
                fn ($image) => $image->store('activities', 'public'),
                $images
            );
            $data['image_path'] = null;
        } else {
            $oldImagePaths = [];
        }

        $model->update($data);

        foreach ($oldImagePaths as $oldImagePath) {
            if (Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }
        }

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy($activity)
    {
        $model = $activity instanceof Activity
            ? $activity
            : Activity::findOrFail($activity);

        foreach ($model->allImagePaths() as $imagePath) {
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        }

        $model->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validateActivity(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'year_or_date' => 'nullable|string|max:100',
            'description' => 'required|string|max:3000',
            'sort_order' => 'nullable|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        return [
            'title' => trim($validated['title']),
            'organization' => isset($validated['organization']) && trim($validated['organization']) !== ''
                ? trim($validated['organization'])
                : null,
            'year_or_date' => isset($validated['year_or_date']) && trim($validated['year_or_date']) !== ''
                ? trim($validated['year_or_date'])
                : null,
            'description' => trim($validated['description']),
            'sort_order' => $validated['sort_order'] ?? 0,
            'images' => $validated['images'] ?? [],
        ];
    }
}