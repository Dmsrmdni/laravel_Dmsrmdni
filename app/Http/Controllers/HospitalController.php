<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Hospital::select(['id', 'name', 'address', 'email', 'phone']);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $editUrl = route('hospitals.edit', $data->id);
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

        return view('pages.hospital.index');
    }

    public function create()
    {
        return view('pages.hospital.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'required|string',
            'email'   => 'required|email|unique:hospitals,email',
            'phone'   => 'required|string|max:20',
        ]);

        Hospital::create([
            'name'    => $request->name,
            'address' => $request->address,
            'email'   => $request->email,
            'phone'   => $request->phone,
        ]);

        return redirect()->route('hospitals.index')->with('success', 'Data rumah sakit berhasil ditambahkan.');
    }

    public function edit(Hospital $hospital)
    {
        return view('pages.hospital.edit', compact('hospital'));
    }

    public function update(Request $request, Hospital $hospital)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'required|string',
            'email'   => 'required|email|unique:hospitals,email,'.$hospital->id,
            'phone'   => 'required|string|max:20',
        ]);

        $hospital->update([
            'name'    => $request->name,
            'address' => $request->address,
            'email'   => $request->email,
            'phone'   => $request->phone,
        ]);

        return redirect()->route('hospitals.index')->with('success', 'Data rumah sakit berhasil diupdate.');
    }

    public function destroy(Hospital $hospital)
    {
        $hospital->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data rumah sakit berhasil dihapus'
        ]);
    }
}
