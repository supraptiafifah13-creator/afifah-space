<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.Achievement.index', compact('achievements'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAchievement($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio/achievements', 'public');
        }

        Achievement::create($data);

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement / Certification berhasil ditambahkan.');
    }

    public function update(Request $request, $achievement)
    {
        $model = $achievement instanceof Achievement
            ? $achievement
            : Achievement::findOrFail($achievement);

        $oldImagePath = $model->image_path;
        $data = $this->validateAchievement($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio/achievements', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $model->update($data);

        if ($oldImagePath && ($request->hasFile('image') || $request->boolean('remove_image'))
            && Storage::disk('public')->exists($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement / Certification berhasil diperbarui.');
    }

    public function destroy($achievement)
    {
        $model = $achievement instanceof Achievement
            ? $achievement
            : Achievement::findOrFail($achievement);

        if ($model->image_path && Storage::disk('public')->exists($model->image_path)) {
            Storage::disk('public')->delete($model->image_path);
        }

        $model->delete();

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement / Certification berhasil dihapus.');
    }

    private function validateAchievement(Request $request): array
    {
        $validated = $request->validate([
            'type' => 'required|in:achievement,certification,training',
            'title' => 'required|string|max:255',
            'year_or_tag' => 'nullable|string|max:100',
            'description' => 'required|string|max:3000',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'nullable|boolean',
        ]);

        return [
            'type' => $validated['type'],
            'title' => trim($validated['title']),
            'year_or_tag' => isset($validated['year_or_tag']) && trim($validated['year_or_tag']) !== ''
                ? trim($validated['year_or_tag'])
                : null,
            'description' => trim($validated['description']),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}