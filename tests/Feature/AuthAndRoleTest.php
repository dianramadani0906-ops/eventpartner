<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $category = EventCategory::create(['name' => 'Konferensi', 'slug' => 'konferensi']);
        $organizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'title' => 'Test Tech Conference',
            'slug' => 'test-tech-conference',
            'short_description' => 'Short desc',
            'description' => 'Full desc',
            'start_date' => now()->addDays(10),
            'location' => 'Jakarta',
            'city' => 'Jakarta',
            'expected_audience' => 1000,
            'status' => 'published',
            'sponsorship_open' => true,
        ]);

        $this->get(route('home'))->assertOk()->assertSee('EVENTPARTNER');
        $this->get(route('events.index'))->assertOk()->assertSee('Test Tech Conference');
        $this->get(route('events.show', $event->slug))->assertOk()->assertSee('Test Tech Conference');
    }

    public function test_public_storage_fallback_serves_public_files_and_blocks_traversal(): void
    {
        $dir = storage_path('app/public/test-posters');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $dir.'/sample.txt';
        file_put_contents($file, 'poster-ok');

        $this->get('/media/test-posters/sample.txt')->assertOk();
        $this->get('/media/../private/secret.txt')->assertNotFound();

        @unlink($file);
        @rmdir($dir);
    }

    public function test_user_can_register_as_sponsor_or_organizer_but_not_admin(): void
    {
        $res = $this->post(route('register.store'), [
            'name' => 'Budi Sponsor',
            'email' => 'budi@sponsor.id',
            'role' => 'admin',
            'organization_name' => 'PT Budi',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $res->assertStatus(302);
        $res->assertSessionHasErrors('role');

        $response = $this->post(route('register.store'), [
            'name' => 'Budi Sponsor',
            'email' => 'budi@sponsor.id',
            'role' => 'sponsor',
            'organization_name' => 'PT Budi Jaya',
            'city' => 'Jakarta',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('sponsor.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'budi@sponsor.id', 'role' => 'sponsor']);
    }

    public function test_login_redirects_by_role_and_rejects_wrong_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.id',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('Secret123!'),
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'Secret123!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
