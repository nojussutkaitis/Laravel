<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    private const BIRTH_YEAR = 1980;

    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();

        return view('employees.index', [
            'employees' => $employees,
            'title'     => 'Empleados ordenados por ID Nojus Sutkaitis',
        ]);
    }

    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'employees' => $employees,
            'title'     => 'Empleados ordenados por apellidos y nombre Nojus Sutkaitis',
        ]);
    }

    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'employees' => $employees,
            'title'     => 'Empleados con apellido que empieza por A Nojus Sutkaitis',
        ]);
    }

    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', self::BIRTH_YEAR)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'employees' => $employees,
            'title'     => 'Empleados nacidos en ' . self::BIRTH_YEAR . ' Nojus Sutkaitis',
        ]);
    }
}