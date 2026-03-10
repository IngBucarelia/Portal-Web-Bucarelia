<?php

namespace App\Models;

 use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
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
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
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

    // 🔗 RELACIÓN CON ROL
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }

    // ✔️ Helper opcional
    public function tieneRol($slug)
    {
        return $this->rol && $this->rol->slug === $slug;
    }

    public function rol_usuario($rol_user){

        if($this->is_admin == $rol_user){
            return 1;
        }else{
            return 0;
        }

    }


    public function descargasSGC()
    {
        return $this->hasMany(DocumentoDescarga::class);
    }

    public function solicitudesAjuste()
    {
        return $this->hasMany(SolicitudAjuste::class);
    }
   
    //comento la funcion para en caso de que sea necesario a futuro
   /* public function area_de_trabajo($area){
        if($this->arae_de_trabajo == $area){
            return 1;
        }else{
            return 0;
        }
    }*/
}
