@if ($m['role'] === 'note')
    <p class="text-center text-sm text-steel-600">{{ $m['content'] }}</p>
@elseif ($m['role'] === 'user')
    <div class="ml-auto rounded-[var(--radius-panel)] bg-steel-900 px-4 py-3 text-white" style="max-width: 85%; width: fit-content">
        <p class="text-xs font-semibold text-steel-200">Visitor</p>
        <p class="whitespace-pre-line break-words">{{ $m['content'] }}</p>
    </div>
@elseif ($m['role'] === 'agent')
    <div class="mr-auto rounded-[var(--radius-panel)] border border-gold-500 bg-gold-50 px-4 py-3 text-steel-900" style="max-width: 85%; width: fit-content">
        <p class="text-xs font-semibold text-steel-600">{{ $m['name'] ?? 'Staff' }} · JFL Solar</p>
        <p class="whitespace-pre-line break-words">{{ $m['content'] }}</p>
    </div>
@else
    <div class="mr-auto rounded-[var(--radius-panel)] border border-steel-200 bg-steel-50 px-4 py-3 text-steel-900" style="max-width: 85%; width: fit-content">
        <p class="text-xs font-semibold text-steel-600">Buckny</p>
        <p class="whitespace-pre-line break-words">{!! $md($m['content']) !!}</p>
    </div>
@endif
