{{-- The package components grouped like the quotation (no prices; JF, 27 Dec 2026). --}}
                @php $bom = \App\Http\Controllers\PageController::quotationItems($pkg, ['sections' => []], [])[0]; unset($bom['Services']); $no = 0; @endphp
                <section aria-labelledby="components-title" data-components-list>
                    <h2 id="components-title" class="mb-3 text-xl font-bold text-steel-950">Components</h2>
                    <div class="overflow-x-auto rounded-[var(--radius-panel)] border border-steel-200">
                        <table class="w-full min-w-[32rem] text-left text-[0.95rem]">
                            <caption class="sr-only">Components in {{ $pkg->name }}</caption>
                            <thead class="bg-steel-50 text-xs tracking-wide text-steel-600 uppercase">
                                <tr><th scope="col" class="w-12 px-3 py-2.5 text-center font-semibold">No.</th><th scope="col" class="px-3 py-2.5 font-semibold">Components</th><th scope="col" class="px-3 py-2.5 font-semibold">Description</th><th scope="col" class="px-3 py-2.5 text-right font-semibold">Qty</th><th scope="col" class="px-3 py-2.5 font-semibold">Unit</th></tr>
                            </thead>
                            @foreach ($bom as $section => $rows)
                                <tbody class="divide-y divide-steel-200 border-t border-steel-200">
                                    <tr class="bg-amber-50"><th scope="colgroup" colspan="5" class="px-3 py-2 text-sm font-bold tracking-wide text-steel-900 uppercase">{{ $section }}</th></tr>
                                    @foreach ($rows as [$item, $desc, $qty, $unit])
                                        <tr>
                                            <td class="px-3 py-2.5 text-center text-steel-600 tabular">{{ ++$no }}</td>
                                            <th scope="row" class="px-3 py-2.5 font-semibold text-steel-900">{{ $item }}</th>
                                            <td class="px-3 py-2.5 text-steel-700">{{ $desc }}</td>
                                            <td class="px-3 py-2.5 text-right whitespace-nowrap text-steel-700 tabular">{{ $qty }}</td>
                                            <td class="px-3 py-2.5 whitespace-nowrap text-steel-700">{{ $unit }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            @endforeach
                        </table>
                    </div>
                </section>
