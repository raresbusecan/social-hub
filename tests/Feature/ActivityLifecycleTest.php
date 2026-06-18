<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use App\Models\ActivityConfirmation;
use App\Services\ActivityFinalizationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $creator;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create();
        $this->category = Category::create([
            'name' => 'Sports',
            'slug' => 'sports'
        ]);
    }

    public function test_activity_creation_defaults_to_pending_participants()
    {
        $this->actingAs($this->creator);

        $response = $this->post(route('activities.store'), [
            'category_id' => $this->category->id,
            'title' => 'Football Match',
            'description' => 'A casual game of football.',
            'location' => 'Central Park',
            'max_participants' => 3,
            'starts_at' => now()->addHours(5)->format('Y-m-d H:i:s'),
        ]);

        $activity = Activity::first();
        $this->assertEquals('pending_participants', $activity->status);
        $this->assertTrue($activity->hasJoined($this->creator));
    }

    public function test_user_cannot_join_past_registration_deadline()
    {
        $activity = Activity::create([
            'creator_id' => $this->creator->id,
            'category_id' => $this->category->id,
            'title' => 'Football Match',
            'description' => 'A casual game of football.',
            'location' => 'Central Park',
            'max_participants' => 5,
            'starts_at' => now()->addHour(), // 1 hour in the future (deadline was 2 hours before start!)
            'ends_at' => now()->addHours(3),
            'status' => 'pending_participants',
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('activities.join', $activity));
        
        $response->assertSessionHasErrors('join');
        $this->assertFalse($activity->hasJoined($user));
    }

    public function test_activity_transitions_to_active_when_max_participants_is_reached()
    {
        $activity = Activity::create([
            'creator_id' => $this->creator->id,
            'category_id' => $this->category->id,
            'title' => 'Football Match',
            'description' => 'A casual game of football.',
            'location' => 'Central Park',
            'max_participants' => 2, // Creator + 1 more
            'starts_at' => now()->addHours(4),
            'ends_at' => now()->addHours(6),
            'status' => 'pending_participants',
        ]);

        // Etapează creatorul
        $activity->participants()->attach($this->creator->id, ['status' => 'approved']);

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('activities.join', $activity));

        $activity->refresh();
        $this->assertEquals('active', $activity->status);
    }

    public function test_activity_transitions_to_pending_confirmation_after_ends_at()
    {
        $activity = Activity::create([
            'creator_id' => $this->creator->id,
            'category_id' => $this->category->id,
            'title' => 'Ended Match',
            'description' => 'A game that has ended.',
            'location' => 'Central Park',
            'max_participants' => 2,
            'starts_at' => now()->subHours(3),
            'ends_at' => now()->subHour(), // Ended 1 hour ago
            'status' => 'active',
        ]);

        $activity->participants()->attach($this->creator->id, ['status' => 'approved']);

        // Apelează actualizarea stării
        ActivityFinalizationService::updateStatuses();

        $activity->refresh();
        $this->assertEquals('pending_confirmation', $activity->status);
    }

    public function test_activity_is_finalized_instantly_when_completed_votes_reach_80_percent()
    {
        $activity = Activity::create([
            'creator_id' => $this->creator->id,
            'category_id' => $this->category->id,
            'title' => 'Voting Match',
            'description' => 'A game waiting for votes.',
            'location' => 'Central Park',
            'max_participants' => 5,
            'starts_at' => now()->subHours(5),
            'ends_at' => now()->subHours(2),
            'status' => 'pending_confirmation',
        ]);

        $users = User::factory()->count(4)->create();
        $activity->participants()->attach($this->creator->id, ['status' => 'approved']);
        foreach ($users as $u) {
            $activity->participants()->attach($u->id, ['status' => 'approved']);
        }

        // Avem 5 participanți (inclusiv creatorul).
        // 80% din 5 înseamnă 4 voturi. Votăm 'completed' cu 4 utilizatori.
        $this->actingAs($this->creator);
        $this->post(route('activities.confirm-completion', $activity), ['status' => 'completed']);

        foreach ($users->take(3) as $u) {
            $this->actingAs($u);
            $this->post(route('activities.confirm-completion', $activity), ['status' => 'completed']);
        }

        $activity->refresh();
        $this->assertEquals('auto_finalized', $activity->status);
    }

    public function test_activity_is_sent_to_review_when_not_completed_votes_exceed_20_percent()
    {
        $activity = Activity::create([
            'creator_id' => $this->creator->id,
            'category_id' => $this->category->id,
            'title' => 'Disputed Match',
            'description' => 'A game that has ended with dispute.',
            'location' => 'Central Park',
            'max_participants' => 5,
            'starts_at' => now()->subHours(5),
            'ends_at' => now()->subHours(2),
            'status' => 'pending_confirmation',
        ]);

        $users = User::factory()->count(4)->create();
        $activity->participants()->attach($this->creator->id, ['status' => 'approved']);
        foreach ($users as $u) {
            $activity->participants()->attach($u->id, ['status' => 'approved']);
        }

        // Avem 5 participanți. 2 dintre ei votează 'not_completed' (> 20% nefinalizată).
        $this->actingAs($this->creator);
        $this->post(route('activities.confirm-completion', $activity), ['status' => 'not_completed']);

        $this->actingAs($users[0]);
        $this->post(route('activities.confirm-completion', $activity), ['status' => 'not_completed']);

        $activity->refresh();
        $this->assertEquals('admin_review', $activity->status);
    }
}
