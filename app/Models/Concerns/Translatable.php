<?php

namespace App\Models\Concerns;

/**
 * English lives in the normal columns. Other languages are optional overrides in `translations`,
 * e.g. {"id": {"name": "..."}}. Reading a listed field on a public page returns the override for the
 * current language when there is one, otherwise the English value. The admin always sees English.
 */
trait Translatable
{
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        if (!in_array($key, $this->translatable ?? [], true)) {
            return $value;
        }

        $locale = app()->getLocale();
        if ($locale === 'en') {
            return $value;
        }

        $t = $this->translation($locale, $key);
        return $t !== null && $t !== '' ? $t : $value;
    }

    /** Stored override for one language and field, or null. */
    public function translation(string $locale, string $key): ?string
    {
        $all = json_decode($this->attributes['translations'] ?? '', true);
        $v = is_array($all) ? ($all[$locale][$key] ?? null) : null;
        return is_string($v) ? $v : null;
    }

    /** All overrides for a language, keyed by field. */
    public function translationsFor(string $locale): array
    {
        $all = json_decode($this->attributes['translations'] ?? '', true);
        return is_array($all) && is_array($all[$locale] ?? null) ? $all[$locale] : [];
    }

    public function setTranslations(string $locale, array $fields): void
    {
        $all = json_decode($this->attributes['translations'] ?? '', true);
        $all = is_array($all) ? $all : [];
        $clean = array_filter($fields, fn ($v) => is_string($v) && trim($v) !== '');
        if ($clean) $all[$locale] = $clean; else unset($all[$locale]);
        $this->attributes['translations'] = $all ? json_encode($all, JSON_UNESCAPED_UNICODE) : null;
    }
}
