<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Exception;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Employee::query();

        // Keyword Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Department Filter
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Biometric Filter
        if ($request->filled('biometric')) {
            $query->where('biometric_enrolled', $request->biometric);
        }

        // GPS Filter
        if ($request->filled('gps')) {
            $query->where('gps_tracking', $request->gps);
        }

        $employees = $query->latest()->get();

        // Calculate card statistics dynamically
        $totalEmployees    = Employee::count();
        $activeEmployees   = Employee::where('status', 'Active')->count();
        $onFieldToday      = Employee::where('field_employee', 'Yes')->count();
        $biometricEnrolled = Employee::where('biometric_enrolled', 'Yes')->count();

        return view('admin.employee', compact(
            'employees',
            'totalEmployees',
            'activeEmployees',
            'onFieldToday',
            'biometricEnrolled'
        ));
    }

    /**
     * Store a newly created employee in database.
     *
     * @param StoreEmployeeRequest $request
     * @return JsonResponse
     */
    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Auto-generate employee_id (e.g., EMP-0401)
            $latestEmployee = Employee::orderBy('id', 'desc')->first();
            $nextId = $latestEmployee ? $latestEmployee->id + 1 : 1;
            $data['employee_id'] = 'EMP-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Handle file uploads
            $fileFields = ['offer_letter', 'aadhar_card', 'pan_card', 'bank_passbook'];
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/employees'), $filename);
                    $data[$field] = 'uploads/employees/' . $filename;
                }
            }

            $employee = Employee::create($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'Employee created successfully.',
                'data'    => $employee
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create employee: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified employee.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function edit(int $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);
        return response()->json($employee);
    }

    /**
     * Update the specified employee in database.
     *
     * @param StoreEmployeeRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(StoreEmployeeRequest $request, int $id): JsonResponse
    {
        try {
            $employee = Employee::findOrFail($id);
            $data = $request->validated();

            // Handle file uploads
            $fileFields = ['offer_letter', 'aadhar_card', 'pan_card', 'bank_passbook'];
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    // Delete old file if exists
                    if ($employee->$field && file_exists(public_path($employee->$field))) {
                        @unlink(public_path($employee->$field));
                    }
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/employees'), $filename);
                    $data[$field] = 'uploads/employees/' . $filename;
                }
            }

            $employee->update($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'Employee updated successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update employee: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified employee from database.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $employee = Employee::findOrFail($id);
            $employee->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Employee deleted successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete employee: ' . $e->getMessage()
            ], 500);
        }
    }
}
