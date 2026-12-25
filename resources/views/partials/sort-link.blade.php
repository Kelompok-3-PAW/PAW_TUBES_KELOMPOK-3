@php
    $curSort = request('sort');
    $curDir = request('dir', $defaultDir ?? 'asc');
    $nextDir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
@endphp
<a href="{{ request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir, 'page' => null]) }}" class="inline-flex items-center gap-1 hover:text-teal-700">
    {{ $label }}
    @if ($curSort === $col)<span class="text-teal-600">{{ $curDir === 'asc' ? '▲' : '▼' }}</span>@endif
</a>
