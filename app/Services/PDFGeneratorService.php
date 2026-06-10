<?php

namespace App\Services;

use App\Models\Property;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PDFGeneratorService
{
    public function generate(Property $property): string
    {
        $user = $property->user;

        $data = [
            'property' => $property,
            'user' => $user,
            'logo_path' => $user->logo_path ? storage_path('app/public/' . $user->logo_path) : null,
            'avatar_path' => $user->avatar_path,
            'generated_at' => now()->format('d/m/Y \à\s H:i'),
        ];

        $pdf = Pdf::loadView('pdf.ficha_imovel', $data);
        $pdf->setPaper('A4');

        $filename = 'pdfs/ficha_' . $property->id . '.pdf';
        $path = 'public/' . $filename;

        Storage::put($path, $pdf->output());

        return $filename;
    }
}