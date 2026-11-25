<?php

namespace App\Integrations\PolylangPro;

class Polylang
{
    /**
     * Check if Polylang post functions are available
     *
     * @return bool
     */
    public static function isActive(): bool
    {
        if (!Init::isInstalled()) {
            return false;
        }

        return function_exists('pll_set_post_language') && function_exists('pll_save_post_translations');
    }

    /**
     * Check if Polylang term functions are available
     *
     * @return bool
     */
    public static function isTermActive(): bool
    {
        if (!Init::isInstalled()) {
            return false;
        }

        return function_exists('pll_set_term_language') && function_exists('pll_save_term_translations');
    }

    /**
     * Set the language for a post
     *
     * @param int $postId WordPress post ID
     * @param string $language Language code
     * @return void
     */
    public static function setPostLanguage(int $postId, string $language): void
    {
        if (!self::isActive() || !function_exists('pll_set_post_language')) {
            return;
        }

        pll_set_post_language($postId, $language);
    }

    /**
     * Save translation relationships for posts
     *
     * @param array $translations Array of language => post_id pairs
     * @return void
     */
    public static function savePostTranslations(array $translations): void
    {
        if (!self::isActive() || !function_exists('pll_save_post_translations')) {
            return;
        }

        pll_save_post_translations($translations);
    }

    /**
     * Set the language for a taxonomy term
     *
     * @param int $termId WordPress term ID
     * @param string $language Language code
     * @return void
     */
    public static function setTermLanguage(int $termId, string $language): void
    {
        if (!self::isTermActive() || !function_exists('pll_set_term_language')) {
            return;
        }

        pll_set_term_language($termId, $language);
    }

    /**
     * Save translation relationships for taxonomy terms
     *
     * @param array $translations Array of language => term_id pairs
     * @return void
     */
    public static function saveTermTranslations(array $translations): void
    {
        if (!self::isTermActive() || !function_exists('pll_save_term_translations')) {
            return;
        }

        pll_save_term_translations($translations);
    }

    /**
     * Get the language of a post
     *
     * @param int $postId WordPress post ID
     * @return string|null Language code or null if not set
     */
    public static function getPostLanguage(int $postId): ?string
    {
        if (!self::isActive() || !function_exists('pll_get_post_language')) {
            return null;
        }

        $language = pll_get_post_language($postId);

        return $language ?: null;
    }

    /**
     * Get the language of a taxonomy term
     *
     * @param int $termId WordPress term ID
     * @return string|null Language code or null if not set
     */
    public static function getTermLanguage(int $termId): ?string
    {
        if (!self::isTermActive() || !function_exists('pll_get_term_language')) {
            return null;
        }

        $language = pll_get_term_language($termId);

        return $language ?: null;
    }

    /**
     * Get translations for a post
     *
     * @param int $postId WordPress post ID
     * @return array Array of language => post_id pairs
     */
    public static function getPostTranslations(int $postId): array
    {
        if (!self::isActive() || !function_exists('pll_get_post_translations')) {
            return [];
        }

        $translations = pll_get_post_translations($postId);

        return is_array($translations) ? $translations : [];
    }

    /**
     * Get translations for a taxonomy term
     *
     * @param int $termId WordPress term ID
     * @return array Array of language => term_id pairs
     */
    public static function getTermTranslations(int $termId): array
    {
        if (!self::isTermActive() || !function_exists('pll_get_term_translations')) {
            return [];
        }

        $translations = pll_get_term_translations($termId);

        return is_array($translations) ? $translations : [];
    }

    /**
     * Get the current language code
     *
     * @return string|null Language code or null if not set
     */
    public static function currentLanguage(): ?string
    {
        if (!Init::isInstalled() || !function_exists('pll_current_language')) {
            return null;
        }

        $language = pll_current_language();

        return $language ?: null;
    }

    /**
     * Language code for the current request.
     *
     * Polylang when it is active. Otherwise the configured Typesense language,
     * then the site locale. Never a hardcoded language.
     */
    public static function language(): string
    {
        $current = self::currentLanguage();

        if (is_string($current) && $current !== '') {
            return $current;
        }

        $configured = function_exists('config') ? config('typesense.default_language') : null;

        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        $locale = function_exists('determine_locale') ? determine_locale() : 'en_US';
        $code = strtolower(substr((string) $locale, 0, 2));

        return $code !== '' ? $code : 'en';
    }

    /**
     * Get the default language code
     *
     * @return string|null Language code or null if not set
     */
    public static function defaultLanguage(): ?string
    {
        if (!Init::isInstalled() || !function_exists('pll_default_language')) {
            return null;
        }

        $language = pll_default_language();

        return $language ?: null;
    }

