@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<!-- Page Header - BnR Indonesia Style -->
<section class="relative py-20 bg-brand-600 overflow-hidden">
    {{-- Decorative Wave Pattern Left --}}
    <div class="absolute left-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-20">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
            @for($i = 0; $i < 15; $i++)
            <path d="M{{ -50 + $i * 20 }} 0 Q{{ 50 + $i * 15 }} {{ 100 + $i * 10 }} {{ -30 + $i * 18 }} 200 Q{{ 80 + $i * 12 }} {{ 300 + $i * 8 }} {{ -50 + $i * 20 }} 400" stroke-linecap="round"/>
            @endfor
        </svg>
    </div>
    
    {{-- Decorative Wave Pattern Right --}}
    <div class="absolute right-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-20">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
            @for($i = 0; $i < 15; $i++)
            <path d="M{{ 250 - $i * 20 }} 0 Q{{ 150 - $i * 15 }} {{ 100 + $i * 10 }} {{ 230 - $i * 18 }} 200 Q{{ 120 - $i * 12 }} {{ 300 + $i * 8 }} {{ 250 - $i * 20 }} 400" stroke-linecap="round"/>
            @endfor
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <span class="inline-block text-brand-200 font-semibold text-sm uppercase tracking-wider mb-4">Kontak</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-heading font-bold text-white leading-tight">Hubungi Kami</h1>
            <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-2xl mx-auto">
                Ada pertanyaan atau ingin memesan? Jangan ragu untuk menghubungi kami.
            </p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Contact Info Side -->
            <div class="lg:col-span-2 space-y-8" data-aos="fade-right">
                <div>
                    <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Kami siap melayani pertanyaan dan pesanan Anda. Hubungi kami melalui salah satu cara di bawah ini.
                    </p>
                </div>
                
                <!-- Contact Items -->
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Alamat</h3>
                            <p class="text-gray-600">{{ config('mujijaya.contact.full_address') }}</p>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="150">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Telepon</h3>
                            <a href="tel:{{ config('mujijaya.contact.phone') }}" class="text-gray-600 hover:text-brand-600 transition-colors">
                                {{ config('mujijaya.contact.phone') }}
                            </a>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                            <a href="mailto:{{ config('mujijaya.contact.email') }}" class="text-gray-600 hover:text-brand-600 transition-colors">
                                {{ config('mujijaya.contact.email') }}
                            </a>
                        </div>
                    </div>
                    
                    <!-- Hours -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="250">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Jam Operasional</h3>
                            <p class="text-gray-600">Senin - Sabtu: 08.00 - 17.00</p>
                            <p class="text-gray-500 text-sm">Minggu & Tanggal Merah Tutup</p>
                        </div>
                    </div>
                </div>
                
                <!-- WhatsApp CTA -->
                <div class="bg-brand-600 p-6 text-white rounded" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center gap-4 mb-4">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <div>
                            <h3 class="text-lg font-bold">Respon Lebih Cepat?</h3>
                            <p class="text-brand-200 text-sm">Hubungi kami langsung via WhatsApp</p>
                        </div>
                    </div>
                    
                    @php
                        $whatsappNumber = config('mujijaya.contact.whatsapp');
                        $message = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin bertanya tentang produk Anda.');
                        $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
                    @endphp
                    
                    <a href="{{ $whatsappLink }}" 
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2 w-full justify-center px-6 py-3 bg-white text-brand-600 font-semibold rounded hover:bg-gray-100 transition-colors">
                        Chat Sekarang
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Contact Form Side -->
            <div class="lg:col-span-3" data-aos="fade-left">
                <div class="bg-gray-50 p-8 md:p-10 border border-gray-100 rounded">
                    <h2 class="text-2xl font-heading font-bold text-gray-900 mb-2">Kirim Pesan</h2>
                    <p class="text-gray-600 mb-8">Isi formulir di bawah ini dan kami akan segera menghubungi Anda.</p>
                    
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded focus:ring-2 focus:ring-brand-600 focus:border-brand-600 transition-all @error('name') border-red-500 @enderror"
                                       placeholder="Masukkan nama Anda">
                                @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP</label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone') }}"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded focus:ring-2 focus:ring-brand-600 focus:border-brand-600 transition-all @error('phone') border-red-500 @enderror"
                                       placeholder="Contoh: 08123456789">
                                @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded focus:ring-2 focus:ring-brand-600 focus:border-brand-600 transition-all @error('email') border-red-500 @enderror"
                                   placeholder="contoh@email.com">
                            @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                            <textarea id="message" 
                                      name="message" 
                                      rows="5"
                                      class="w-full px-4 py-3 bg-white border border-gray-200 rounded focus:ring-2 focus:ring-brand-600 focus:border-brand-600 transition-all resize-none @error('message') border-red-500 @enderror"
                                      placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" 
                                class="w-full px-6 py-4 bg-brand-600 text-white font-semibold text-lg rounded hover:bg-brand-700 transition-all">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">FAQ</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Pertanyaan Umum</h2>
        </div>
        
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="border border-gray-200 rounded overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <button class="faq-toggle w-full flex items-center justify-between p-6 text-left bg-white hover:bg-gray-50 transition-colors">
                    <span class="font-heading font-semibold text-gray-900">Berapa lama proses pengerjaan pesanan?</span>
                    <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Proses pengerjaan tergantung pada jenis dan jumlah pesanan. Untuk pesanan satuan biasanya 2-3 hari kerja, sedangkan untuk pesanan grosir bisa memakan waktu 1-2 minggu. Kami akan memberikan estimasi waktu yang lebih akurat saat Anda melakukan pemesanan.</p>
                </div>
            </div>
            
            <!-- FAQ 2 -->
            <div class="border border-gray-200 rounded overflow-hidden" data-aos="fade-up" data-aos-delay="150">
                <button class="faq-toggle w-full flex items-center justify-between p-6 text-left bg-white hover:bg-gray-50 transition-colors">
                    <span class="font-heading font-semibold text-gray-900">Apakah bisa memesan produk custom?</span>
                    <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Ya, kami menerima pesanan custom! Anda bisa request ukuran, warna, atau desain khusus. Untuk pesanan custom, silakan hubungi kami via WhatsApp untuk diskusi lebih lanjut mengenai spesifikasi dan harga.</p>
                </div>
            </div>
            
            <!-- FAQ 3 -->
            <div class="border border-gray-200 rounded overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <button class="faq-toggle w-full flex items-center justify-between p-6 text-left bg-white hover:bg-gray-50 transition-colors">
                    <span class="font-heading font-semibold text-gray-900">Bagaimana cara melakukan pembayaran?</span>
                    <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Kami menerima pembayaran melalui transfer bank (BCA, BRI, Mandiri) dan juga COD untuk wilayah Kudus dan sekitarnya. Untuk pesanan grosir, biasanya kami menerapkan sistem DP 50%.</p>
                </div>
            </div>
            
            <!-- FAQ 4 -->
            <div class="border border-gray-200 rounded overflow-hidden" data-aos="fade-up" data-aos-delay="250">
                <button class="faq-toggle w-full flex items-center justify-between p-6 text-left bg-white hover:bg-gray-50 transition-colors">
                    <span class="font-heading font-semibold text-gray-900">Apakah bisa kirim ke luar kota?</span>
                    <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Tentu bisa! Kami melayani pengiriman ke seluruh Indonesia melalui berbagai ekspedisi seperti JNE, J&T, SiCepat, dan lainnya. Ongkos kirim ditanggung pembeli dan akan dikalkulasikan berdasarkan berat dan tujuan pengiriman.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10" data-aos="fade-up">
            <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900">Lokasi Kami</h2>
            <p class="mt-2 text-gray-600">{{ config('mujijaya.contact.full_address') }}</p>
        </div>
        
        <!-- Map Placeholder -->
        <div class="bg-white overflow-hidden shadow-lg border border-gray-100 rounded" data-aos="zoom-in">
            <div class="aspect-[21/9] bg-gray-100 flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <p class="text-gray-500 font-medium">Google Maps</p>
                    <p class="text-sm text-gray-400 mt-1">{{ config('mujijaya.contact.address') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // FAQ Accordion
    document.querySelectorAll('.faq-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.faq-icon');
            
            // Close other FAQs
            document.querySelectorAll('.faq-content').forEach(item => {
                if (item !== content) {
                    item.classList.add('hidden');
                    item.previousElementSibling.querySelector('.faq-icon').classList.remove('rotate-180');
                }
            });
            
            // Toggle current FAQ
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });
</script>
@endpush
