<!-- WhatsApp Floating Button & Popup (Bottom) -->
<div id="wa-widget" class="fixed bottom-6 right-6 z-50">
    {{-- Popup Card --}}
    <div id="wa-popup" class="hidden absolute bottom-16 right-0 w-80 bg-white rounded-lg shadow-2xl overflow-hidden wa-popup-enter">
        {{-- Header --}}
        <div class="bg-[#25D366] px-5 py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg">Start a Conversation</h3>
                    <p class="text-white/80 text-sm">Hi! Click one of our member below to chat on <span class="font-semibold">WhatsApp</span></p>
                </div>
            </div>
        </div>
        
        {{-- Body --}}
        <div class="px-5 py-4">
            <p class="text-gray-500 text-sm mb-4">The team typically replies in a few minutes.</p>
            
            @php
                $whatsappNumber = config('mujijaya.contact.whatsapp');
                $eceranMessage = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin bertanya tentang pembelian eceran.');
                $grosirMessage = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin bertanya tentang pembelian grosir/reseller.');
            @endphp
            
            {{-- Eceran Option --}}
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $eceranMessage }}" 
               target="_blank"
               rel="noopener"
               class="flex items-center gap-4 p-3 rounded-lg border-l-4 border-[#25D366] bg-gray-50 hover:bg-gray-100 transition-colors mb-3">
                <div class="w-12 h-12 bg-[#25D366] rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">Eceran</p>
                </div>
                <svg class="w-6 h-6 text-[#25D366]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </a>
            
            {{-- Grosir Option --}}
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $grosirMessage }}" 
               target="_blank"
               rel="noopener"
               class="flex items-center gap-4 p-3 rounded-lg border-l-4 border-[#25D366] bg-gray-50 hover:bg-gray-100 transition-colors">
                <div class="w-12 h-12 bg-[#25D366] rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">Grosir</p>
                </div>
                <svg class="w-6 h-6 text-[#25D366]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </a>
        </div>
    </div>
    
    {{-- Floating Button with Label --}}
    <div class="flex items-center gap-3">
        {{-- Label --}}
        <div id="wa-label" class="hidden sm:flex items-center bg-white px-4 py-2 rounded-full shadow-lg">
            <span class="text-gray-600 text-sm">Need Help?</span>
            <span class="text-gray-900 font-semibold text-sm ml-1">Chat with us</span>
        </div>
        
        {{-- Button --}}
        <button id="wa-toggle" class="w-14 h-14 bg-[#25D366] rounded-full flex items-center justify-center shadow-lg hover:bg-[#20BD5A] transition-all hover:scale-110">
            <svg id="wa-icon" class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <svg id="wa-close-icon" class="w-7 h-7 text-white hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const waToggle = document.getElementById('wa-toggle');
    const waPopup = document.getElementById('wa-popup');
    const waIcon = document.getElementById('wa-icon');
    const waCloseIcon = document.getElementById('wa-close-icon');
    const waLabel = document.getElementById('wa-label');
    const backToTop = document.getElementById('back-to-top');
    
    if (waToggle) {
        waToggle.addEventListener('click', function() {
            waPopup.classList.toggle('hidden');
            waIcon.classList.toggle('hidden');
            waCloseIcon.classList.toggle('hidden');
            
            // Hide label and move Back to Top when popup is open
            if (!waPopup.classList.contains('hidden')) {
                waLabel.classList.add('hidden');
                // Move BTT higher when popup is open
                if (backToTop) {
                    backToTop.style.bottom = '380px';
                }
            } else {
                waLabel.classList.remove('sm:hidden');
                // Reset BTT position when popup is closed
                if (backToTop) {
                    backToTop.style.bottom = '90px';
                }
            }
        });
    }
    
    // Close popup when clicking outside
    document.addEventListener('click', function(e) {
        const waWidget = document.getElementById('wa-widget');
        if (waWidget && !waWidget.contains(e.target)) {
            waPopup.classList.add('hidden');
            waIcon.classList.remove('hidden');
            waCloseIcon.classList.add('hidden');
            waLabel.classList.remove('sm:hidden');
            // Reset BTT position
            if (backToTop) {
                backToTop.style.bottom = '90px';
            }
        }
    });
});
</script>
