<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DocTemplates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Admin → Templates: staff keep document templates (quotations, statements of account, …) for reference. */
class TemplateController extends Controller
{
    public function index(): View
    {
        return view('admin.templates.index', ['templates' => DocTemplates::all()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $title = (string) $request->input('title', '');
        $notes = mb_substr((string) $request->input('notes', ''), 0, 2000);
        $files = (array) $request->file('files', []);
        if ($error = DocTemplates::check($title, $files)) {
            return redirect('/admin/templates#upload')->withErrors(['files' => $error], 'upload')->withInput($request->except('files'));
        }
        $t = DocTemplates::create($title, $notes, $files, (string) $request->user()->name);
        if (! $t) {
            return redirect('/admin/templates#upload')->withErrors(['files' => 'The files could not be stored. Please try again.'], 'upload')->withInput($request->except('files'));
        }

        return redirect('/admin/templates')->with('status', '“'.$t['title'].'” uploaded.');
    }

    /** Always a download (attachment), so an uploaded HTML file is never rendered on the admin site. */
    public function download(string $id, int $n): BinaryFileResponse
    {
        $t = DocTemplates::find($id) ?? abort(404);
        $path = DocTemplates::filePath($t, $n) ?? abort(404);

        return response()->download($path, $t['files'][$n - 1]['name'], [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(string $id): RedirectResponse
    {
        $t = DocTemplates::find($id) ?? abort(404);
        DocTemplates::delete($id);

        return redirect('/admin/templates')->with('status', '“'.$t['title'].'” deleted.');
    }
}
