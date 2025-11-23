@props(['banner'])

<div class="popup-overlay" id="popup-banner">
    <div class="popup-content">
        <div class="popup-close" id="close-popup">
            <i class="fas fa-times"></i>
        </div>
        @if($banner->is_clickable && $banner->link)
            <a href="{{ $banner->link }}" target="_blank">
                <img 
                    src="{{ asset('storage/' . $banner->image) }}" 
                    alt="{{ $banner->title }}"
                    class="w-full h-auto rounded-lg shadow-2xl"
                >
            </a>
        @else
            <img 
                src="{{ asset('storage/' . $banner->image) }}" 
                alt="{{ $banner->title }}"
                class="w-full h-auto rounded-lg shadow-2xl"
            >
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Show popup after page load
    window.addEventListener('load', function() {
        // Check if popup was already shown in this session
        const popupShown = sessionStorage.getItem('popupBannerShown');
        
        if (!popupShown) {
            setTimeout(function() {
                document.getElementById('popup-banner').classList.add('active');
                sessionStorage.setItem('popupBannerShown', 'true');
                
                // Auto close after duration
                @if($banner->display_duration)
                    setTimeout(function() {
                        closePopup();
                    }, {{ $banner->display_duration * 1000 }});
                @endif
            }, 1000); // Show after 1 second
        }
    });
    
    // Close popup
    function closePopup() {
        document.getElementById('popup-banner').classList.remove('active');
    }
    
    document.getElementById('close-popup').addEventListener('click', closePopup);
    
    // Close when clicking overlay
    document.getElementById('popup-banner').addEventListener('click', function(e) {
        if (e.target === this) {
            closePopup();
        }
    });
</script>
@endpush