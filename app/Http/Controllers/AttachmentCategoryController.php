<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttachmentCategory;
use DB;
use DataTables;


class AttachmentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = (new AttachmentCategory())->query();
            return Datatables::of($data)
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    $html .= '<a href="' . route('attachment_categories.edit', ['attachment_category' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';

                    $tableId = 'country_table';

                    $html .= '
                    <form action="' . route('attachment_categories.destroy', ['attachment_category' => $data->id]) . '" method="post" class="inline">
                    <input type="hidden" name="_method" value="DELETE" />
                    <input type="hidden" name="_token" value="' . csrf_token() . '"/>

                    <a  style="color:red;cursor: pointer;" onclick="deleteItemAjax(this,' . $tableId . ')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"></path>
                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"></path>
                            </svg>
                            </a></form></div>';


                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('attachment_categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('attachment_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|unique:attachment_categories,name',
        ]);

        $att_category = AttachmentCategory::create([
            'name'        => $request->get('name'),
            'description' => $request->get('description')
        ]);

        return redirect()->route('attachment_categories.index')->with("success", __('layout.CSuccess'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = AttachmentCategory::find($id);

        return view('attachment_categories.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|unique:attachment_categories,name,' . $id,
        ]);

        $att_category = AttachmentCategory::find($id);
        $att_category->update([
            'name' => $request->get('name'),
            'description' => $request->get('description')

        ]);

        return redirect()->route('attachment_categories.index')->with('success',__('layout.USuccess'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $att_category = AttachmentCategory::find($id);
        if ($att_category) {
            DB::beginTransaction();
            $att_category->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        }
    }
}
