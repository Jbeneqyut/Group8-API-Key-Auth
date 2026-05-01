<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return response()->json(
            Attendance::with(['student', 'subject'])->get()
        );
    }

    public function show($id)
    {
        $attendance = Attendance::with(['student', 'subject'])->find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Record not found'], 404);
        }
        return response()->json($attendance);
    }

    public function store(Request $request)
    {
        $attendance = Attendance::create($request->all());
        return response()->json(['message' => 'Attendance recorded', 'data' => $attendance], 201);
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Record not found'], 404);
        }
        $attendance->update($request->all());
        return response()->json(['message' => 'Attendance updated', 'data' => $attendance]);
    }

    public function destroy($id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Record not found'], 404);
        }
        $attendance->delete();
        return response()->json(['message' => 'Attendance deleted']);
    }

    public function attendancePerSubject()
    {
        $data = Attendance::with('subject')
            ->selectRaw('subject_id, status, count(*) as total')
            ->groupBy('subject_id', 'status')
            ->get();
        return response()->json($data);
    }

    public function attendanceRatePerStudent()
    {
        $data = Attendance::with('student')
            ->selectRaw('student_id, count(*) as total, sum(case when status = ? then 1 else 0 end) as present', ['Present'])
            ->groupBy('student_id')
            ->get();
        return response()->json($data);
    }

    public function mostAbsent()
    {
        $data = Attendance::with('student')
            ->where('status', 'Absent')
            ->selectRaw('student_id, count(*) as absences')
            ->groupBy('student_id')
            ->orderByDesc('absences')
            ->take(5)
            ->get();
        return response()->json($data);
    }
}