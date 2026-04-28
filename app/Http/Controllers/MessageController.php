<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Facades\Gate;


class MessageController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Message::query();
            return Datatables::of($data)
            ->addColumn('type', function($data){
                $type = '';
                if($data->type){
                    $type = __('layout.'.ucfirst($data->type));
                }
                return  $type;
            })
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    // Edit button
                    if (Gate::allows('message-edit')) {
                    $html .= '<a href="' . route('messages.edit', ['message' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';
                    }

                    // Delete button
                    $tableId = 'message_table';
                    if (Gate::allows('message-delete')) {
                    $html .= '
                    <form action="' . route('messages.destroy', ['message' => $data->id]) . '" method="post" class="inline">
                        <input type="hidden" name="_method" value="DELETE" />
                        <input type="hidden" name="_token" value="' . csrf_token() . '"/>

                        <a style="color:red;cursor: pointer;" onclick="deleteItemAjax(this,' . $tableId . ')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"></path>
                                <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"></path>
                            </svg>
                        </a>
                    </form></div>';
                    }

                    return $html;
                })
                ->rawColumns(['action','type'])
                ->make(true);
        }
        return view('messages.index');
    }

    public function create()
    {
        return view('messages.create');
    }

    public function store(Request $request)
    {
        // if($request->route()->name('messages.store')){
        //     dd($request->route());
        // }
        $request->validate([
            'content' => 'required'
        ]);

        $message = Message::create([
            'type' => $request->get('type'),
            'content' => $request->get('content'),
            'translation' => $request->get('translation'),
            'author' => $request->get('author'),
            'source' => $request->get('source'),
        ]);

        return redirect()->route('messages.index')->with("success", __('layout.CSuccess'));
    }

    public function edit(string $id)
    {
        $message = Message::find($id);
        return view('messages.edit', compact('message'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            // 'type' => 'required',
            'content' => 'required',
        ]);

        $message = Message::find($id);
        $message->update([
            'type' => $request->get('type'),
            'content' => $request->get('content'),
            'author' => $request->get('author'),
            'source' => $request->get('source'),
            'translation' => $request->get('translation'),
        ]);

        return redirect()->route('messages.index')->with('success', __('layout.USuccess'));
    }

    public function destroy(string $id)
    {
        $message = Message::find($id);
        if ($message) {
            DB::beginTransaction();
            $message->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        }
    }
}
