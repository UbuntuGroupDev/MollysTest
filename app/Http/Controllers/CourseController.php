<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Classe;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $courses = Course::with('classe.student')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($courseQuery) use ($search) {
                    $courseQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('classe', function ($classQuery) use ($search) {
                            $classQuery->where('title', 'like', "%{$search}%")
                                ->orWhereHas('student', function ($studentQuery) use ($search) {
                                    $studentQuery->where('name', 'like', "%{$search}%")
                                        ->orWhere('surname', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        $classes = Classe::with('student')->get();

        return view('courses.create', compact('classes'));
    }

    public function edit(Course $course): View
    {
        $classes = Classe::with('student')->get();

        return view('courses.edit', compact('course', 'classes'));
    }

    public function show(Course $course): View
    {
        $course->load('classe.student');

        return view('courses.show', compact('course'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course = new Course();
        $course->classe_id = $data['classe_id'];
        $course->name = $data['name'];
        $course->code = $data['code'] ?? null;
        $course->description = $data['description'] ?? null;
        $course->save();

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course->classe_id = $data['classe_id'];
        $course->name = $data['name'];
        $course->code = $data['code'] ?? null;
        $course->description = $data['description'] ?? null;
        $course->save();

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
