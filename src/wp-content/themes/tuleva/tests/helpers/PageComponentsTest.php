<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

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
}
