<?php

namespace App\Http\Controllers;

use App\Models\Venture;
use App\Models\ActivityLog;
use App\Models\VentureModule;
use App\Services\OpenRouterService; // Impor Service yang baru
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    protected $openRouter;

    // Laravel otomatis menyuntikkan OpenRouterService ke sini
    public function __construct(OpenRouterService $openRouter)
    {
        $this->openRouter = $openRouter;
    }

    public function generate(Request $request, Venture $venture, $type)
    {
        if ($venture->user_id !== auth()->id()) abort(403);

        try {
            // 1. Serahkan proses pembuatan konten ke OpenRouterService
            $aiContentArray = $this->openRouter->generateContent($type, $venture);

            // 2. Simpan ke database
            VentureModule::updateOrCreate(
                ['venture_id' => $venture->id, 'module_type' => $type],
                ['content' => $aiContentArray, 'is_latest' => true]
            );

            // 3. Catat log aktivitas
            ActivityLog::create([
                'user_id' => auth()->id(),
                'venture_id' => $venture->id,
                'action_type' => 'generated_module',
                'description' => 'AI (OpenRouter) berhasil merancang modul: ' . strtoupper(str_replace('_', ' ', $type)),
            ]);

            // ✔️ NOTIFIKASI SUKSES (Kirim tipe modul agar hanya muncul di 1 card)
            return back()
                ->with('success', 'Modul berhasil di-generate!')
                ->with('module_type', $type);

        } catch (\Exception $e) {
            // ✔️ NOTIFIKASI ERROR 429
            if ($e->getCode() === 429) {
                return back()
                    ->with('error', 'Rate limit tercapai. Silakan coba sesaat lagi.')
                    ->with('module_type', $type);
            }
            
            // ✔️ NOTIFIKASI ERROR SISTEM LAINNYA (Lebih rapi dari dd)
            return back()
                ->with('error', 'Gagal: ' . $e->getMessage())
                ->with('module_type', $type);
        }
    }
    public function show(Venture $venture, $type)
    {
        if ($venture->user_id !== auth()->id()) abort(403);
        
        $module = $venture->modules()->where('module_type', $type)->firstOrFail();
        $viewName = str_replace('_', '-', $type);
        
        return view("startup.modules.{$viewName}", [
            'venture' => $venture, 
            'data' => $module->content
        ]);
    }
}