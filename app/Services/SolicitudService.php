<?php

namespace App\Services;

use App\Models\Notificacion;
use App\Models\Seguimiento;
use App\Models\Solicitud;
use App\Models\Usuario;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Operaciones que tocan varias tablas. Cada una bloquea la solicitud y vuelve a
 * comprobar el permiso dentro de la transacción para evitar cambios simultáneos.
 */
class SolicitudService
{
    public function registrar(Usuario $instructor, array $datos): Solicitud
    {
        return DB::transaction(function () use ($instructor, $datos) {
            $solicitud = Solicitud::create([
                'id_usuario' => $instructor->id_usuario,
                'fecha' => now(),
                'descripcion' => $datos['descripcion'],
                'prioridad' => $datos['prioridad'],
                'estado' => 'registrada',
            ]);

            $solicitud->ambientes()->sync([$datos['id_ambiente']]);
            $solicitud->servicios()->sync($datos['servicios']);

            Usuario::where('estado', 'activo')
                ->whereHas('rol', fn ($q) => $q->where('nombre_rol', 'Administrador'))
                ->get()
                ->each(fn ($admin) => $this->notificar(
                    $admin->id_usuario, $solicitud, 'sistema',
                    "Nueva solicitud #{$solicitud->id_solicitud} pendiente de asignación."
                ));

            return $solicitud;
        });
    }

    public function modificar(Solicitud $solicitud, array $datos): void
    {
        $this->bloqueada($solicitud, 'update', function (Solicitud $s) use ($datos) {
            $s->update(['descripcion' => $datos['descripcion'], 'prioridad' => $datos['prioridad']]);
            $s->ambientes()->sync([$datos['id_ambiente']]);
            $s->servicios()->sync($datos['servicios']);
        });
    }

    public function cancelar(Solicitud $solicitud): void
    {
        $this->bloqueada($solicitud, 'cancelar', fn (Solicitud $s) => $s->update(['estado' => 'cancelada']));
    }

    /** CU-23 y CU-24: la asignación anterior se conserva como inactiva. */
    public function asignar(Solicitud $solicitud, Usuario $admin, Usuario $responsable, string $permiso): void
    {
        $this->bloqueada($solicitud, $permiso, function (Solicitud $s) use ($admin, $responsable) {
            $s->asignaciones()->where('estado_asignacion', 'activa')->update(['estado_asignacion' => 'inactiva']);

            $asignacion = $s->asignaciones()->create([
                'id_usuario_asigna' => $admin->id_usuario,
                'id_usuario_atiende' => $responsable->id_usuario,
                'fecha_asignacion' => now(),
                'estado_asignacion' => 'activa',
            ]);

            $this->seguir($s, $asignacion->id_asignacion, $admin, 'asignada', "Asignada a {$responsable->nombre_completo}.");
            $this->notificar($responsable->id_usuario, $s, 'asignacion', "Se le asignó la solicitud #{$s->id_solicitud}.");
            $this->notificar($s->id_usuario, $s, 'asignacion', "Su solicitud #{$s->id_solicitud} fue asignada.");
        });
    }

    /** CU-28: la primera observación pasa la solicitud a "en atención". */
    public function observar(Solicitud $solicitud, Usuario $responsable, string $comentario): void
    {
        $this->bloqueada($solicitud, 'observar', function (Solicitud $s) use ($responsable, $comentario) {
            $empieza = $s->estado === 'asignada';
            $this->seguir($s, $s->asignacionActiva->id_asignacion, $responsable, 'en_atencion', $comentario);

            if ($empieza) {
                $this->notificar($s->id_usuario, $s, 'cambio_estado', "Su solicitud #{$s->id_solicitud} está en atención.");
            }
        });
    }

    public function cerrar(Solicitud $solicitud, Usuario $responsable, string $solucion): void
    {
        $this->bloqueada($solicitud, 'cerrar', function (Solicitud $s) use ($responsable, $solucion) {
            $this->seguir($s, $s->asignacionActiva->id_asignacion, $responsable, 'cerrada', $solucion);
            $this->notificar($s->id_usuario, $s, 'cambio_estado', "Su solicitud #{$s->id_solicitud} fue cerrada. Ya puede calificarla.");
        });
    }

    public function calificar(Solicitud $solicitud, int $nota, ?string $comentario): void
    {
        $this->bloqueada($solicitud, 'calificar', fn (Solicitud $s) => $s->update([
            'calificacion' => $nota,
            'comentario_calificacion' => $comentario,
        ]));
    }

    private function bloqueada(Solicitud $solicitud, string $permiso, Closure $accion): void
    {
        DB::transaction(function () use ($solicitud, $permiso, $accion) {
            $actual = Solicitud::lockForUpdate()->findOrFail($solicitud->id_solicitud);
            Gate::authorize($permiso, $actual);
            $accion($actual);
        });
    }

    private function seguir(Solicitud $s, int $idAsignacion, Usuario $usuario, string $estado, string $comentario): void
    {
        $s->update(['estado' => $estado]);
        Seguimiento::create([
            'id_asignacion' => $idAsignacion,
            'id_usuario' => $usuario->id_usuario,
            'fecha' => now(),
            'estado_nuevo' => $estado,
            'comentario' => $comentario,
        ]);
    }

    private function notificar(int $idUsuario, Solicitud $s, string $tipo, string $mensaje): void
    {
        Notificacion::create([
            'id_usuario' => $idUsuario,
            'id_solicitud' => $s->id_solicitud,
            'fecha' => now(),
            'mensaje' => $mensaje,
            'estado' => 'no_leida',
            'tipo' => $tipo,
        ]);
    }
}
