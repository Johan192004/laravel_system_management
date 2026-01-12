<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::query();

    // Aplicar filtros
    if ($request->filled('id')) {
        $query->where('id', $request->id);
    }

    if ($request->filled('user')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->user . '%');
        });
    }

    if ($request->filled('event')) {
        $query->where('event', $request->event);
    }

    if ($request->filled('auditable_type')) {
        $query->where('auditable_type', $request->auditable_type);
    }

    if ($request->filled('ip_address')) {
        $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
    }

    $audits = $query->get();

    $models = Audit::select('auditable_type')->distinct()->pluck('auditable_type');
    $events = Audit::select('event')->distinct()->pluck('event');

    return view('audits.index', compact('audits','models','events'));
    }

    public function showOld($id)
    {
        $audit = Audit::findOrFail($id);

        return view('audits.show_old', compact('audit'));
    }

    public function showNew($id)
    {
        $audit = Audit::findOrFail($id);

        return view('audits.show_new', compact('audit'));
    }

}
