<?php
declare(strict_types=1);

/**
 * The ACF sub fields of the row a component template renders, as get_sub_field() answers
 * them. One stand-in for every template test, because PHPUnit runs them all in one process.
 */
final class FakeSubFields
{
    public static array $fields = [];
}

function get_sub_field(string $name): mixed
{
    return FakeSubFields::$fields[$name] ?? null;
}

function the_sub_field(string $name): void
{
    echo get_sub_field($name);
}
