@props(['banner'])

<div class="banner-container">
    @if($banner->is_clickable && $banner->link)
        <a href="{{ $banner->link }}" target="_blank" class="block">
            <img 
                src="{{ asset('storage/' . $banner->image) }}" 
                alt="{{ $banner->title }}"
                class="w-full h-auto {{ $banner->type === 'sidebar' ? 'max-h-96' : '' }} object-cover"
            >
        </a>
    @else
        <img 
            src="{{ asset('storage/' . $banner->image) }}" 
            alt="{{ $banner->title }}"
            class="w-full h-auto {{ $banner->type === 'sidebar' ? 'max-h-96' : '' }} object-cover"
        >
    @endif
</div>