<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ActivityLog;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{

    public function index(Request $request)
    {
        $this->authorize('isSuperAdmin', ActivityLog::class);
        if ($request->ajax()) {
            return DataTables::of(ActivityLog::with('user')->where('causer_id','!=', null)->orderBy('id','DESC')->get())
            ->addIndexColumn()
            ->addColumn('event_custom',function(ActivityLog $item){
                    return view('pages.logs.column.event')->with(['item' => $item]);
                })
            ->toJson();
        }

        return view('pages.logs.index');

    }
}
