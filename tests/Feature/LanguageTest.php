<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_app_is_in_english_by_default(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Welcome back');
    }

    public function test_choosing_bahasa_melayu_is_remembered(): void
    {
        $this->from(route('login'))
            ->post(route('locale'), ['locale' => 'ms'])
            ->assertRedirect(route('login'))
            ->assertCookie('locale', 'ms');

        $this->withCookie('locale', 'ms')
            ->get(route('login'))
            ->assertSee('lang="ms"', false)
            ->assertSee('Selamat kembali')
            ->assertDontSee('Welcome back');
    }

    public function test_signed_in_pages_labels_and_messages_are_translated(): void
    {
        $resident = User::factory()->create(['block_number' => 3, 'house_number' => '12']);
        Report::factory()->for($resident)->create(['category' => 'overflowing_bin']);

        $this->actingAs($resident)->withCookie('locale', 'ms')
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Lapor sampah')
            ->assertSee('Tong sampah melimpah')
            ->assertSee('Blok 3 · No. 12');
    }

    public function test_validation_errors_are_in_the_chosen_language(): void
    {
        $this->withCookie('locale', 'ms')
            ->from(route('register'))
            ->post(route('register.store'), [])
            ->assertSessionHasErrors(['email' => 'E-mel diperlukan.']);
    }

    public function test_only_offered_languages_can_be_chosen(): void
    {
        $this->post(route('locale'), ['locale' => 'fr'])->assertSessionHasErrors('locale');

        $this->withCookie('locale', 'fr')->get(route('login'))->assertSee('lang="en"', false);
    }
}
