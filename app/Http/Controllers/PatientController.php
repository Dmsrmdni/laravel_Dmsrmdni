<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Patient::with('hospital')->latest();

            if ($request->has('hospital_id') && $request->hospital_id != '') {
                $data->where('hospital_id', $request->hospital_id);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('hospital', function($row) {
                    return $row->hospital ? $row->hospital->name : '-';
                })
                ->addColumn('action', function ($data) {
                    $editUrl = route('patients.edit', $data->id);
                    return '
                        <a href="'. $editUrl .'" class="btn btn-success btn-sm">
                            <i class="bx bx-edit-alt"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteData('. $data->id .')">
                            <i class="bx bx-trash"></i> Hapus
                        </button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $hospitals = Hospital::pluck('name', 'id');

        return view('pages.patient.index', compact('hospitals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hospitals = Hospital::pluck('name', 'id');
        return view('pages.patient.create', compact('hospitals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'phone'       => 'required|string|max:20',
            'hospital_id' => 'required|exists:hospitals,id',
        ]);

        Patient::create([
            'name'        => $request->name,
            'address'     => $request->address,
            'phone'       => $request->phone,
            'hospital_id' => $request->hospital_id,
        ]);

        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        $hospitals = Hospital::pluck('name', 'id');
        return view('pages.patient.edit', compact('patient','hospitals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'phone'       => 'required|string|max:20',
            'hospital_id' => 'required|exists:hospitals,id',
        ]);

        $patient->update([
            'name'        => $request->name,
            'address'     => $request->address,
            'phone'       => $request->phone,
            'hospital_id' => $request->hospital_id,
        ]);

        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pasien berhasil dihapus'
        ]);
    }
}
