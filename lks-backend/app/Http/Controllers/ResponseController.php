<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use App\Models\Answer;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function store(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) return response()->json(['message' => 'Form not found'], 404);

        if ($form->limit_one_response &&
            Response::where('form_id', $form->id)->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['message' => 'You can not submit form twice'], 422);
        }

        $request->validate([
            'answers' => 'required|array'
        ]);

        $response = Response::create([
            'form_id' => $form->id,
            'user_id' => $request->user()->id
        ]);

        foreach ($request->answers as $answer) {
            Answer::create([
                'response_id' => $response->id,
                'question_id' => $answer['question_id'],
                'value' => $answer['value']
            ]);
        }

        return response()->json(['message' => 'Submit response success']);
    }

    public function index(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) return response()->json(['message' => 'Form not found'], 404);

        if ($form->creator_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden access'], 403);
        }

        $responses = $form->responses()->with(['user', 'answers.question'])->get();

        return response()->json([
            'message' => 'Get responses success',
            'responses' => $responses
        ]);
    }
}
