{{--
    Homepage "The Manager - Message" / "The Principal - Message" section (existing design kept:
    blue band, heading, yellow box with name + short quote + READ MORE, photo on the right).
    Content: resources/data/leaders.php (photos public/home/manager.jpg, public/home/principal.jpg).
    The old Director / Principal (another school's people and photos) were replaced.
--}}
@php $leaders = array_intersect_key(include resource_path('data/leaders.php'), array_flip(['manager', 'principal'])); @endphp

<section id="messages" class="bg-[#0045B5] py-16 text-white md:py-20">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 md:gap-10">
            @foreach ($leaders as $leader)
                <div class="flex flex-1 flex-col items-center text-center">
                    <h2 class="mb-8 text-3xl font-medium leading-tight sm:text-4xl">{{ $leader['title'] }}</h2>

                    <div class="flex w-full flex-1 flex-col bg-yellow-300 sm:flex-row">
                        {{-- Yellow info --}}
                        <div class="flex w-full flex-col items-center justify-center p-6 text-center sm:w-1/2">
                            <h3 class="text-xl font-semibold text-black">{{ $leader['name'] }}</h3>
                            <p class="mt-1 text-xs font-medium uppercase tracking-wider text-black/60">{{ $leader['role'] }}</p>
                            <p class="mb-4 mt-3 italic text-black">"{{ $leader['tagline'] }}"</p>
                            <a href="{{ url($leader['slug']) }}"
                                class="border border-black px-6 py-2 text-sm tracking-widest text-black transition hover:bg-black hover:text-yellow-300">
                                READ MORE <span class="ml-1">&gt;</span>
                            </a>
                        </div>

                        {{-- Photo --}}
                        <div class="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[16rem] sm:w-1/2">
                            <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}" loading="lazy"
                                style="object-position: {{ $leader['focus'] }}"
                                class="absolute inset-0 h-full w-full object-cover">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
