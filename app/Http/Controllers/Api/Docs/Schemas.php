<?php

namespace App\Http\Controllers\Api\Docs;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Translation",
 *     type="object",
 *     title="Translation",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="translation_key_id", type="integer", example=5),
 *     @OA\Property(property="locale_id", type="integer", example=2),
 *     @OA\Property(property="tag", type="string", example="homepage"),
 *     @OA\Property(property="content", type="string", example="Welcome!"),
 *     @OA\Property(property="key", type="object",
 *         @OA\Property(property="id", type="integer", example=5),
 *         @OA\Property(property="key", type="string", example="welcome_message")
 *     ),
 *     @OA\Property(property="locale", type="object",
 *         @OA\Property(property="id", type="integer", example=2),
 *         @OA\Property(property="code", type="string", example="en"),
 *         @OA\Property(property="name", type="string", example="English")
 *     )
 * )
 */
class Schemas
{
}
