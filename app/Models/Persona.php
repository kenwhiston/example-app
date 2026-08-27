<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'apellidos', 'email', 'telefono'])]
class Persona extends Model
{
	public function capacitaciones()
	{
		return $this->hasMany(Certificado::class);
	}
}