<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Oportunidad;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OpportunityNotificationsAndImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_accepting_a_volunteer_sends_email_and_dashboard_notification(): void
    {
        $organizationUser = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
        ]);
        $volunteer = User::factory()->create(['role' => 'voluntario']);
        $opportunity = $this->createOpportunity($organizationUser);
        $application = Postulacion::create([
            'user_id' => $volunteer->id,
            'oportunidad_id' => $opportunity->getKey(),
            'estado' => 'pendiente',
            'mensaje' => 'Me interesa participar.',
        ]);
        Event::fake([NotificationSent::class]);

        $this->actingAs($organizationUser)
            ->post(route('postulaciones.estado', $application), ['estado' => 'aceptado'])
            ->assertSessionHas('success', 'Estado actualizado y notificación enviada al voluntario.');

        $this->assertDatabaseHas('postulaciones', [
            'id' => $application->id,
            'estado' => 'aceptado',
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $volunteer->id,
            'type' => PostulacionEstadoActualizado::class,
        ]);
        $this->assertSame(
            ['database', 'mail'],
            (new PostulacionEstadoActualizado('aceptado', 'Reforestación'))->via($volunteer)
        );
        Event::assertDispatched(NotificationSent::class, fn (NotificationSent $event) => $event->channel === 'mail'
            && $event->notifiable->is($volunteer));

        $this->actingAs($volunteer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('fue aceptada')
            ->assertSee('Plantación de árboles nativos');
    }

    public function test_organization_cannot_change_another_organizations_application(): void
    {
        $owner = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
        ]);
        $otherOrganization = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
        ]);
        $volunteer = User::factory()->create(['role' => 'voluntario']);
        $opportunity = $this->createOpportunity($owner);
        $application = Postulacion::create([
            'user_id' => $volunteer->id,
            'oportunidad_id' => $opportunity->getKey(),
            'estado' => 'pendiente',
        ]);

        $this->actingAs($otherOrganization)
            ->post(route('postulaciones.estado', $application), ['estado' => 'rechazado'])
            ->assertForbidden();

        $this->assertDatabaseHas('postulaciones', [
            'id' => $application->id,
            'estado' => 'pendiente',
        ]);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_rejected_application_creates_a_rejection_notification(): void
    {
        $organizationUser = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
        ]);
        $volunteer = User::factory()->create(['role' => 'voluntario']);
        $opportunity = $this->createOpportunity($organizationUser);
        $application = Postulacion::create([
            'user_id' => $volunteer->id,
            'oportunidad_id' => $opportunity->getKey(),
            'estado' => 'pendiente',
        ]);

        $this->actingAs($organizationUser)
            ->post(route('postulaciones.estado', $application), ['estado' => 'rechazado'])
            ->assertRedirect();

        $notification = $volunteer->notifications()->firstOrFail();
        $this->assertSame('rechazado', $notification->data['estado']);
        $this->assertSame('Tu postulación a "Reforestación" no fue aceptada.', $notification->data['mensaje']);

        $this->actingAs($volunteer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('no fue aceptada');
    }

    public function test_organization_can_upload_an_image_for_a_new_opportunity(): void
    {
        Storage::fake('public');
        $organizationUser = User::factory()->create([
            'role' => 'organizacion',
            'organizacion_aprobada' => true,
            'nombre_organizacion' => 'Manos Verdes',
        ]);

        $this->actingAs($organizationUser)
            ->post(route('oportunidades.store'), [
                'titulo' => 'Jornada de reforestación',
                'categoria' => 'Medio Ambiente',
                'ubicacion' => 'Cusco',
                'fecha' => '2026-12-01',
                'hora_inicio' => '09:30',
                'hora_fin' => '12:00',
                'cupos' => 10,
                'descripcion' => 'Plantación de árboles nativos.',
                'imagen' => UploadedFile::fake()->image('jornada.jpg'),
            ])
            ->assertRedirect(route('dashboard'));

        $opportunity = Oportunidad::firstOrFail();
        $this->assertNotNull($opportunity->imagen);
        Storage::disk('public')->assertExists($opportunity->imagen);

        $this->get(route('oportunidades.show', $opportunity->getKey()))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($opportunity->imagen));
    }

    private function createOpportunity(User $owner): Oportunidad
    {
        $organization = Organizacion::create([
            'user_id' => $owner->id,
            'nombre' => 'Manos Verdes',
            'descripcion' => 'Apoyo comunitario',
        ]);
        $category = Categoria::firstOrCreate(['nombre' => 'Medio Ambiente']);

        return Oportunidad::create([
            'id_organizacion' => $organization->getKey(),
            'id_categoria' => $category->getKey(),
            'user_id' => $owner->id,
            'titulo' => 'Reforestación',
            'descripcion' => 'Plantación de árboles nativos.',
            'ubicacion' => 'Cusco',
            'fecha' => '2026-12-01',
            'hora_inicio' => '09:30',
            'hora_fin' => '12:00',
            'cupos' => 10,
        ]);
    }
}
