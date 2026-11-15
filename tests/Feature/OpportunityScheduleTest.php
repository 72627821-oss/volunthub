<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_organization_can_publish_an_opportunity_with_start_and_end_times(): void
    {
        $organization = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
            'nombre_organizacion' => 'Manos Verdes',
        ]);

        $this->actingAs($organization)
            ->post(route('oportunidades.store'), [
                'titulo' => 'Jornada de reforestación',
                'categoria' => 'Medio Ambiente',
                'ubicacion' => 'Cusco',
                'fecha' => '2026-12-01',
                'hora_inicio' => '09:30',
                'hora_fin' => '12:00',
                'cupos' => 10,
                'descripcion' => 'Plantación de árboles nativos.',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('oportunidades', [
            'titulo' => 'Jornada de reforestación',
            'fecha' => '2026-12-01',
            'hora_inicio' => '09:30',
            'hora_fin' => '12:00',
            'cupos' => 10,
        ]);

        $opportunityId = \App\Models\Oportunidad::query()->value('id_oportunidad');

        $this->get(route('oportunidades.show', $opportunityId))
            ->assertOk()
            ->assertSee('09:30 - 12:00');
    }

    public function test_opportunity_end_time_must_be_after_start_time(): void
    {
        $organization = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
        ]);

        $this->actingAs($organization)
            ->from(route('oportunidades.create'))
            ->post(route('oportunidades.store'), [
                'titulo' => 'Jornada de reforestación',
                'categoria' => 'Medio Ambiente',
                'ubicacion' => 'Cusco',
                'fecha' => '2026-12-01',
                'hora_inicio' => '12:00',
                'hora_fin' => '09:30',
                'cupos' => 10,
                'descripcion' => 'Plantación de árboles nativos.',
            ])
            ->assertSessionHasErrors('hora_fin');
    }
}
