<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => 'EQ-' . fake()->unique()->numerify('####'),
            'nombre' => fake()->randomElement([
                'Laptop ThinkPad',
                'Monitor LED 24"',
                'Teclado Mecánico',
                'Mouse Inalámbrico',
                'Switch Gigabit 24P',
                'Impresora Láser',
                'Router Empresarial',
                'PC Escritorio OptiPlex',
            ]),
            'marca' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Asus', 'Cisco', 'Logitech', 'Epson']),
            'fecha_adquisicion' => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'estado' => fake()->randomElement(['disponible', 'asignado', 'mantenimiento']),
        ];
    }
}