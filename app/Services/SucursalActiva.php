<?php

namespace App\Services;

use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

/**
 * Sucursal con la que se está trabajando en el panel.
 *
 * - Un usuario con sucursal asignada (administrador de sucursal, mesero) siempre
 *   trabaja en la suya y no puede cambiarla.
 * - Un administrador general elige una sucursal o "todas" (null); la elección
 *   se guarda en la sesión.
 */
class SucursalActiva
{
    public const CLAVE_SESION = 'sucursal_activa_id';

    protected bool $resuelta = false;

    protected ?Sucursal $sucursal = null;

    public function __construct(protected Session $session) {}

    /**
     * Id de la sucursal activa, o null si se ven todas.
     */
    public function id(): ?int
    {
        return $this->sucursal()?->id;
    }

    public function sucursal(): ?Sucursal
    {
        if ($this->resuelta) {
            return $this->sucursal;
        }

        $this->resuelta = true;
        $usuario = $this->usuario();

        if ($usuario?->sucursal_id !== null) {
            return $this->sucursal = $usuario->sucursal;
        }

        $idElegido = $this->session->get(self::CLAVE_SESION);

        return $this->sucursal = $idElegido ? Sucursal::find($idElegido) : null;
    }

    /**
     * Si el usuario puede cambiar de sucursal (solo el administrador general).
     */
    public function puedeCambiar(): bool
    {
        return (bool) $this->usuario()?->esAdministradorGeneral();
    }

    /**
     * Cambia la sucursal activa del administrador general. Null = todas.
     */
    public function cambiar(?int $sucursalId): void
    {
        $this->session->put(self::CLAVE_SESION, $sucursalId);
        $this->resuelta = false;
    }

    protected function usuario(): ?Usuario
    {
        $usuario = Auth::user();

        return $usuario instanceof Usuario ? $usuario : null;
    }
}
