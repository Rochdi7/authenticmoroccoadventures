<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Small fixes from 2026-12-10 (docs/seo.md, open items 6, 9 and the GA4 gap).
 * Read-only GET requests; mail is faked.
 */
class SiteHygieneTest extends TestCase
{
    public function test_test_mail_route_is_not_public(): void
    {
        Mail::fake();

        $this->get('/test-mail')->assertRedirect('/login');

        Mail::assertNothingSent();
        Mail::assertNothingQueued();
    }

    public function test_login_page_is_branded_and_noindexed(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $html);
        $this->assertStringContainsString('Authentic Morocco Adventures</title>', $html);
        $this->assertStringNotContainsString('Dashboard Template', $html);
    }

    public function test_ga4_lead_event_fires_only_after_a_successful_submission(): void
    {
        foreach (['/', '/tours'] as $url) { // app and app2 layouts
            $this->flushSession(); // withSession() below persists across requests
            $plain = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString("'whatsapp_click'", $plain, "$url click tracking");
            $this->assertStringNotContainsString("'generate_lead'", $plain, "$url lead event without a submission");

            $afterSubmit = $this->withSession(['lead_submitted' => 'tour_reservation'])->get($url)->getContent();
            $this->assertStringContainsString("gtag('event', 'generate_lead', { lead_type: \"tour_reservation\"", $afterSubmit);
        }
    }
}
