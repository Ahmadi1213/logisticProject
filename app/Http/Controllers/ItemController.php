<?php

namespace App\Http\Controllers;
use App\Models\Item;
use App\Models\UnitMeasure;
use App\Models\Category;


use DataTables;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = (new Item())->query();
            return Datatables::of($data)
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    $html .= '<a href="' . route('items.show', ['item' => $data->id]) . '">
                        <svg fill="#567bf6ff" width="22px" height="22px" viewBox="0 0 64 64" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">

                        <rect id="Icons" x="-896" y="-256" width="1280" height="800" style="fill:none;"/>

                        <g id="Icons1" serif:id="Icons">

                        <g id="Strike">

                        </g>

                        <g id="H1">

                        </g>

                        <g id="H2">

                        </g>

                        <g id="H3">

                        </g>

                        <g id="list-ul">

                        </g>

                        <g id="hamburger-1">

                        </g>

                        <g id="hamburger-2">

                        </g>

                        <g id="list-ol">

                        </g>

                        <g id="list-task">

                        </g>

                        <g id="trash">

                        </g>

                        <g id="vertical-menu">

                        </g>

                        <g id="horizontal-menu">

                        </g>

                        <g id="sidebar-2">

                        </g>

                        <g id="Pen">

                        </g>

                        <g id="Pen1" serif:id="Pen">

                        </g>

                        <g id="clock">

                        </g>

                        <g id="external-link">

                        </g>

                        <g id="hr">

                        </g>

                        <g id="info">

                        </g>

                        <g id="warning">

                        </g>

                        <g id="plus-circle">

                        </g>

                        <g id="minus-circle">

                        </g>

                        <g id="vue">

                        </g>

                        <g id="cog">

                        </g>

                        <g id="logo">

                        </g>

                        <g id="radio-check">

                        </g>

                        <g id="eye-slash">

                        </g>

                        <g id="eye">

                        <path d="M32.513,13.926c10.574,0.15 19.141,9.894 23.487,18.074c0,0 -1.422,2.892 -2.856,4.895c-0.694,0.969 -1.424,1.913 -2.191,2.826c-0.547,0.65 -1.112,1.283 -1.698,1.898c-5.237,5.5 -12.758,9.603 -20.7,8.01c-8.823,-1.77 -15.732,-9.498 -20.058,-17.629c0,0 1.248,-2.964 2.69,-4.964c0.646,-0.897 1.324,-1.77 2.034,-2.617c0.544,-0.649 1.108,-1.282 1.691,-1.897c4.627,-4.876 10.564,-8.63 17.601,-8.596Zm-0.037,4c-5.89,-0.022 -10.788,3.267 -14.663,7.35c-0.527,0.555 -1.035,1.127 -1.527,1.713c-0.647,0.772 -1.265,1.569 -1.854,2.386c-0.544,0.755 -1.057,1.805 -1.451,2.59c3.773,6.468 9.286,12.323 16.361,13.742c6.563,1.317 12.688,-2.301 17.016,-6.846c0.529,-0.555 1.04,-1.128 1.534,-1.715c0.7,-0.833 1.366,-1.694 1.999,-2.579c0.557,-0.778 1.144,-1.767 1.588,-2.567c-3.943,-6.657 -10.651,-13.944 -19.003,-14.074Z"/>

                        <path d="M32.158,23.948c4.425,0 8.018,3.593 8.018,8.017c0,4.425 -3.593,8.017 -8.018,8.017c-4.424,0 -8.017,-3.592 -8.017,-8.017c0,-4.424 3.593,-8.017 8.017,-8.017Zm0,4.009c2.213,0 4.009,1.796 4.009,4.008c0,2.213 -1.796,4.009 -4.009,4.009c-2.212,0 -4.008,-1.796 -4.008,-4.009c0,-2.212 1.796,-4.008 4.008,-4.008Z"/>

                        </g>

                        <g id="toggle-off">

                        </g>

                        <g id="shredder">

                        </g>

                        <g id="spinner--loading--dots-" serif:id="spinner [loading, dots]">

                        </g>

                        <g id="react">

                        </g>

                        <g id="check-selected">

                        </g>

                        <g id="turn-off">

                        </g>

                        <g id="code-block">

                        </g>

                        <g id="user">

                        </g>

                        <g id="coffee-bean">

                        </g>

                        <g id="coffee-beans">

                        <g id="coffee-bean1" serif:id="coffee-bean">

                        </g>

                        </g>

                        <g id="coffee-bean-filled">

                        </g>

                        <g id="coffee-beans-filled">

                        <g id="coffee-bean2" serif:id="coffee-bean">

                        </g>

                        </g>

                        <g id="clipboard">

                        </g>

                        <g id="clipboard-paste">

                        </g>

                        <g id="clipboard-copy">

                        </g>

                        <g id="Layer1">

                        </g>

                        </g>

                        </svg>
                    </a>';

                    $html .= '<a href="' . route('items.edit', ['item' => $data->id]) . '">
<svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M16.4745 5.40801L18.5917 7.52524M17.8358 3.54289L12.1086 9.27005C11.8131 9.56562 11.6116 9.94206 11.5296 10.3519L11 13L13.6481 12.4704C14.0579 12.3884 14.4344 12.1869 14.7299 11.8914L20.4571 6.16423C21.181 5.44037 21.181 4.26676 20.4571 3.5429C19.7332 2.81904 18.5596 2.81903 17.8358 3.54289Z" stroke="#567bf6ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M19 15V18C19 19.1046 18.1046 20 17 20H6C4.89543 20 4 19.1046 4 18V7C4 5.89543 4.89543 5 6 5H9" stroke="#567bf6ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>                    </a>';

                    $tableId = 'item_table';

                    $html .= '
                    <form action="' . route('items.destroy', ['item' => $data->id]) . '" method="post" class="inline">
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
                ->addIndexColumn()
                ->make(true);
        }


        return view('items.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $measures = UnitMeasure::all();
        $categories = Category::all();

        return view('items.create',compact('measures','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $file_input = $request->file('logo');
        $path = "/uploads";

        $new_name = '';
        if ($file_input !== Null) {
            $extension = $file_input->getClieentOriginalExtention();
            $new_name = time() . '.' . $extension;
            $file_input->move(public_path($path), $new_name);
        }
        $item = Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            // 'Amount' => $request->Amount,
            // 'Price' => $request->Price,
            // 'Totall' => $request->Totall,
            // 'specifications' => $request->specifications,
            'description' => $request->description,
            // 'currency' => $request->currency,

        ]);

        return redirect()->route('items.index')->with('success', __('layout.CSuccess'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Item::find($id);

        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Item::find($id);

        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Item::find($id);
        $file_input = $request->file('logo');
        $path = "/uploads";
        $new_name = '';
        if ($file_input != Null) {
            if ($item->logo != null && $item->logo != '') {
                unlink(public_path($path) . '/' . $item->logo);
            }
            $extension = $logo->getClientOriginalExtention();
            $new_name = time() . '.' . $extension;
            $file_input->move(public_path($path), $new_name);
        } else {
            $new_name = $item->logo;
        }
        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit_id' => $request->UnitMeasure_id,
            // 'Amount' => $request->Amount,
            // 'Price' => $request->Price,
            // 'Totall' => $request->Totall,
            // 'specifications' => $request->specifications,
            'description' => $request->description,
            // 'currency' => $request->currency,


        ]);
        return redirect()->route('items.index')->with('success', __('layout.CSuccess'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item::find($id);
        $item->delete();
        return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
    }
}
