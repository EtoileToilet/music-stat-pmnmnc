<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/songs/create')->assertRedirect('/login');
    }

    public function test_normal_user_cannot_manage(): void
    {
        $this->actingAs(User::factory()->create())->get('/artists')->assertForbidden();
    }

    public function test_admin_can_manage(): void
    {
        $admin = User::factory()->create()->forceFill(['is_admin' => true]);
        $this->actingAs($admin)->get('/artists')->assertOk();
        $this->get('/songs/create')->assertOk();
    }

    public function test_register_never_creates_admin(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', ['name' => 'B', 'email' => 'b@example.com', 'password' => 'matkhau123',
            'password_confirmation' => 'matkhau123', 'is_admin' => 1])->assertRedirect('/');
        $this->assertFalse((bool) User::first()->is_admin);
    }
}
