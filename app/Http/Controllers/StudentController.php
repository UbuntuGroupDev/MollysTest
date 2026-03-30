<?php

namespace App\Http\Controllers;

use App\Jobs\SendStudentWelcomeEmail;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));

        $students = Student::when($search !== '', function ($query) use ($search) {
            $query->where('title', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('surname', 'like', '%' . $search . '%')
                ->orWhere('cellphone', 'like', '%' . $search . '%')
                ->orWhere('idnumber', 'like', '%' . $search . '%')
                ->orWhere('address', 'like', '%' . $search . '%');
        })->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'cellphone' => 'required|numeric|digits_between:1,20',
            'idnumber' => 'required|numeric|digits_between:1,20|unique:students,idnumber',
            'address' => 'required|string|max:500',
        ]);

        $student = new Student();
        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->email = $data['email'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();
        SendStudentWelcomeEmail::dispatch($student->id);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'title' => 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $student->id,
            'cellphone' => 'required|numeric|digits_between:1,20',
            'idnumber' => 'required|numeric|digits_between:1,20|unique:students,idnumber,' . $student->id,
            'address' => 'required|string|max:500',
        ]);

        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->email = $data['email'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
