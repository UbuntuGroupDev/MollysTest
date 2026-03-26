<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClasseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $classes = Classe::with('student')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($classQuery) use ($search) {
                    $classQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($studentQuery) use ($search) {
                            $studentQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('surname', 'like', "%{$search}%");
                        });
                });
            })
            ->get();

        return view('classes.index', compact('classes'));
    }

    public function create(): View
    {
        $students = Student::all();

        return view('classes.create', compact('students'));
    }

    public function show(Classe $class): View
    {
        $class->load('student');

        return view('classes.show', compact('class'));
    }

    public function edit(Classe $class): View
    {
        $students = Student::all();

        return view('classes.edit', compact('class', 'students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $classroom = new Classe();
        $classroom->student_id = $data['student_id'];
        $classroom->title = $data['title'];
        $classroom->description = $data['description'];
        $classroom->save();

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function update(Request $request, Classe $class): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $class->student_id = $data['student_id'];
        $class->title = $data['title'];
        $class->description = $data['description'];
        $class->save();

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(Classe $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
