<?php
declare(strict_types=1);

/**
 * The ACF sub fields of the row a component template renders, as get_sub_field() answers
 * them. One stand-in for every template test, because PHPUnit runs them all in one process.
 * A field the test did not set is an undefined key, so a template reading a field the test
 * does not know about fails it.
 */
final class FakeSubFields
{
    public static array $fields = [];
}

function get_sub_field(string $name): mixed
{
    return FakeSubFields::$fields[$name];
}

function the_sub_field(string $name): void
{
    echo get_sub_field($name);
}
