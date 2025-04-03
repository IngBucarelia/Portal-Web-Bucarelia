<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PowerbiUrl extends Model
{
    use HasFactory;

    protected $table = 'powerbi_url';
    protected $fillable = ['url'];
}
