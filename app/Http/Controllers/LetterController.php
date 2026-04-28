<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\ReferenceDepartment;
use App\Models\AttachmentCategory;
use Illuminate\Http\Request;
use DataTables;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;



class LetterController extends Controller
{
    // Display list of Letters
    public function index(Request $request)
    {

        // $data = Letter::with(['referenceDepartment', 'attachmentCategory'])->get();
        // $data = (new Letter())->letter_index();
        // dd($data);
        $data = (new Letter())->letter_index();

        // dd($data->get());

        if ($request->ajax()) {
            // $data = (new Letter())->query();
            $data = (new Letter())->letter_index();
            return Datatables::of($data)
                ->addColumn('date', function ($data) {

                    return convertDate($data->date);
                })

                ->addColumn('type', function ($data) {

                    $html = '';
                    if ($data->type == "in") {
                        $html = '<span class="badge badge-success">' . __('layout.In') . '</span>';
                    }
                    if ($data->type == "out") {
                        $html = '<span class="badge badge-danger">' . __('layout.Out') . '</span>';
                    }

                    return $html;
                })

                ->addColumn('title', function ($data) {
                    //    return wordwrap($data->title, 20, "\n", true);
                    return wordwrap($data->title, 40, "<br />\n");
                })
                ->addColumn('description', function ($data) {
                    return wordwrap($data->description, 40, "<br />\n");
                })
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    if (Gate::allows('letter-display')) {
                        $html .= '<a  href="' . route('letters.browse', ['id' => $data->id, 'path' => $data->path]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-monitor"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                    </a>';
                    }
                    if (Gate::allows('letter-download')) {
                        $html .= '<a  href="' . route('letters.download', ['id' => $data->id, 'path' => $data->path]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-download"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    </a>';
                    }
                    if (Gate::allows('letter-show')) {
                        $html .= '<a href="' . route('letters.show', ['letter' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    </a>';
                    }
                    if (Gate::allows('letter-edit')) {
                    $html .= '<a href="' . route('letters.edit', ['letter' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';
                    }



                    $tableId = 'letter_table';
                    if(Gate::allows('letter-delete')){

                    $html .= '
                    <form action="' . route('letters.destroy', ['letter' => $data->id]) . '" method="post" class="inline">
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
                ->rawColumns(['action', 'date', 'type', 'title', 'description'])
                ->make(true);
        }


        return view('letters.index');
    }

    // Show form to create a new Letter
    public function create()
    {
        $number = 1;
        $number = (new Letter())->getMaxItemNumber();
        $number = $number + 1;

        $referenceDepartment = ReferenceDepartment::all();
        $attachmentCategories = AttachmentCategory::all();
        return view('letters.create', [
            'referenceDepartment' => json_encode($referenceDepartment),
            'attachmentCategories' => json_encode($attachmentCategories),
            'number' => $number
        ]);
    }

    // Store a newly created Letter
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required|string|max:255',
            // 'number' => 'required|string|max:255',
            // 'status' => 'required|string|max:50',
            // 'reference_department_id' => 'required|exists:reference_departments,id',
            'litter_number' => 'required|string|max:255',
            'file' => 'required'
            // 'attachment_category_id' => 'required|exists:attachment_categories,id',
            // 'date' => 'required|date',
        ]);

        // dd($request->file());
        $date = Carbon::now();
        if ($request->get('date') != '') {
            $date = changeDateFormat($request->get('date'));
        }
        // dd($date);

        $path = $request->get('path');
        $file_input    =  $request->file('file');
        // return $imageName;
        // dd($file_input);
        $new_name = '';
        if ($file_input !== Null) {
            $extension    =  $file_input->getClientOriginalExtension();
            // $new_name = time() . '.' . $extension;
            $uuid = (string) Str::uuid();
            $new_name = $request->litter_number . '_' . $request->type . '_' . $date->format('Y-m-d') . '_' . $uuid . '.' . $extension;


            // $file_input->move(storage_path($path), $new_name);
            $file_input->move(public_path($path), $new_name);
        }

        // for ($i = 1; $i < 5000; $i++) {

            $letter = Letter::create([
                'title' => $request->title,
                // 'number' => $request->number + $i,
                'number' => $request->number,
                'status' => $request->status,
                'reference_department_id' => $request->reference_department_id,
                'litter_number' => $request->litter_number,
                'file' => $new_name,
                'description' => $request->description,
                'path' => $request->path,
                'type' => $request->type,
                'attachment_category_id' => $request->attachment_category_id,
                'second_description' => $request->second_description,
                'date' => $date,
                'hijri_date' => $request->hijri_date,
                'day' => $request->day,
                'month' => $request->month,
                'year' => $request->year,
                'user_id' => userInfo()->id
            ]);
        // }
        // dd(34324);


        $files = glob(public_path('scaned_file/*'));
        // dd($files);
        if ($files && $files[0]) {

            // حذف فایل از پوشه 'scaned_file' پس از آپلود
            //$scanedFilePath = public_path('scaned_file/' . basename($files[0])); // مسیر فایل اصلی در پوشه scaned_file
            // dd($scanedFilePath);
            $scaned_filed_to_remove = "last_scan.png";
            if (file_exists(public_path('scaned_file/' . $file_input->getClientOriginalName()))) {

                unlink(public_path('scaned_file') . '/' . $file_input->getClientOriginalName());
            }
        }


        // if (File::exists($scanedFilePath)) {
        //     File::delete($scanedFilePath); // حذف فایل
        // }

        return redirect()->route('letters.index')->with('success', __('layout.CSuccess'))->with('clear', true);
    }

    public function show($id)
    {

        $letter = (new Letter())->letterDetails($id);
        return view('letters.show', compact('letter'));
    }

    // Show form to edit an existing Letter
    public function edit($id)
    {
        $letter = Letter::findOrFail($id);
        $letter->date = convertDate($letter->date);
        $referenceDepartment = ReferenceDepartment::all();
        $attachmentCategories = AttachmentCategory::all();


        $selected_reference_epartment = ReferenceDepartment::where('id', $letter->reference_department_id)->first();

        // dd($selected_reference_epartment);
        return view('letters.edit', [
            'referenceDepartment' => json_encode($referenceDepartment),
            'attachmentCategories' => json_encode($attachmentCategories),
            'selected_reference_epartment' => json_encode($selected_reference_epartment),
            'letter' => $letter
        ]);
    }

    // Update an existing Letter
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            // 'number' => 'required|string|max:255',
            // 'status' => 'required|string|max:50',
            // 'reference_department_id' => 'required|exists:reference_departments,id',
            'litter_number' => 'required|string|max:255',
            'file' => 'nullable',
            // 'attachment_category_id' => 'required|exists:attachment_categories,id',
            // 'date' => 'required|date',
        ]);

        $date = Carbon::now();
        if ($request->get('date') != '') {
            $date = changeDateFormat($request->get('date'));
        }

        $letter = Letter::findOrFail($id);


        $path = $request->get('path');
        $file_input    =  $request->file('file');

        // return $imageu_file;

        $new_name = '';
        if ($file_input !== Null) {
            if ($letter->file != null && $letter->file != '') {
                unlink(public_path('uploads/litters') . '/' . $letter->file);
            }
            $extension    =  $file_input->getClientOriginalExtension();

            $uuid = (string) Str::uuid();
            $new_name = $request->litter_number . '_' . $request->type . '_' . $date->format('Y-m-d') . '_' . $uuid . '.' . $extension;

            $file_input->move(public_path($path), $new_name);
        } else {
            $new_name = $request->get('file1');
        }


        $letter->update([
            'title' => $request->title,
            'number' => $request->number,
            'status' => $request->status,
            'reference_department_id' => $request->reference_department_id,
            'litter_number' => $request->litter_number,
            'file' => $new_name,
            'description' => $request->description,
            'path' => $request->path,
            'type' => $request->type,
            'attachment_category_id' => $request->attachment_category_id,
            'second_description' => $request->second_description,
            'date' => $date,
            'hijri_date' => $request->hijri_date,
            'day' => $request->day,
            'month' => $request->month,
            'year' => $request->year,
            'user_id' => userInfo()->id
        ]);

        return redirect()->route('letters.index')->with('success', __('layout.USuccess'));
    }

    // Delete a Letter
    public function destroy($id)
    {
        $letter = Letter::find($id);
        if ($letter) {
            DB::beginTransaction();
            $letter->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        }
    }


    public function browse($id, $path)
    {
        // dd($id, $path);
        $litter = Letter::find($id);

        if ($litter->file != null && $litter->file != '' && file_exists(public_path($path . '/' . $litter->file))) {
            $pathToFile = public_path($path . '/' . $litter->file);
            $header = [
                'Content-Disposition' => 'inline; filename' . $litter->file
            ];
            return response()->file($pathToFile, $header);
        } else {
            return redirect()->back();
        }
    }
    public function download($id, $path)
    {
        $litter = Letter::find($id);

        if ($litter->file != null && $litter->file != '' && file_exists(public_path($path . '/' . $litter->file))) {
            $pathToFile = public_path($path . '/' . $litter->file);
            return response()->download($pathToFile);
        } else {
            return redirect()->back();
        }
    }
}
