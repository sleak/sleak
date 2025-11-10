<?php

namespace App\Integrations\AdvancedCustomFields;

class Acf
{
    /**
     * Get the value of a specific field.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $postId The post ID (default: false for current post)
     * @param bool $formatValue Whether to format the value
     * @return mixed
     */
    public static function getField($selector, $postId = false, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_field')) {
            return null;
        }

        return get_field($selector, $postId, $formatValue);
    }

    /**
     * Get all fields for a specific post.
     *
     * @param int|string|false $postId The post ID (default: false for current post)
     * @param bool $formatValue Whether to format the value
     * @return array|false
     */
    public static function getFields($postId = false, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_fields')) {
            return false;
        }

        return get_fields($postId, $formatValue);
    }

    /**
     * Display the value of a specific field.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $postId The post ID (default: false for current post)
     * @return void
     */
    public static function theField($selector, $postId = false): void
    {
        if (!Init::isInstalled() || !function_exists('the_field')) {
            return;
        }

        the_field($selector, $postId);
    }

    /**
     * Check if a field exists and has a value.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $postId The post ID (default: false for current post)
     * @return bool
     */
    public static function haveRows($selector, $postId = false): bool
    {
        if (!Init::isInstalled() || !function_exists('have_rows')) {
            return false;
        }

        return have_rows($selector, $postId);
    }

    /**
     * Get the current row index.
     *
     * @return int
     */
    public static function getRowIndex(): int
    {
        if (!Init::isInstalled() || !function_exists('get_row_index')) {
            return 0;
        }

        return get_row_index();
    }

    /**
     * Get the current row layout.
     *
     * @return string|false
     */
    public static function getRowLayout()
    {
        if (!Init::isInstalled() || !function_exists('get_row_layout')) {
            return false;
        }

        return get_row_layout();
    }

    /**
     * Get a sub field value.
     *
     * @param string $selector The field name or field key
     * @param bool $formatValue Whether to format the value
     * @return mixed
     */
    public static function getSubField($selector, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_sub_field')) {
            return null;
        }

        return get_sub_field($selector, $formatValue);
    }

    /**
     * Display a sub field value.
     *
     * @param string $selector The field name or field key
     * @param bool $formatValue Whether to format the value
     * @return void
     */
    public static function theSubField($selector, $formatValue = true): void
    {
        if (!Init::isInstalled() || !function_exists('the_sub_field')) {
            return;
        }

        the_sub_field($selector, $formatValue);
    }

    /**
     * Get a field object.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $postId The post ID (default: false for current post)
     * @param bool $formatValue Whether to format the value
     * @return array|false
     */
    public static function getFieldObject($selector, $postId = false, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_field_object')) {
            return false;
        }

        return get_field_object($selector, $postId, $formatValue);
    }

    /**
     * Get an ACF setting.
     *
     * @param string $name The setting name
     * @param mixed $default The default value if setting doesn't exist
     * @return mixed
     */
    public static function getSetting($name, $default = null)
    {
        if (!Init::isInstalled() || !function_exists('acf_get_setting')) {
            return $default;
        }

        return acf_get_setting($name, $default);
    }

    /**
     * Update a field value.
     *
     * @param string $selector The field name or field key
     * @param mixed $value The value to update
     * @param int|string|false $postId The post ID (default: false for current post)
     * @return bool
     */
    public static function updateField($selector, $value, $postId = false): bool
    {
        if (!Init::isInstalled() || !function_exists('update_field')) {
            return false;
        }

        return update_field($selector, $value, $postId);
    }

    /**
     * Delete a field value.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $postId The post ID (default: false for current post)
     * @return bool
     */
    public static function deleteField($selector, $postId = false): bool
    {
        if (!Init::isInstalled() || !function_exists('delete_field')) {
            return false;
        }

        return delete_field($selector, $postId);
    }

    /**
     * Get an option field value.
     *
     * @param string $selector The field name or field key
     * @param bool $formatValue Whether to format the value
     * @return mixed
     */
    public static function getOption($selector, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_field')) {
            return null;
        }

        return get_field($selector, 'option', $formatValue);
    }

    /**
     * Update an option field value.
     *
     * @param string $selector The field name or field key
     * @param mixed $value The value to update
     * @return bool
     */
    public static function updateOption($selector, $value): bool
    {
        if (!Init::isInstalled() || !function_exists('update_field')) {
            return false;
        }

        return update_field($selector, $value, 'option');
    }

    /**
     * Get a field value from a term.
     *
     * @param string $selector The field name or field key
     * @param string|int $termId The term ID or term object
     * @param string $taxonomy The taxonomy name
     * @param bool $formatValue Whether to format the value
     * @return mixed
     */
    public static function getTermField($selector, $termId, $taxonomy = '', $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_field')) {
            return null;
        }

        $termId = is_object($termId) ? $termId->term_id : $termId;
        $termId = $taxonomy ? "{$taxonomy}_{$termId}" : $termId;

        return get_field($selector, $termId, $formatValue);
    }

    /**
     * Get a field value from a user.
     *
     * @param string $selector The field name or field key
     * @param int|string|false $userId The user ID (default: false for current user)
     * @param bool $formatValue Whether to format the value
     * @return mixed
     */
    public static function getUserField($selector, $userId = false, $formatValue = true)
    {
        if (!Init::isInstalled() || !function_exists('get_field')) {
            return null;
        }

        $userId = $userId ? "user_{$userId}" : 'user_' . get_current_user_id();

        return get_field($selector, $userId, $formatValue);
    }
}

