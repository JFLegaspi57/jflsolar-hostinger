@php
    $owner = auth()->user()->role === 'owner';
    $up = $errors->getBag('upload');
    $err = $up->first('files');
    $input = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base';
    $size = fn ($b) => $b >= 1048576 ? round($b / 1048576, 1).' MB' : max(1, round($b / 1024)).' KB';
@endphp
<x-admin.layout title="Templates">
    <x-admin.page-title title="Templates" intro="Document templates for staff reference: quotations, statements of account and other company forms. Only signed-in staff can see and download them; they never appear on the public website." />

    <x-admin.flash class="mb-6" />

    <div class="space-y-8">
        @if ($templates === [])
            <p class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 text-steel-700">No templates yet. Upload the first one below.</p>
        @else
            <ul class="divide-y divide-steel-200 rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                @foreach ($templates as $t)
                    <li class="flex flex-wrap items-start justify-between gap-3 p-4">
                        <div class="min-w-0">
                            <p class="font-bold break-words text-steel-950">{{ $t['title'] }}</p>
                            @if ($t['notes'] !== '')<p class="mt-1 text-sm whitespace-pre-line text-steel-700">{{ $t['notes'] }}</p>@endif
                            <ul class="mt-2 grid gap-1 text-sm">
                                @foreach ($t['files'] as $i => $f)
                                    <li><a href="/admin/templates/{{ $t['id'] }}/{{ $i + 1 }}" class="font-semibold break-all text-steel-900 underline">{{ $f['name'] }}</a> <span class="text-steel-600">({{ $size($f['bytes']) }})</span></li>
                                @endforeach
                            </ul>
                            <p class="mt-2 text-sm text-steel-600">Uploaded by {{ $t['by'] }} · {{ \Illuminate\Support\Carbon::parse($t['at'])->timezone('Asia/Manila')->format('j M Y, g:i A') }}</p>
                        </div>
                        @if ($owner)
                            <x-admin.confirm :action="'/admin/templates/'.$t['id'].'/delete'" :title="'Delete “'.$t['title'].'”?'" confirm-label="Delete template" label="Delete" :sr-label="$t['title']">
                                <p>The template and its files are deleted permanently.</p>
                            </x-admin.confirm>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <section id="upload" aria-labelledby="up-title" class="scroll-mt-6 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 sm:p-6">
            <h2 id="up-title" class="text-xl font-bold text-steel-950">Upload a template</h2>
            <p class="mt-1 text-sm text-steel-600">Up to 5 files, 10 MB each: PDF, HTML, Word, Excel, PowerPoint, PNG, JPG, TXT or CSV.</p>
            @if ($err)<p id="tpl-error" class="mt-4 rounded-[var(--radius-control)] border border-danger-700 bg-danger-50 px-3 py-2 text-sm font-semibold text-danger-700">{{ $err }}</p>@endif
            <form method="post" action="/admin/templates" enctype="multipart/form-data" class="mt-4 grid gap-4">
                @csrf
                <div>
                    <label for="tpl-title" class="mb-1 block font-semibold">Title</label>
                    <input id="tpl-title" name="title" type="text" maxlength="150" required value="{{ old('title') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="tpl-notes" class="mb-1 block font-semibold">Notes <span class="text-sm font-normal text-steel-600">(optional)</span></label>
                    <textarea id="tpl-notes" name="notes" rows="3" maxlength="2000" class="w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 py-2 text-base">{{ old('notes') }}</textarea>
                </div>
                <div>
                    <label for="tpl-files" class="mb-1 block font-semibold">Files</label>
                    <input id="tpl-files" name="files[]" type="file" multiple required accept=".pdf,.html,.htm,.docx,.xlsx,.pptx,.png,.jpg,.jpeg,.txt,.csv" @if ($err) aria-invalid="true" aria-describedby="tpl-error" @endif class="block text-sm file:mr-3 file:min-h-11 file:rounded file:border-0 file:bg-steel-900 file:px-4 file:font-semibold file:text-white">
                </div>
                <div>
                    <button type="submit" data-pending-label="Uploading…" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] bg-steel-900 px-5 font-semibold text-white disabled:opacity-60">Upload template</button>
                </div>
            </form>
        </section>
    </div>
</x-admin.layout>
