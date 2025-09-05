<?php

namespace App\Observers;

use App\Models\Translation;
use App\Models\Locale;
use Illuminate\Support\Facades\Cache;

class TranslationObserver
{
    /**
     * Handle the Translation "created" event.
     */
    public function created(Translation $translation): void
    {
        $this->clearCache($translation);
    }

    /**
     * Handle the Translation "updated" event.
     */
    public function updated(Translation $translation): void
    {
        $this->clearCache($translation);
    }

    /**
     * Handle the Translation "deleted" event.
     */
    public function deleted(Translation $translation): void
    {


        $this->clearCache($translation);
    }

    /**
     * Handle the Translation "restored" event.
     */
    public function restored(Translation $translation): void
    {
        $this->clearCache($translation);
    }

    /**
     * Handle the Translation "force deleted" event.
     */
    public function forceDeleted(Translation $translation): void
    {
        $this->clearCache($translation);
    }

    private function clearCache(Translation $translation)
    {
        $locale = Locale::find($translation->locale_id);
        if ($locale) {
            Cache::forget("translations_export:{$locale->code}");
        }
    }
}
