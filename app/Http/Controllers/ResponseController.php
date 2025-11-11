<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\ResponseItem;
use App\Models\Question;
use App\Services\Dass21ScoringService;

class ResponseController extends Controller
{
    protected Dass21ScoringService $scoring;

    public function __construct(Dass21ScoringService $scoring)
    {
        $this->scoring = $scoring;
    }

    public function submit(Request $request, $assessmentId)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.answer' => 'required|integer|min:0|max:3',
        ]);

        $response = Response::create([
            'user_id' => $request->user()->id,
            'assessment_id' => $assessmentId,
        ]);

        $answersByNumber = [];
        foreach ($validated['answers'] as $ans) {
            $question = Question::find($ans['question_id']);
            ResponseItem::create([
                'response_id' => $response->id,
                'question_id' => $ans['question_id'],
                'answer' => $ans['answer'],
            ]);
            $answersByNumber[$question->item_number] = $ans['answer'];
        }

        $hasil = $this->scoring->calculate($answersByNumber);

        $response->update([
            'score_depresi' => $hasil['depresi']['score'],
            'score_kecemasan' => $hasil['kecemasan']['score'],
            'score_stres' => $hasil['stres']['score'],
            'summary' => json_encode($hasil),
        ]);

        return response()->json([
            'message' => 'Jawaban berhasil disimpan',
            'hasil' => $hasil,
        ]);
    }

    public function show($id)
    {
        $response = Response::with('items.question')->findOrFail($id);
        return response()->json($response);
    }
}
