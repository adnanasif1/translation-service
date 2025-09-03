<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Locale;
use App\Models\Translation;
use App\Models\TranslationKey;


class TranslationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Translation::with(['key', 'locale'])->paginate(20);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'locale' => 'required|string|exists:locales,code',
            'tag' => 'nullable|string',
            'content' => 'required|string',
        ]);

        $tKey = TranslationKey::firstOrCreate(['key' => $data['key']]);
        $locale = Locale::where('code', $data['locale'])->firstOrFail();

        $translation = Translation::updateOrCreate(
            [
                'translation_key_id' => $tKey->id,
                'locale_id' => $locale->id,
                'tag' => $data['tag'],
            ],
            ['content' => $data['content']]
        );

        return response()->json($translation->load(['key','locale']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Translation $translation)
    {
        return $translation->load(['key','locale']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Translation  $translation)
    {
                $data = $request->validate([
            'content' => 'required|string',
        ]);

        $translation->update(['content' => $data['content']]);

        return $translation->load(['key','locale']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Translation  $translation)
    {
        $translation->delete();
        return response()->noContent();
    }


    // Search
    public function search(Request $request)
    {
        
        $query = Translation::with(['key','locale']);

        if ($request->filled('key')) {
            $query->whereHas('key', fn($q) =>
                $q->where('key', 'like', "%{$request->key}%")
            );
        }
        if ($request->filled('locale')) {
            $locale = Locale::where('code', $request->locale)->first();
            if ($locale) {
                $query->where('locale_id', $locale->id);
            }
        }
        if ($request->filled('content')) {
            $query->where('content', 'like', "%{$request->content}%");
        }
        if ($request->filled('tag')) {
            $query->where('tag', $request->tag);
        }

        return $query->paginate(20);
    }

    // Export JSON
    public function export()
    {
        $locales = Locale::all();
        $result = [];

        foreach ($locales as $locale) {
            $translations = Translation::with('key')
                ->where('locale_id', $locale->id)
                ->get()
                ->pluck('content', 'key.key');

            $result[$locale->code] = $translations;
        }

        return response()->json($result);
    }
}
