<?php
declare(strict_types=1);

final class FakeCurrentPage
{
    public static string $slug = '';
    public static string $template = '';

    public static function is(string $slug, string $template): void
    {
        self::$slug = $slug;
        self::$template = $template;
    }
}

if (!function_exists('is_page')) {
    function is_page($page = '')
    {
        return in_array(FakeCurrentPage::$slug, (array) $page, true);
    }
}

if (!function_exists('is_page_template')) {
    function is_page_template($template = '')
    {
        return in_array(FakeCurrentPage::$template, (array) $template, true);
    }
}
