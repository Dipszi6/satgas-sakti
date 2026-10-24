@props(['items' => []])

@if ($items)
    <nav aria-label="Breadcrumb" class="text-[11px] text-[#6b7a77]">
        @foreach ($items as $label => $url)
            @if ($url)
                <a href="{{ $url }}" class="hover:text-[#17665E]">{{ $label }}</a>
            @else
                <span>{{ $label }}</span>
            @endif
            @unless ($loop->last)
                <span class="mx-1">/</span>
            @endunless
        @endforeach
    </nav>
@endif
