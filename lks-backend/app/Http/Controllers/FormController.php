<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'message' => 'Get all forms success',
            'forms' => Form::where('creator_id', $request->user()->id)->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:forms|regex:/^[a-zA-Z0-9\-\.]+$/'
        ]);

        $form = Form::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $request->description,
            'limit_one_response' => $request->limit_one_response ?? false,
            'creator_id' => $request->user()->id
        ]);

        return response()->json([
            'message' => 'Create form success',
            'form' => $form
        ], 201);
    }

    public function show($slug)
    {
        $form = Form::with('questions')->where('slug', $slug)->first();

        if (!$form) {
            return response()->json(['message' => 'Form not found'], 404);
        }

        return response()->json([
            'message' => 'Get form success',
            'form' => $form
        ]);
    }
}
