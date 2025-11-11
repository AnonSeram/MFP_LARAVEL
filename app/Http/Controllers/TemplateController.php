<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log; // Import Log yang benar

class TemplateController extends Controller
{
    /**
     * Ambil daftar semua template.
     */
    public function index()
    {
        try {
            // Memuat relasi 'questions' dan menghitung jumlahnya
            $templates = Template::withCount('questions')->orderByDesc('id')->get();

            return response()->json([
                'success' => true,
                'data' => $templates
            ]);
        } catch (Exception $e) {
            // Log error untuk debugging di server
            Log::error('Template Index Error: ' . $e->getMessage()); 
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat template dari database.'
            ], 500);
        }
    }

    /**
     * Ambil template spesifik berdasarkan ID.
     */
    public function show($id)
    {
        $template = Template::with('questions')->find($id);

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $template
        ]);
    }

    /**
     * Simpan template baru beserta pertanyaannya.
     */
    public function store(Request $request)
    {
        try {
            // 1. Validasi
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string',
                'questions' => 'required|array|min:1',
                'questions.*.title' => 'required|string',
                'questions.*.description' => 'nullable|string',
                'questions.*.scale_min' => 'required|integer',
                'questions.*.scale_max' => 'required|integer',
            ]);
            
            // Periksa: Karena ada middleware auth:sanctum, Auth::user() pasti ada,
            // tetapi ini pengecekan terakhir jika token tiba-tiba tidak valid.
            if (!Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Sesi pengguna tidak ditemukan.'
                ], 401);
            }

            // 2. Buat Template
            $template = Template::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'category' => $validated['category'] ?? null,
                'created_by' => Auth::id(), // Pasti ada karena pengecekan di atas
            ]);

            // 3. Siapkan data Questions dan simpan
            $questionsData = [];
            foreach ($validated['questions'] as $q) {
                $questionsData[] = [
                    'title' => $q['title'],
                    'description' => $q['description'] ?? null,
                    'scale_min' => $q['scale_min'],
                    'scale_max' => $q['scale_max'],
                ];
            }
            $template->questions()->createMany($questionsData);
            
            Log::info('Template ' . $template->id . ' created by User ' . Auth::id());

            return response()->json([
                'success' => true,
                'message' => 'Template berhasil disimpan',
                'data' => $template->load('questions')
            ], 201); // Menggunakan 201 Created

        } catch (ValidationException $e) {
            // Tangani error validasi
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $e->errors()
            ], 422); // 422 Unprocessable Entity
        } catch (Exception $e) {
            // Tangkap error server lainnya yang menyebabkan HTTP 500
            Log::error('Template Store Fatal Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server. Detail: ' . $e->getMessage()
            ], 500);
        }
    }
}