    /**
     * Get a post in a specific language
     *
     * @param int $postId WordPress post ID
     * @param string $language Language code
     * @return int|null Translated post ID or null if not found
     */
    public static function getPost(int $postId, string $language): ?int
    {
        if (!self::isActive() || !function_exists('pll_get_post')) {
            return null;
        }

        $translatedPostId = pll_get_post($postId, $language);

        return $translatedPostId ?: null;
    }

    /**
     * Get a term in a specific language
     *
     * @param int $termId WordPress term ID
     * @param string $language Language code
     * @return int|null Translated term ID or null if not found
     */
    public static function getTerm(int $termId, string $language): ?int
    {
        if (!self::isTermActive() || !function_exists('pll_get_term')) {
            return null;
        }

        $translatedTermId = pll_get_term($termId, $language);

        return $translatedTermId ?: null;
    }

    /**
     * Get the home URL for a specific language
     *
     * @param string|null $language Language code (null for current language)
     * @return string|null Home URL or null if not available
     */
    public static function homeUrl(?string $language = null): ?string
    {
        if (!Init::isInstalled() || !function_exists('pll_home_url')) {
            return null;
        }

        $url = pll_home_url($language);

        return $url ?: null;
    }

    /**
     * Register a string for translation
     *
     * @param string $string The string to register
     * @param string $name String name (for identification)
     * @param string|null $context String context (optional)
     * @return void
     */
    public static function registerString(string $string, string $name, ?string $context = null): void
    {
        if (!Init::isInstalled() || !function_exists('pll_register_string')) {
            return;
        }

        pll_register_string($name, $string, $context ?: '');
    }

    /**
     * Translate a registered string
     *
     * @param string $string The string to translate
     * @param string $name String name (must match registered name)
     * @param string|null $language Language code (null for current language)
     * @return string Translated string or original if translation not found
     */
    public static function translateString(string $string, string $name, ?string $language = null): string
    {
        if (!Init::isInstalled() || !function_exists('pll_translate_string')) {
            return $string;
        }

        $translated = pll_translate_string($string, $language);

        return $translated ?: $string;
    }

    /**
     * Check if a post type is translated
     *
     * @param string $postType Post type name
     * @return bool
     */
    public static function isTranslatedPostType(string $postType): bool
    {
        if (!Init::isInstalled() || !function_exists('pll_is_translated_post_type')) {
            return false;
        }

        return pll_is_translated_post_type($postType);
    }

    /**
     * Check if a taxonomy is translated
     *
     * @param string $taxonomy Taxonomy name
     * @return bool
     */
    public static function isTranslatedTaxonomy(string $taxonomy): bool
    {
        if (!Init::isInstalled() || !function_exists('pll_is_translated_taxonomy')) {
            return false;
        }

        return pll_is_translated_taxonomy($taxonomy);
    }

    /**
     * Get list of languages
     *
     * @param array $args Optional arguments (fields, hide_empty, etc.)
     * @return array Array of language objects
     */
    public static function languagesList(array $args = []): array
    {
        if (!Init::isInstalled() || !function_exists('pll_languages_list')) {
            return [];
        }

        $languages = pll_languages_list($args);

        return is_array($languages) ? $languages : [];
    }

    /**
     * Display language switcher
     *
     * @param array $args Optional arguments (dropdown, show_flags, etc.)
     * @return void
     */
    public static function theLanguages(array $args = []): void
    {
        if (!Init::isInstalled() || !function_exists('pll_the_languages')) {
            return;
        }

        pll_the_languages($args);
    }

    /**
     * Count posts in a specific language
     *
     * @param string $language Language code
     * @param array $args Optional arguments (post_type, post_status, etc.)
     * @return int Number of posts
     */
    public static function countPosts(string $language, array $args = []): int
    {
        if (!Init::isInstalled() || !function_exists('pll_count_posts')) {
            return 0;
        }

        $count = pll_count_posts($language, $args);

        return is_numeric($count) ? (int) $count : 0;
    }

    /**
     * Get languages with their URLs for language switcher
     *
     * @param array $args Optional arguments (hide_if_no_translation, etc.)
     * @return array Array of language arrays with url, name, slug, etc.
     */
    public static function getLanguages(array $args = []): array
    {
        if (!Init::isInstalled() || !function_exists('pll_the_languages')) {
            return [];
        }

        $args['raw'] = true;
        $languages = pll_the_languages($args);

        return is_array($languages) ? $languages : [];
    }
}

