<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_registrations_and_approve_an_organization(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $organization = User::factory()->create([
            'role' => 'organizacion',
            'nombre_organizacion' => 'Manos Verdes',
            'organizacion_aprobada' => false,
        ]);
        User::factory()->create(['name' => 'Voluntario inscrito']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Manos Verdes')
            ->assertSee('Voluntario inscrito')
            ->assertSee('Pendiente');

        $this->patch(route('admin.organizaciones.aprobar', $organization))
            ->assertRedirect(route('admin.index'));

        $this->assertDatabaseHas('users', [
            'id' => $organization->id,
            'organizacion_aprobada' => true,
        ]);

        $this->actingAs($organization->refresh())
            ->get(route('oportunidades.create'))
            ->assertOk();
    }

    public function test_non_admin_cannot_access_admin_panel_or_approve_organizations(): void
    {
        $user = User::factory()->create();
        $organization = User::factory()->create(['role' => 'organizacion']);

        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertForbidden();

        $this->patch(route('admin.organizaciones.aprobar', $organization))
            ->assertForbidden();
    }

    public function test_admin_can_delete_volunteers_and_organizations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $volunteer = User::factory()->create();
        $organization = User::factory()->create(['role' => 'organizacion']);

        $this->actingAs($admin)
            ->delete(route('admin.usuarios.destroy', $volunteer))
            ->assertRedirect(route('admin.index'));

        $this->delete(route('admin.organizaciones.destroy', $organization))
            ->assertRedirect(route('admin.index'));

        $this->assertDatabaseMissing('users', ['id' => $volunteer->id]);
        $this->assertDatabaseMissing('users', ['id' => $organization->id]);
    }

    public function test_new_organization_registrations_wait_for_admin_approval(): void
    {
        $this->post(route('custom.register'), [
            'name' => 'Representante',
            'email' => 'organizacion@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'organizacion',
            'nombre_organizacion' => 'Nueva organización',
            'descripcion_organizacion' => 'Apoyo comunitario',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'organizacion@example.com',
            'role' => 'organizacion',
            'organizacion_aprobada' => false,
            'descripcion_organizacion' => 'Apoyo comunitario',
        ]);

        $this->get(route('oportunidades.create'))->assertForbidden();
    }
}
