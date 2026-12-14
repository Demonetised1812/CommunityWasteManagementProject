<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\AppServiceProvider;
use Database\Seeders\GuideItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

/**
 * The AI API key must never leave the server except in the Authorization
 * header of an HTTPS request to the configured AI provider.
 */
class AiKeySecurityTest extends TestCase
{
    use RefreshDatabase;

    private const KEY = 'AIzaTEST-secret-key-do-not-leak';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(GuideItemSeeder::class);
        config([
            'wastewise.ai.api_key' => self::KEY,
            'wastewise.ai.base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
        ]);
    }

    public function test_the_key_is_only_sent_in_the_authorization_header(): void
    {
        Http::fake(['*' => Http::response(['choices' => [['message' => ['content' => '{"match_id":0,"candidate_ids":[],"confidence":"low"}']]]])]);

        $this->actingAs(User::factory()->create())
            ->get(route('recycling.guide', ['q' => 'drink can']))
            ->assertOk()
            ->assertDontSee(self::KEY);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions'
            && $request->header('Authorization') === ['Bearer '.self::KEY]
            && ! str_contains($request->url(), self::KEY)
            && ! str_contains($request->body(), self::KEY));
    }

    public function test_the_key_is_not_logged_or_shown_when_the_provider_fails(): void
    {
        Log::spy();
        // Worst case: the provider echoes the key back in its error.
        Http::fake(['*' => Http::response('Invalid API key '.self::KEY, 400)]);

        $this->actingAs(User::factory()->create())
            ->get(route('recycling.guide', ['q' => 'drink can']))
            ->assertOk()
            ->assertSee('AI service is unavailable')
            ->assertDontSee(self::KEY);

        Log::shouldHaveReceived('warning')
            ->withArgs(fn (string $message, array $context): bool => ! str_contains($message.json_encode($context), self::KEY))
            ->once();
    }

    public function test_the_key_is_never_sent_over_plain_http(): void
    {
        config(['wastewise.ai.base_url' => 'http://example.com/v1']);
        Http::fake();

        $this->actingAs(User::factory()->create())
            ->get(route('recycling.guide', ['q' => 'drink can']))
            ->assertOk();

        Http::assertNothingSent();
    }

    public function test_debug_mode_is_always_off_in_production(): void
    {
        config(['app.debug' => true]);
        $this->app->detectEnvironment(fn (): string => 'production');

        (new AppServiceProvider($this->app))->boot();

        $this->assertFalse(config('app.debug'));
    }
}
