<?php

require_once __DIR__ . '/deadline-calculations.php';

/**
 * Returns the rejoin page's hero lead: who can rejoin now and when their contributions start.
 * Withdrawing five years before the deadline still open at $now is early enough. In the month of
 * the deadline it also highlights that deadline, or on the deadline day itself that today is the
 * deadline.
 */
function get_second_pillar_rejoin_lead(DateTimeInterface $now) {
    $deadline = get_next_second_pillar_deadline($now);
    $deadline_month = (int) $deadline->format('n');
    $withdrawn_by_year = (int) $deadline->format('Y') - 5;
    $who = sprintf(match ($deadline_month) {
        /* translators: %d: the year by whose March the saver withdrew */
        3 => __('If you withdrew your II&nbsp;pillar money by March %d, you can rejoin now. Contributions start in September.', TEXT_DOMAIN),
        /* translators: %d: the year by whose July the saver withdrew */
        7 => __('If you withdrew your II&nbsp;pillar money by July %d, you can rejoin now. Contributions start in January.', TEXT_DOMAIN),
        /* translators: %d: the year by whose November the saver withdrew */
        11 => __('If you withdrew your II&nbsp;pillar money by November %d, you can rejoin now. Contributions start in May.', TEXT_DOMAIN),
    }, $withdrawn_by_year);

    if (is_second_pillar_deadline_day($now)) {
        return $who . ' <b class="text-highlight text-nowrap">' . __('Today is the deadline.', TEXT_DOMAIN) . '</b>';
    }
    $tallinn_month = (int) DateTimeImmutable::createFromInterface($now)->setTimezone(get_tallinn_timezone())->format('n');
    if ($deadline_month !== $tallinn_month) {
        return $who;
    }
    return $who . ' <b class="text-highlight text-nowrap">' . match ($deadline_month) {
        3 => __('Deadline 31&nbsp;March.', TEXT_DOMAIN),
        7 => __('Deadline 31&nbsp;July.', TEXT_DOMAIN),
        11 => __('Deadline 30&nbsp;November.', TEXT_DOMAIN),
    } . '</b>';
}

/**
 * Returns the lead of the call to action at the bottom of the rejoin page: the same deadline as
 * the hero lead and the month contributions start after it.
 */
function get_second_pillar_rejoin_closing_lead(DateTimeInterface $now) {
    return match ((int) get_next_second_pillar_deadline($now)->format('n')) {
        3 => __('Apply by <b>31&nbsp;March</b> and your contributions start in September.', TEXT_DOMAIN),
        7 => __('Apply by <b>31&nbsp;July</b> and your contributions start in January.', TEXT_DOMAIN),
        11 => __('Apply by <b>30&nbsp;November</b> and your contributions start in May.', TEXT_DOMAIN),
    };
}

/**
 * Returns the day of the rejoin deadline still open at $now, for text that names it on its own.
 */
function get_second_pillar_rejoin_deadline_label(DateTimeInterface $now) {
    return match ((int) get_next_second_pillar_deadline($now)->format('n')) {
        3 => __('31&nbsp;March', TEXT_DOMAIN),
        7 => __('31&nbsp;July', TEXT_DOMAIN),
        11 => __('30&nbsp;November', TEXT_DOMAIN),
    };
}

/**
 * Returns the same deadline as get_second_pillar_rejoin_deadline_label() in the form text leads
 * with when it names the day before what can be done by then: Estonian "30. novembrini saad".
 */
function get_second_pillar_rejoin_deadline_until_label(DateTimeInterface $now) {
    return match ((int) get_next_second_pillar_deadline($now)->format('n')) {
        3 => _x('31&nbsp;March', 'until the rejoin deadline', TEXT_DOMAIN),
        7 => _x('31&nbsp;July', 'until the rejoin deadline', TEXT_DOMAIN),
        11 => _x('30&nbsp;November', 'until the rejoin deadline', TEXT_DOMAIN),
    };
}

/**
 * Replaces {deadline} and {deadline_until} in editor-written text with the rejoin deadline still
 * open at $now, so the text moves on to the next window by itself.
 */
function with_second_pillar_rejoin_deadline(string $text, DateTimeInterface $now) {
    return strtr($text, [
        '{deadline}' => get_second_pillar_rejoin_deadline_label($now),
        '{deadline_until}' => get_second_pillar_rejoin_deadline_until_label($now),
    ]);
}
