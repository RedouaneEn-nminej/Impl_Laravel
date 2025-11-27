<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contracts\HomeworkServiceInterface;


class HomeworkController extends Controller
{
    public function __construct(
        private HomeworkServiceInterface $homeworkService
        ){}

    public function index()
    {
        $homeworks = $this->homeworkService->all();
        return view('homeworks.index', compact('homeworks'));
    }    
    public function create()
    {
        return view('homeworks.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $this->homeworkService->create($data);

        return redirect()->route('homeworks.index')->with('success', 'Homework created successfully.');
    }
}
