<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_change_password_with_correct_current_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old_password'),
        ]);

        $response = $this->actingAs($user)
            ->post(route('admin.password.update'), [
                'current_password' => 'old_password',
                'new_password' => 'new_password123',
                'new_password_confirmation' => 'new_password123',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Password berhasil diperbarui!');

        $this->assertTrue(Hash::check('new_password123', $user->fresh()->password));
    }

    public function test_user_cannot_change_password_with_incorrect_current_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old_password'),
        ]);

        $response = $this->actingAs($user)
            ->post(route('admin.password.update'), [
                'current_password' => 'wrong_password',
                'new_password' => 'new_password123',
                'new_password_confirmation' => 'new_password123',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['current_password']);
        $this->assertTrue(Hash::check('old_password', $user->fresh()->password));
    }
}
