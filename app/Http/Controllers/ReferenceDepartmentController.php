<?php

namespace App\Http\Controllers;

use App\Models\ReferenceDepartment;
use Illuminate\Http\Request;
use DataTables;
use DB;
use Illuminate\Support\Facades\Gate;


class ReferenceDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = (new ReferenceDepartment())->query();
            return Datatables::of($data)
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    if (Gate::allows('referenceDepartment-edit')) {
                        $html .= '<a href="' . route('reference_departments.edit', ['reference_department' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';
                    }

                    $tableId = 'reference_department_table';

                    if (Gate::allows('referenceDepartment-delete')) {
                        $html .= '
                    <form action="' . route('reference_departments.destroy', ['reference_department' => $data->id]) . '" method="post" class="inline">
                    <input type="hidden" name="_method" value="DELETE" />
                    <input type="hidden" name="_token" value="' . csrf_token() . '"/>

                    <a  style="color:red;cursor: pointer;" onclick="deleteItemAjax(this,' . $tableId . ')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"></path>
                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"></path>
                            </svg>
                            </a></form></div>';
                    }

                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('reference_departments.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reference_departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:reference_departments,name',
        ]);

        ReferenceDepartment::create([
            'name'        => $request->get('name'),
            'number'      => $request->get('number'),
            'address'     => $request->get('address'),
            'description' => $request->get('description'),
            'user_id'    => userInfo()->id
        ]);

        return redirect()->route('reference_departments.index')->with("success", __('layout.CSuccess'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ReferenceDepartment::find($id);

        return view('reference_departments.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|unique:reference_departments,name,' . $id,
        ]);

        $reference_department = ReferenceDepartment::find($id);
        $reference_department->update([
            'name'        => $request->get('name'),
            'number'      => $request->get('number'),
            'address'     => $request->get('address'),
            'description' => $request->get('description'),
            'user_id'    => userInfo()->id
        ]);

        return redirect()->route('reference_departments.index')->with('success', __('layout.USuccess'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reference_department = ReferenceDepartment::find($id);
        if ($reference_department) {
            DB::beginTransaction();
            $reference_department->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        }
    }
}
