<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SldRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Admin → Plan requests: requests from the SLD & Block Diagram page. */
class SldRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.sld.index', ['requests' => SldRequests::all()]);
    }

    public function show(int $id): View
    {
        $r = SldRequests::find($id) ?? abort(404);

        return view('admin.sld.show', ['r' => $r, 'data' => json_decode($r->data, true) ?: [], 'summary' => json_decode((string) $r->summary, true) ?: [], 'files' => json_decode((string) $r->files, true) ?: []]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        SldRequests::find($id) ?? abort(404);
        SldRequests::update($id, (string) $request->input('status'), (string) $request->input('staff_notes'));

        return redirect('/admin/plan-requests/'.$id)->with('status', 'Saved.');
    }

    /** Files are always downloaded (attachment), never rendered on the admin site. */
    public function file(int $id, string $name): BinaryFileResponse
    {
        $r = SldRequests::find($id) ?? abort(404);
        $files = json_decode((string) $r->files, true) ?: [];
        in_array($name, $files, true) || abort(404);
        $path = SldRequests::dir($id).'/'.$name;
        is_file($path) || abort(404);

        return response()->download($path, SldRequests::reference($r).' - '.$name, ['Content-Type' => 'application/octet-stream', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }
}
