<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class StudentController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $students = $this->api->get('/students');
        if (!is_array($students)) {
            $students = [];
        }
        return view('students.index', ['students' => $students]);
    }

    public function show(string $id)
    {
        $student = $this->api->getSingle("/students/{$id}");
        return view('students.show', ['student' => $student]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'id' => 'required',
            'email' => 'required|email'
        ]);

        $this->api->post('/students', $validated);
        return redirect()->route('students.index')->with('success', 'Student created');
    }

    public function edit(string $id)
    {
        $student = $this->api->getSingle("/students/{$id}");
        return view('students.edit', ['student' => $student]);
    }

    public function update(string $id)
    {
        $validated = request()->validate([
            'email' => 'required|email'
        ]);

        $this->api->put("/students/{$id}", $validated);
        return redirect()->route('students.index')->with('success', 'Student updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/students/{$id}");
        return redirect()->route('students.index')->with('success', 'Student deleted');
    }
}
