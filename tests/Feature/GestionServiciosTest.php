<?php

namespace Tests\Feature;

use App\Models\Ambiente;
use App\Models\Servicio;
use App\Models\Solicitud;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionServiciosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function usuario(string $correo): Usuario
    {
        return Usuario::where('correo', $correo)->firstOrFail();
    }

    private function datos(): array
    {
        return [
            'id_ambiente' => Ambiente::first()->id_ambiente,
            'servicios' => [Servicio::first()->id_servicio],
            'prioridad' => 'alta',
            'descripcion' => 'El computador no enciende',
        ];
    }

    private function registrar(): Solicitud
    {
        $this->actingAs($this->usuario('mvargas@sena.edu.co'))->post('/solicitudes', $this->datos());

        return Solicitud::latest('id_solicitud')->firstOrFail();
    }

    public function test_inicio_de_sesion(): void
    {
        $this->post('/login', ['email' => 'mvargas@sena.edu.co', 'password' => 'Bolt2026'])
            ->assertRedirect('/solicitudes');
        $this->assertAuthenticated();
    }

    public function test_solo_el_administrador_gestiona_el_catalogo(): void
    {
        $this->actingAs($this->usuario('mvargas@sena.edu.co'))->get('/servicios')->assertForbidden();

        $this->actingAs($this->usuario('mlopez@sena.edu.co'))
            ->post('/servicios', ['nombre_servicio' => 'Redes'])
            ->assertRedirect('/servicios');
        $this->assertDatabaseHas('servicio', ['nombre_servicio' => 'Redes', 'estado' => 'activo']);
    }

    public function test_flujo_completo_de_una_solicitud(): void
    {
        $solicitud = $this->registrar();
        $base = "/solicitudes/{$solicitud->id_solicitud}";
        $tic = $this->usuario('mvalderrama@sena.edu.co');

        $this->actingAs($this->usuario('mlopez@sena.edu.co'))
            ->post("$base/asignacion", ['id_responsable' => $tic->id_usuario]);
        $this->assertSame('asignada', $solicitud->fresh()->estado);

        // No se puede cerrar sin haber iniciado la atención.
        $this->actingAs($tic)->patch("$base/cerrar", ['solucion' => 'Listo'])->assertForbidden();

        $this->actingAs($tic)->post("$base/observaciones", ['comentario' => 'Revisando']);
        $this->assertSame('en_atencion', $solicitud->fresh()->estado);

        $this->actingAs($tic)->patch("$base/cerrar", ['solucion' => 'Se cambió el cable']);
        $this->assertSame('cerrada', $solicitud->fresh()->estado);

        $this->actingAs($this->usuario('mvargas@sena.edu.co'))->post("$base/calificacion", ['calificacion' => 5]);
        $this->assertSame(5, $solicitud->fresh()->calificacion);
    }

    public function test_una_solicitud_asignada_no_se_modifica_ni_cancela(): void
    {
        $solicitud = $this->registrar();
        $base = "/solicitudes/{$solicitud->id_solicitud}";

        $this->actingAs($this->usuario('mlopez@sena.edu.co'))
            ->post("$base/asignacion", ['id_responsable' => $this->usuario('mvalderrama@sena.edu.co')->id_usuario]);

        $instructor = $this->usuario('mvargas@sena.edu.co');
        $this->actingAs($instructor)->put($base, $this->datos())->assertForbidden();
        $this->actingAs($instructor)->patch("$base/cancelar")->assertForbidden();
    }

    public function test_las_vistas_cargan(): void
    {
        $this->withoutVite();
        $solicitud = $this->registrar();

        $this->get('/solicitudes')->assertOk();
        $this->get('/solicitudes/create')->assertOk();
        $this->get("/solicitudes/{$solicitud->id_solicitud}")->assertOk();
        $this->get("/solicitudes/{$solicitud->id_solicitud}/edit")->assertOk();

        $this->actingAs($this->usuario('mlopez@sena.edu.co'));
        $this->get('/servicios')->assertOk();
        $this->get('/servicios/create')->assertOk();
        $this->get("/solicitudes/{$solicitud->id_solicitud}")->assertOk();
    }
}
