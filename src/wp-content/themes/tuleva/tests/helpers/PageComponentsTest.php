<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

require_once __DIR__ . '/../support/FakeCurrentPage.php';
require_once __DIR__ . '/../../helpers/page-components.php';

final class PageComponentsTest extends TestCase
{
    #[Test]
    public function findsTheLayoutAmongThePageComponents(): void
    {
        $components = [['acf_fc_layout' => 'notice'], ['acf_fc_layout' => 'second_pillar_payment_rate_hero']];

        $this->assertTrue(components_include_layout($components, 'second_pillar_payment_rate_hero'));
    }

    #[Test]
    public function doesNotFindALayoutThePageDoesNotUse(): void
    {
        $components = [['acf_fc_layout' => 'notice'], ['acf_fc_layout' => 'front_hero']];

        $this->assertFalse(components_include_layout($components, 'second_pillar_payment_rate_hero'));
    }

    #[Test]
    public function findsNothingOnAPageWithoutComponents(): void
    {
        $this->assertFalse(components_include_layout(null, 'second_pillar_payment_rate_hero'));
        $this->assertFalse(components_include_layout(false, 'second_pillar_payment_rate_hero'));
    }

    #[Test]
    public function recognisesThePageThatLeadsWithTheLayout(): void
    {
        $components = [['acf_fc_layout' => 'third_pillar_hero'], ['acf_fc_layout' => 'steps_block']];

        $this->assertTrue(components_lead_with_layout($components, 'third_pillar_hero'));
    }

    #[Test]
    public function doesNotCountALayoutFurtherDownThePageAsLeading(): void
    {
        $components = [['acf_fc_layout' => 'team_hero'], ['acf_fc_layout' => 'third_pillar_hero']];

        $this->assertFalse(components_lead_with_layout($components, 'third_pillar_hero'));
    }

    #[Test]
    public function noLayoutLeadsAPageWithoutComponents(): void
    {
        $this->assertFalse(components_lead_with_layout(null, 'third_pillar_hero'));
        $this->assertFalse(components_lead_with_layout(false, 'third_pillar_hero'));
        $this->assertFalse(components_lead_with_layout([], 'third_pillar_hero'));
    }

    protected function tearDown(): void
    {
        FakeCurrentPage::is('', '');
    }

    #[Test]
    #[DataProvider('pagesAboutAnotherProduct')]
    public function recognisesThirdPillarAndSavingsFundPages(string $slug, string $template): void
    {
        FakeCurrentPage::is($slug, $template);

        $this->assertTrue(page_is_about_another_product());
    }

    public static function pagesAboutAnotherProduct(): array
    {
        return [
            'III pillar info page' => ['iii-samba-sissemakse-info', 'page_front.php'],
            'III pillar info page in English' => ['iii-pillar-withdrawals', 'page_front.php'],
            'III pillar fund documents' => ['tuleva-iii-samba-pensionifond', 'page_fund-third.php'],
            'savings fund landing page' => ['taiendav-kogumisfond', 'page_savings-fund-landing.php'],
            'child savings' => ['child-savings', 'page_child-savings.php'],
            'company savings' => ['osauhingule-kogumine', 'page_company-savings.php'],
            'savings fund documents' => ['additional-investment-fund-documents', 'page_fund-savings.php'],
            'savings fund page on the default template' => ['taiendava-kogumisfondi-osakute-parimise-juhend', ''],
        ];
    }

    #[Test]
    #[DataProvider('pagesThatKeepTheButton')]
    public function leavesSecondPillarAndGeneralPagesAlone(string $slug, string $template): void
    {
        FakeCurrentPage::is($slug, $template);

        $this->assertFalse(page_is_about_another_product());
    }

    public static function pagesThatKeepTheButton(): array
    {
        return [
            'II pillar page' => ['ii-sammas', 'page_front.php'],
            'II pillar fund' => ['tuleva-maailma-aktsiate-pensionifond', 'page_fund-stocks.php'],
            'payouts, for both pillars' => ['pensioni-valjamaksed', 'page_general.php'],
            'contacts' => ['kontaktid', 'page_contact.php'],
        ];
    }
}
