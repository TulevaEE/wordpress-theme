<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * The rest of WordPress the card and the fund figure shortcodes call. Guarded because other
 * test files stand the same ones up and PHPUnit runs them all in one process. Whichever
 * current_user_can() loads first, it does not grant edit_posts, so the shortcodes render as
 * for a reader.
 */
if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $args = 1)
    {
    }
}

if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $args = 1)
    {
    }
}

if (!function_exists('add_shortcode')) {
    function add_shortcode($tag, $callback)
    {
    }
}

if (!function_exists('esc_html')) {
    function esc_html($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('current_user_can')) {
    function current_user_can($capability, ...$args)
    {
        return false;
    }
}

/**
 * WordPress's do_shortcode() for the theme's own shortcodes: [tag name="value" …] runs the
 * function the theme registers for it, which is named tag_shortcode. Brackets around anything
 * else stay as typed, as they do in WordPress.
 */
if (!function_exists('do_shortcode')) {
    function do_shortcode($content)
    {
        return preg_replace_callback(
            '/\[(\w+)((?:\s+\w+="[^"]*")*)\s*\]/',
            function (array $shortcode): string {
                $callback = $shortcode[1] . '_shortcode';
                if (!function_exists($callback)) {
                    return $shortcode[0];
                }
                preg_match_all('/(\w+)="([^"]*)"/', $shortcode[2], $pairs, PREG_SET_ORDER);

                return $callback(array_column($pairs, 2, 1));
            },
            (string) $content
        );
    }
}

require_once __DIR__ . '/../support/FakeFilters.php';
require_once __DIR__ . '/../support/FakeOptions.php';
require_once __DIR__ . '/../support/FakeWordPress.php';
require_once __DIR__ . '/../support/FakeSubFields.php';
require_once __DIR__ . '/../../helpers/funds-api.php';
require_once __DIR__ . '/../../helpers/fund-figures.php';
require_once __DIR__ . '/../../helpers/fund-figure-shortcodes.php';

/**
 * The fund cards on kuidas-tuua-pension-tulevasse print a fund's fee in a tile, a plain
 * text field. A fund figure shortcode typed there prints the figure, as it does in page text.
 */
final class FundChoosingCardTest extends TestCase
{
    /** Every sub field the card reads, empty. */
    private const CARD = [
        'pill' => null,
        'title' => 'Tuleva Maailma Aktsiate Pensionifond',
        'content' => null,
        'tile_first' => null,
        'tile_second' => null,
        'button_secondary' => null,
        'button_primary' => null,
    ];

    protected function setUp(): void
    {
        FakeOptions::reset();
        FakeWordPress::reset();
        FakeSubFields::$fields = self::CARD;
        unset(FakeFilters::$filters['wpml_current_language']);
    }

    #[Test]
    public function a_tile_value_prints_the_funds_ongoing_charges_from_its_shortcode(): void
    {
        $this->listFunds(['TUK75' => 0.003]);
        FakeSubFields::$fields = [
            ...self::CARD,
            'tile_first' => ['label' => 'Investeerib', 'value' => 'aktsiatesse'],
            'tile_second' => ['label' => 'Tasud', 'value' => '[tuleva_ongoing_charges fund="TUK75" fallback="0,28%"] aastas'],
        ];

        $html = $this->renderCard();

        $this->assertStringContainsString('<span class="mt-1 d-block lead fw-medium">aktsiatesse</span>', $html);
        $this->assertStringContainsString('<span class="mt-1 d-block lead fw-medium">0,30% aastas</span>', $html);
    }

    #[Test]
    public function the_first_tile_runs_shortcodes_too(): void
    {
        $this->listFunds(['TUK00' => 0.0028]);
        FakeSubFields::$fields = [
            ...self::CARD,
            'tile_first' => ['label' => 'Tasud', 'value' => '[tuleva_ongoing_charges fund="TUK00" fallback="0,3%"] aastas'],
            'tile_second' => ['label' => 'Viide', 'value' => 'vt [1]'],
        ];

        $html = $this->renderCard();

        $this->assertStringContainsString('<span class="mt-1 d-block lead fw-medium">0,28% aastas</span>', $html);
        $this->assertStringContainsString('<span class="mt-1 d-block lead fw-medium">vt [1]</span>', $html);
    }

    private function renderCard(): string
    {
        ob_start();
        require __DIR__ . '/../../templates/components/fund-choosing-card.php';

        return ob_get_clean();
    }

    /**
     * @param array<string, float> $charges each fund's ongoing charges, printed with two decimals
     */
    private function listFunds(array $charges): void
    {
        $funds = [];
        foreach ($charges as $fund => $figure) {
            $funds[] = [
                'isin' => TULEVA_FUND_ISINS[$fund],
                'managementFeeRate' => 0.0016,
                'fundManagerUnits' => 5747351,
                'fundManagerUnitsDate' => '2026-10-31',
                'ongoingChargesFigure' => $figure,
                'ongoingChargesPercentDecimals' => 2,
            ];
        }
        FakeWordPress::respondWith(200, json_encode($funds));
    }
}
