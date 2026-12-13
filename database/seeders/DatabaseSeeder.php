<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Datos ficticios solo para entornos locales.');
        }

        $doctor = $this->demo('medico', 'Vega Demo', 68, 173);
        $ana = $this->demo('ana', 'Ana Ejemplo', 60, 165);
        $leo = $this->demo('leo', 'Leo Ejemplo', 74, 180);

        foreach ([$ana, $leo] as $patient) {
            $patient->records()->firstOrCreate([
                'date' => '2025-01-10',
                'doctor_id' => $doctor->id,
                'diagnosis' => 'Revisión simulada de '.$patient->name,
                'treatment' => 'Seguimiento ficticio',
            ]);
        }
    }

    private function demo(string $alias, string $name, int $weight, int $height): User
    {
        $user = User::firstOrNew(['email' => $alias.'@example.test']);
        if (! $user->exists) {
            $user->role = $alias === 'medico' ? 'medico' : 'paciente';
            $user->fill([
                'name' => $name, 'password' => 'DemoSalud!2026',
                'weight_kg' => $weight, 'height_cm' => $height,
                'allergies' => $alias === 'leo' ? ['Polen'] : [],
            ])->save();
        }

        return $user;
    }
}
