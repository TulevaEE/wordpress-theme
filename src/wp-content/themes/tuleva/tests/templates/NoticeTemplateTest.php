<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

if (!defined('TEXT_DOMAIN')) {
    define('TEXT_DOMAIN', 'tuleva');
}

require_once __DIR__ . '/../support/FakeTranslations.php';
require_once __DIR__ . '/../support/FakeSubFields.php';

final class NoticeTemplateTest extends TestCase
{
    private const SUB_FIELDS = [
        'component_id' => '',
        'text' => 'Took money out of your II pillar? You can now start saving again.',
        'url' => '/en/rejoining-the-second-pillar/',
        'link_text' => 'Read more',
    ];

    protected function setUp(): void
    {
        FakeSubFields::$fields = self::SUB_FIELDS;
    }

    #[Test]
    public function readsAsASentenceFollowedByAShortLink(): void
    {
        $html = $this->renderNotice();

        $this->assertSame(
            'Took money out of your II pillar? You can now start saving again. Read more',
            trim(preg_replace('/\s+/', ' ', strip_tags($html)))
        );
        $this->assertStringContainsString(
            '<a href="/en/rejoining-the-second-pillar/" class="text-nowrap">Read more</a>',
            $html
        );
    }

    #[Test]
    public function namesTheNextFilingDeadlineBeforeTheLinkSoTheSentenceEndsOnIt(): void
    {
        FakeSubFields::$fields = [
            ...self::SUB_FIELDS,
            'text' => 'Took money out of your II pillar? By {deadline} you can',
            'link_text' => 'rejoin the II pillar',
        ];

        $html = $this->renderNotice();

        $this->assertStringContainsString(
            'By ' . get_second_pillar_rejoin_deadline_label(get_current_time_tallinn()) . ' you can',
            $html
        );
        $this->assertStringEndsWith('rejoin the II pillar</a>', trim(strip_tags($html, '<a>')));
    }

    #[Test]
    public function doesNotInterruptScreenReadersBecauseNothingAboutItIsUrgent(): void
    {
        $this->assertStringNotContainsString('role="alert"', $this->renderNotice());
    }

    private function renderNotice(): string
    {
        ob_start();
        require __DIR__ . '/../../templates/components/notice.php';

        return ob_get_clean();
    }
}
