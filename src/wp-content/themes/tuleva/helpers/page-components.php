<?php

function components_include_layout($components, string $layout): bool {
    if (!is_array($components)) {
        return false;
    }
    foreach ($components as $component) {
        if (($component['acf_fc_layout'] ?? '') === $layout) {
            return true;
        }
    }
    return false;
}

function components_lead_with_layout($components, string $layout): bool {
    return is_array($components) && components_include_layout(array_slice($components, 0, 1), $layout);
}

function current_page_components() {
    if (!function_exists('get_field') || !is_singular()) {
        return null;
    }
    return get_field('page_components', get_queried_object_id());
}

function current_page_has_component(string $layout): bool {
    return components_include_layout(current_page_components(), $layout);
}

/**
 * Pages whose own call to action the header's "Bring II pillar to Tuleva" button would compete
 * with: the rejoin, Future Me and 2-4-6 landing pages, the front page while it leads with
 * the II pillar contribution hero, and the III pillar page, which leads with its own hero
 * (other pages use that hero further down and keep the button).
 */
function page_has_its_own_call_to_action(): bool {
    return is_page_template(['page_second-pillar-rejoin.php', 'page_future-me.php', 'page_second-pillar-246.php'])
        || current_page_has_component('second_pillar_payment_rate_hero')
        || components_lead_with_layout(current_page_components(), 'third_pillar_hero');
}

/**
 * III pillar and Täiendav Kogumisfond pages: the visitor has already picked another product, so
 * the header does not send them to the II pillar. A new page on either product that uses a
 * general template needs its slug here, in both languages.
 */
function page_is_about_another_product(): bool {
    return is_page_template([
        'page_fund-third.php',
        'page_savings-fund-landing.php',
        'page_child-savings.php',
        'page_company-savings.php',
        'page_fund-savings.php',
    ]) || is_page([
        'iii-samba-sissemakse-info',
        'iii-samba-valjamaksete-info',
        'iii-sammas-kindlustusleping',
        'iii-sammas-juhend',
        'iii-sammas-faq',
        'otse-palgast-iii-sambasse',
        'kingitus',
        'tooandjapension',
        'iii-pillar-contributions',
        'iii-pillar-contributions-info',
        'iii-pillar-contributions-info-2-2',
        'iii-pillar-withdrawals',
        'iii-pillar-instructions',
        'occupational-pension',
        'kogumisfondi-sissemaksed',
        'taiendava-kogumisfondi-osakute-parimise-juhend',
    ]);
}
