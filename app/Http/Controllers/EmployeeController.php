<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        $employees = Employee::all();

        return view('employees.index', ['employees' => $employees]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        $data = $request->validated();
        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.show', ['employee' => $employee]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.edit', ['employee' => $employee]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        abort_unless(Auth::guard('employee')->check() && Auth::guard('employee')->user()->role === 'admin', 403);

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
