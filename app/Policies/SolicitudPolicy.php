<?php

namespace App\Policies;

use App\Models\Solicitud;
use App\Models\Usuario;

class SolicitudPolicy
{
    public function view(Usuario $u, Solicitud $s): bool
    {
        return $u->tieneRol('Administrador') || $this->esDueno($u, $s) || $this->esResponsable($u, $s);
    }

    public function create(Usuario $u): bool
    {
        return $u->tieneRol('Instructor');
    }

    /** CU-27 */
    public function update(Usuario $u, Solicitud $s): bool
    {
        return $this->esDueno($u, $s) && $s->estado === 'registrada';
    }

    /** CU-31 */
    public function cancelar(Usuario $u, Solicitud $s): bool
    {
        return $this->update($u, $s) && ! $s->asignaciones()->exists();
    }

    /** CU-23 */
    public function asignar(Usuario $u, Solicitud $s): bool
    {
        return $u->tieneRol('Administrador') && $s->estado === 'registrada';
    }

    /** CU-24 */
    public function reasignar(Usuario $u, Solicitud $s): bool
    {
        return $u->tieneRol('Administrador') && in_array($s->estado, ['asignada', 'en_atencion'], true);
    }

    /** CU-28 */
    public function observar(Usuario $u, Solicitud $s): bool
    {
        return $this->esResponsable($u, $s) && in_array($s->estado, ['asignada', 'en_atencion'], true);
    }

    /** CU-29 */
    public function cerrar(Usuario $u, Solicitud $s): bool
    {
        return $this->esResponsable($u, $s) && $s->estado === 'en_atencion';
    }

    /** CU-30 */
    public function adjuntar(Usuario $u, Solicitud $s): bool
    {
        return $this->esDueno($u, $s) && ! in_array($s->estado, ['cerrada', 'cancelada'], true);
    }

    /** CU-33 */
    public function calificar(Usuario $u, Solicitud $s): bool
    {
        return $this->esDueno($u, $s) && $s->estado === 'cerrada' && $s->calificacion === null;
    }

    private function esDueno(Usuario $u, Solicitud $s): bool
    {
        return $u->tieneRol('Instructor') && (int) $s->id_usuario === (int) $u->id_usuario;
    }

    private function esResponsable(Usuario $u, Solicitud $s): bool
    {
        return $u->tieneRol('TIC', 'Seguridad')
            && $s->asignaciones()
                ->where('estado_asignacion', 'activa')
                ->where('id_usuario_atiende', $u->id_usuario)
                ->exists();
    }
}
