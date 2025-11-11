<?php

namespace App\Http\Controllers;

use App\Models\Assessment;

class AssessmentController extends Controller
{
    public function active()
    {
        $assessment = Assessment::where('is_active', true)
            ->with('template.questions')
            ->first();

        if (!$assessment) {
            return response()->json(['message' => 'Tidak ada assessment aktif'], 404);
        }

        return response()->json($assessment);
    }
}
