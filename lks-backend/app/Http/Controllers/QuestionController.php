<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) {
            return response()->json(['message' => 'Form not found'], 404);
        }

        if ($form->creator_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden access'], 403);
        }

        $request->validate([
            'name' => 'required',
            'choice_type' => 'required|in:text,dropdown,checkbox',
            'choices' => 'required_if:choice_type,dropdown,checkbox|array'
        ]);

        $question = Question::create([
            'form_id' => $form->id,
            'name' => $request->name,
            'choice_type' => $request->choice_type,
            'choices' => $request->choices,
            'is_required' => $request->is_required ?? false
        ]);

        return response()->json([
            'message' => 'Add question success',
            'question' => $question
        ], 201);
    }

    public function destroy(Request $request, $slug, $id)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) return response()->json(['message' => 'Form not found'], 404);

        if ($form->creator_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden access'], 403);
        }

        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'Question not found'], 404);
        }

        $question->delete();

        return response()->json(['message' => 'Remove question success']);
    }
}
