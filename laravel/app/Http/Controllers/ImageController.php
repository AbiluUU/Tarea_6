<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function showForm()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120' // 5MB max
        ]);

        $file = $request->file('image');
        // Guardar temporalmente en storage/app/public/temp (o solo en memoria si prefieres)
        $path = $file->store('temp', 'public');
        $fullPath = storage_path('app/public/' . $path);
        $imageContents = file_get_contents($fullPath);
        $b64 = base64_encode($imageContents);
        // Añadir prefijo para consistencia: "data:image/jpeg;base64,..."
        $prefix = 'data:' . $file->getMimeType() . ';base64,';
        $b64_with_header = $prefix . $b64;

        // Llamar microservicio
        $mlUrl = config('services.ml_service.url', env('ML_SERVICE_URL', 'http://127.0.0.1:8000/classify_image'));

        try {
            $response = Http::timeout(30)->post($mlUrl, [
                'image_b64' => $b64_with_header
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al conectar con el servicio de ML: ' . $e->getMessage()]);
        }

        if (!$response->successful()) {
            $msg = $response->body();
            return back()->withErrors(['error' => 'Servicio ML respondió error: ' . $msg]);
        }

        $respJson = $response->json();
        // Eliminar archivo temporal si quieres:
        // Storage::disk('public')->delete($path);

        return view('result', [
            'image_url' => asset('storage/' . $path),
            'ml_response' => $respJson
        ]);
    }
}
