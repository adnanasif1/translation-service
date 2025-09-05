<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Locale;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(
 *     name="Translations",
 *     description="API Endpoints for managing translations"
 * )
 */
class TranslationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/translations",
     *     summary="Create a new translation",
     *     tags={"Translations"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"key","locale","content"},
     *             @OA\Property(property="key", type="string", example="welcome_message"),
     *             @OA\Property(property="locale", type="string", example="en"),
     *             @OA\Property(property="tag", type="string", example="homepage"),
     *             @OA\Property(property="content", type="string", example="Welcome!")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Translation created",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="translation_key_id", type="integer"),
     *             @OA\Property(property="locale_id", type="integer"),
     *             @OA\Property(property="tag", type="string"),
     *             @OA\Property(property="content", type="string")
     *         )
     *     )
     * )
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
                'tag' => $data['tag'] ?? null,
            ],
            ['content' => $data['content']]
        );

        return response()->json($translation->load(['key','locale']), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/translations/{id}",
     *     summary="Get a translation by ID",
     *     tags={"Translations"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Translation ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Translation details",
     *         @OA\JsonContent(ref="#/components/schemas/Translation")
     *     )
     * )
     */
    public function show(Translation $translation)
    {
        return $translation->load(['key','locale']);
    }

    /**
     * @OA\Put(
     *     path="/api/translations/{id}",
     *     summary="Update a translation",
     *     tags={"Translations"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Translation ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"content"},
     *             @OA\Property(property="content", type="string", example="Updated content")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Translation updated",
     *         @OA\JsonContent(ref="#/components/schemas/Translation")
     *     )
     * )
     */
    public function update(Request $request, Translation $translation)
    {
        $data = $request->validate([
            'content' => 'required|string',
        ]);

        $translation->update(['content' => $data['content']]);

        return $translation->load(['key','locale']);
    }

    /**
     * @OA\Delete(
     *     path="/api/translations/{id}",
     *     summary="Delete a translation",
     *     tags={"Translations"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Translation ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Translation deleted"
     *     )
     * )
     */
    public function destroy(Translation $translation)
    {
        $translation->delete();
        return response()->noContent();
    }


    /**
     * @OA\Get(
     *     path="/api/translations/search",
     *     summary="Search translations",
     *     tags={"Translations"},
     *     @OA\Parameter(name="key", in="query", description="Filter by key", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="content", in="query", description="Filter by content", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="tag", in="query", description="Filter by tag", required=false, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Search results",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Translation"))
     *     )
     * )
     */
    public function search(Request $request)
    {

        $query = Translation::with(['key','locale']);

        if ($request->filled('key')) {
            $query->whereHas('key', fn($q) =>
                $q->where('key', 'like', "%{$request->key}%"));
        }

        if ($request->filled('content')) {
            $query->where('content', 'like', "%{$request->content}%");
        }

        if ($request->filled('tag')) {
            $query->where('tag', $request->tag);
        }

        return $query->paginate(20);
    }

    /**
     * @OA\Get(
     *     path="/api/translations/export",
     *     summary="Export translations by locale",
     *     tags={"Translations"},
     *     @OA\Response(
     *         response=200,
     *         description="Translations export",
     *         @OA\JsonContent(type="object")
     *     )
     * )
     */
    public function export()
    {
        $locales = Locale::all();
        $result = [];

        foreach ($locales as $locale) {
            $cacheKey = "translations_export:{$locale->code}";

            $translations = Cache::remember($cacheKey, 600, function () use ($locale) {
                return DB::table('translations')
                    ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
                    ->where('translations.locale_id', $locale->id)
                    ->pluck('translations.content', 'translation_keys.key')
                    ->toArray();
            });

            $result[$locale->code] = $translations;
        }

        return response()->json($result);
    }
}
