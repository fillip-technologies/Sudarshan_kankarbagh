{{--
    Facilities sidebar: list of every facility from resources/data/facilities.php.
    active = slug of the current page (highlighted).
--}}
@props(['active' => null])

@php $facilities = include resource_path('data/facilities.php'); @endphp

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <h2 class="bg-[#0045B5] px-5 py-3.5 text-sm font-semibold uppercase tracking-wider text-white">
        <i class="fas fa-building-columns mr-2 text-yellow-300"></i>School Facilities
    </h2>
    <ul class="divide-y divide-slate-100">
        @foreach ($facilities as $item)
            @php $on = $item['slug'] === $active; @endphp
            <li>
                <a href="{{ url($item['slug']) }}"
                    class="flex items-center gap-3 px-5 py-3 text-sm transition {{ $on ? 'border-l-4 border-yellow-400 bg-[#0045B5]/10 font-semibold text-[#0045B5]' : 'text-slate-700 hover:bg-[#F5F8FD] hover:text-[#0045B5]' }}">
                    <i class="fas {{ $item['icon'] }} w-4 text-center text-[#0045B5]"></i>
                    <span class="flex-1">{{ $item['title'] }}</span>
                    <i class="fas fa-chevron-right text-[10px] opacity-50"></i>
                </a>
            </li>
        @endforeach
    </ul>
</div>
