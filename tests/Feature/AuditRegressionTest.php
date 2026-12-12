<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Controllers\DashboardController;
use Modules\Deal\Models\Deal;
use Modules\Lead\Models\Lead;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_serialization_excludes_private_two_factor_fields(): void
    {
        $user = new User([
            'two_factor_secret' => 'fixture',
            'two_factor_recovery_codes' => '[]',
            'two_factor_enabled' => true,
        ]);

        $this->assertArrayNotHasKey('two_factor_secret', $user->toArray());
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $user->toArray());
        $this->assertTrue($user->toArray()['two_factor_enabled']);
    }

    public function test_search_validates_length_and_preserves_empty_search(): void
    {
        $this->actingAs(User::factory()->create());
        $this->getJson(route('search'))->assertOk()->assertExactJson([
            'contacts' => [], 'leads' => [], 'deals' => [],
        ]);
        $this->getJson(route('search', ['q' => str_repeat('a', 256)]))
            ->assertUnprocessable()->assertJsonValidationErrors('q');
    }

    public function test_registration_rolls_back_when_default_role_is_missing(): void
    {
        $email = 'fixture@example.test';
        $this->post('/register', [
            'name' => 'Audit Fixture',
            'email' => $email,
            'password' => 'ExamplePassword123!',
            'password_confirmation' => 'ExamplePassword123!',
        ])->assertServerError();

        $this->assertDatabaseMissing('users', ['email' => $email]);
        $this->assertGuest();
    }

    public function test_dashboard_preserves_deadline_counts_with_four_queries(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 12)->startOfDay());
        $creator = User::factory()->create()->id;
        Lead::create(['created_by' => $creator, 'name' => 'Due today', 'status' => 'new', 'follow_up_date' => now()]);
        Lead::create(['created_by' => $creator, 'name' => 'Future', 'status' => 'new', 'follow_up_date' => now()->addDay()]);
        Lead::create(['created_by' => $creator, 'name' => 'Lost', 'status' => 'lost', 'follow_up_date' => now()]);
        Deal::create(['created_by' => $creator, 'title' => 'Week boundary', 'value' => 10, 'stage' => 'new_deal', 'expected_closing_date' => now()->addDays(7)]);
        Deal::create(['created_by' => $creator, 'title' => 'Next period', 'value' => 10, 'stage' => 'new_deal', 'expected_closing_date' => now()->addDays(8)]);
        Deal::create(['created_by' => $creator, 'title' => 'Won', 'value' => 10, 'stage' => 'won', 'expected_closing_date' => now()]);
        Deal::create(['created_by' => $creator, 'title' => 'Removed', 'value' => 10, 'stage' => 'new_deal', 'expected_closing_date' => now()])->delete();

        DB::enableQueryLog();
        DB::flushQueryLog();
        $response = app(DashboardController::class)->index(request());
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame([
            'contacts' => 0, 'leads' => 2, 'deals' => 2,
            'tasks' => 0, 'follow_up_due' => 1, 'closing_this_week' => 1,
        ], $response->toResponse(request())->getOriginalContent()->getData()['page']['props']['stats']);
        $this->assertSame(4, $count);
    }
}
