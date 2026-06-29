<?php

declare(strict_types=1);

namespace App\Core\Traits;

/**
 * Trait HasTranslations
 *
 * A reusable translation layer for dynamic multilingual content using JSON columns in Laravel.
 * Features automatic locale resolution, fallback management, and native Eloquent serialization.
 */
trait HasTranslations
{
    /**
     * Boot/Initialize the trait.
     * Merges 'array' cast for all translatable attributes to handle JSON encoding/decoding natively.
     */
    public function initializeHasTranslations(): void
    {
        $casts = array_fill_keys($this->getTranslatableAttributes(), 'array');
        $this->mergeCasts($casts);
    }

    /**
     * Get the active application locale.
     */
    public function getLocale(): string
    {
        return app()->getLocale();
    }

    /**
     * Intercept attribute retrieval to return translation of active locale.
     *
     * @param string $key
     * @return mixed
     */
    public function getAttributeValue($key): mixed
    {
        if ($this->isTranslatableAttribute($key)) {
            return $this->getTranslation($key);
        }

        return parent::getAttributeValue($key);
    }

    /**
     * Intercept attribute assignments to dynamically update translations.
     *
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function setAttribute($key, $value): mixed
    {
        if (!$this->isTranslatableAttribute($key)) {
            return parent::setAttribute($key, $value);
        }

        if (is_array($value)) {
            return $this->setTranslations($key, $value);
        }

        return $this->setTranslation($key, $this->getLocale(), (string) $value);
    }

    /**
     * Get the translation for a specific locale, falling back if not found.
     *
     * @param string $attribute
     * @param string|null $locale
     * @return string|null
     */
    public function getTranslation(string $attribute, ?string $locale = null): ?string
    {
        $locale = $locale ?: $this->getLocale();
        $translations = $this->getTranslations($attribute);

        // 1. Return direct translation if it exists
        if (isset($translations[$locale]) && $translations[$locale] !== '') {
            return $translations[$locale];
        }

        // 2. Return fallback translation
        $fallbackLocale = config('app.fallback_locale');
        if ($fallbackLocale && isset($translations[$fallbackLocale]) && $translations[$fallbackLocale] !== '') {
            return $translations[$fallbackLocale];
        }

        // 3. Return the first available translation
        if (!empty($translations)) {
            return reset($translations);
        }

        return null;
    }

    /**
     * Set translation for a specific locale.
     *
     * @param string $attribute
     * @param string $locale
     * @param string $value
     * @return static
     */
    public function setTranslation(string $attribute, string $locale, string $value): static
    {
        $translations = $this->getTranslations($attribute);
        $translations[$locale] = $value;

        return $this->setTranslations($attribute, $translations);
    }

    /**
     * Override all translations for an attribute.
     *
     * @param string $attribute
     * @param array $translations
     * @return static
     */
    public function setTranslations(string $attribute, array $translations): static
    {
        parent::setAttribute($attribute, $translations);

        return $this;
    }

    /**
     * Get all translations array for an attribute.
     *
     * @param string $attribute
     * @return array
     */
    public function getTranslations(string $attribute): array
    {
        $value = parent::getAttributeValue($attribute);

        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Check if translation exists for a specific locale.
     *
     * @param string $attribute
     * @param string|null $locale
     * @return bool
     */
    public function hasTranslation(string $attribute, ?string $locale = null): bool
    {
        $locale = $locale ?: $this->getLocale();
        $translations = $this->getTranslations($attribute);

        return isset($translations[$locale]) && $translations[$locale] !== '';
    }

    /**
     * Determine if attribute is registered as translatable.
     *
     * @param string $key
     * @return bool
     */
    public function isTranslatableAttribute(string $key): bool
    {
        return in_array($key, $this->getTranslatableAttributes(), true);
    }

    /**
     * Get registered translatable fields list.
     *
     * @return array
     */
    public function getTranslatableAttributes(): array
    {
        return is_array($this->translatable ?? null) ? $this->translatable : [];
    }

    /**
     * Convert the model's attributes to an array for JSON/Array serialization.
     * Ensures translatable fields serialize as nested arrays/objects containing all translations.
     *
     * @return array
     */
    public function attributesToArray(): array
    {
        $attributes = parent::attributesToArray();

        foreach ($this->getTranslatableAttributes() as $attribute) {
            $attributes[$attribute] = $this->getTranslations($attribute);
        }

        return $attributes;
    }
}
