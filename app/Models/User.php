<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Caché por petición de permisos resueltos.
     *
     * @var array<string, bool>|null
     */
    protected ?array $resolvedPermisosCache = null;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'rol_id',
        'area_de_trabajo',
        'creado_por',
        'Estado',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin()
    {
        return $this->is_admin;
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }

    public function procesos()
    {
        return $this->belongsToMany(Proceso::class, 'proceso_usuario', 'user_id', 'proceso_id')
            ->withTimestamps();
    }

    public function permisosDirectos()
    {
        return $this->belongsToMany(Permiso::class, 'usuario_permiso', 'user_id', 'permiso_id')
            ->withPivot('permitido')
            ->withTimestamps();
    }

    /**
     * Obtiene el rol efectivo usando rol_id o el respaldo numérico area_de_trabajo.
     */
    public function effectiveRol(): ?Rol
    {
        if ($this->rol_id) {
            return $this->relationLoaded('rol') ? $this->getRelation('rol') : $this->rol()->first();
        }

        if (is_numeric($this->area_de_trabajo) && (int) $this->area_de_trabajo > 0) {
            return Rol::find((int) $this->area_de_trabajo);
        }

        return null;
    }

    /**
     * Mapa de permisos efectivos (usuario sobrescribe rol; is_admin conserva acceso completo).
     *
     * @return array<string, bool>
     */
    public function permisosEfectivos(): array
    {
        if ($this->resolvedPermisosCache !== null) {
            return $this->resolvedPermisosCache;
        }

        $map = [];
        $rol = $this->effectiveRol();

        // Compatibilidad con registros heredados marcados como texto agronómico
        if ($this->area_de_trabajo === 'Agronómico ing') {
            $map['powerbi.view'] = true;
        }

        try {
            if ($rol) {
                $roleClaves = $rol->permisos()->pluck('clave')->all();
                foreach ($roleClaves as $clave) {
                    $map[$clave] = true;
                }
            }

            $overrides = $this->permisosDirectos()->get(['permisos.clave']);
            foreach ($overrides as $perm) {
                $map[$perm->clave] = (bool) $perm->pivot->permitido;
            }
        } catch (\Illuminate\Database\QueryException $e) {
            // Respaldo mientras la migración de permisos aún no se haya ejecutado en algún entorno
            if ($e->getCode() !== '42S02' && !str_contains($e->getMessage(), '1146')) {
                throw $e;
            }

            foreach (['documentos.view', 'sgc.view', 'reservas.view', 'eventos.view', 'cumpleanos.view', 'multimedia.view'] as $baseClave) {
                $map[$baseClave] = true;
            }
            $rolId = $rol ? (int) $rol->id : (is_numeric($this->area_de_trabajo) ? (int) $this->area_de_trabajo : 0);
            if (in_array($rolId, [1, 2], true)) {
                $map['powerbi.view'] = true;
            }
            if ($rolId === 5) {
                $map['reservas.approve'] = true;
            }
            if ($rolId === 10) {
                $map['reservas.attend'] = true;
            }

            return $map;
        }

        $this->resolvedPermisosCache = $map;

        return $this->resolvedPermisosCache;
    }

    public function tienePermiso(string $clave): bool
    {
        if ((bool) $this->is_admin) {
            return true;
        }

        $map = $this->permisosEfectivos();

        return !empty($map[$clave]);
    }

    /**
     * @param  array<int, string>  $claves
     */
    public function tieneAlgunPermiso(array $claves): bool
    {
        if ((bool) $this->is_admin) {
            return true;
        }

        foreach ($claves as $clave) {
            if ($this->tienePermiso($clave)) {
                return true;
            }
        }

        return false;
    }

    public function clearPermisosCache(): void
    {
        $this->resolvedPermisosCache = null;
    }

    public function tieneRol($slug)
    {
        return $this->rol && $this->rol->slug === $slug;
    }

    public function rol_usuario($rol_user)
    {
        if ($this->is_admin == $rol_user) {
            return 1;
        }

        if ((string) $rol_user === '1' && $this->tienePermiso('sitio_publico.manage')) {
            return 1;
        }

        return 0;
    }

    public function descargasSGC()
    {
        return $this->hasMany(DocumentoDescarga::class);
    }

    public function solicitudesAjuste()
    {
        return $this->hasMany(SolicitudAjuste::class);
    }
}
