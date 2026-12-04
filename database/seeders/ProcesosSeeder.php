<?php

namespace Database\Seeders;

use App\Models\Proceso;
use Illuminate\Database\Seeder;

class ProcesosSeeder extends Seeder
{
    public function run(): void
    {
        $procesos = [
            'Agronómico',
            'Almacén',
            'Bienestar Social',
            'Control Interno',
            'Contratación Laboral',
            'Control de Calidad',
            'Control de Equipos de Seguimiento y Medición',
            'Compra de Fruto y Ventas',
            'Compra de Materiales, Insumos y Servicios',
            'Corte y Recolección',
            'Despachos',
            'Documentación del SGC',
            'Extracción de Aceite crudo y Producción de Almendra',
            'Gestión Documental',
            'Gestión Financiera y Administrativa',
            'Gestión Humana',
            'Gestión Informática',
            'Levante y Transporte',
            'Mantenimiento Industrial',
            'Mantenimiento Agrícola',
            'Mantenimiento Locativo',
            'Mantenimiento para la Producción de RFF',
            'Mejora Continua',
            'Nómina',
            'Planeación Estratégica',
            'Producción de RFF',
            'Sanidad Vegetal',
            'Seguridad y Salud en el Trabajo',
            'Servicios Generales',
            'Servicios Industriales',
            'Selección y Formación',
            'Sostenibilidad',
            'Vivero y Siembra',
        ];

        foreach ($procesos as $nombre) {
            Proceso::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
