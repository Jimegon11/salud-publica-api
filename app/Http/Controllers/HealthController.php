<?php

namespace App\Http\Controllers;

use App\Http\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    private function patient(string $id): User
    {
        abort_unless(ctype_digit($id), 404);

        return User::where('role', 'paciente')->whereKey($id)->firstOrFail();
    }

    private function file(User $user): JsonResponse
    {
        return ApiResponse::send('Ficha e historial.', $user->load('records.doctor:id,name'));
    }

    public function mine(Request $request): JsonResponse
    {
        return $this->file($request->user());
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'weight_kg' => 'required_without:height_cm|numeric|decimal:0,2|between:0.01,999',
            'height_cm' => 'required_without:weight_kg|numeric|decimal:0,2|between:1,300',
            'allergies' => 'prohibited',
            'role' => 'prohibited',
        ]);
        $request->user()->update($data);

        return ApiResponse::send('Medidas actualizadas.', $request->user()->refresh());
    }

    public function show(string $id): JsonResponse
    {
        return $this->file($this->patient($id));
    }

    public function addRecord(Request $request, string $id): JsonResponse
    {
        $patient = $this->patient($id);
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'diagnosis' => 'required|string|max:2000',
            'treatment' => 'required|string|max:2000',
            'doctor_id' => 'prohibited',
            'patient_id' => 'prohibited',
        ]);
        $record = $patient->records()->create($data + ['doctor_id' => $request->user()->id]);

        return ApiResponse::send('Entrada añadida.', $record->load('doctor:id,name'), 201);
    }

    public function allergies(Request $request, string $id): JsonResponse
    {
        $patient = $this->patient($id);
        $data = $request->validate([
            'allergies' => 'present|array|list|max:50',
            'allergies.*' => 'required|string|max:100|distinct:ignore_case',
        ]);
        $patient->update($data);

        return ApiResponse::send('Alergias actualizadas.', $patient);
    }
}
