@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<!-- Page Header -->
<section class="relative py-20 bg-black overflow-hidden">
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
            <span class="inline-block text-gray-300 font-semibold text-sm uppercase tracking-wider mb-4">Kontak</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight">HUBUNGI KAMI</h1>
            <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-2xl mx-auto">
                Ada pertanyaan atau ingin memesan? Jangan ragu untuk menghubungi kami.
            </p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Contact Info Side -->
            <div class="lg:col-span-2 space-y-8" data-aos="fade-right">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Kami siap melayani pertanyaan dan pesanan Anda. Hubungi kami melalui salah satu cara di bawah ini.
                    </p>
                </div>
                
                <!-- Contact Items -->
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Alamat</h3>
                            <p class="text-gray-600">Kec. Bae, Panjang, Kabupaten Kudus, Jawa Tengah</p>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="150">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Telepon</h3>
                            <a href="tel:087746555685" class="text-gray-600 hover:text-black transition-colors">
                                087746555685
                            </a>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                            <a href="mailto:mujijaya063@gmail.com" class="text-gray-600 hover:text-black transition-colors">
                                mujijaya063@gmail.com
                            </a>
                        </div>
                    </div>
                    
                    <!-- Hours -->
                    <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="250">
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center flex-shrink-0 border border-gray-200">
                            <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Jam Operasional</h3>
                            <p class="text-gray-600">Senin - Sabtu: 07.00 - 17.00</p>
                            <p class="text-red-500 text-sm font-medium">Hari Minggu Tutup</p>
                        </div>
                    </div>
                </div>
                
                <!-- WhatsApp CTA - GREEN -->
                <div class="bg-green-600 p-6 text-white rounded-xl" data-aos="fade-up" data-aos-delay="300" style="background-color: #25D366 !important;">
                    <div class="flex items-center gap-4 mb-4">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <div>
                            <h3 class="text-lg font-bold">Respon Lebih Cepat?</h3>
                            <p class="text-white/80 text-sm">Hubungi kami langsung via WhatsApp</p>
                        </div>
                    </div>
                    
                    @php
                        $whatsappNumber = '6287746555685';
                        $message = urlencode('Halo Muji Jaya Production, saya ingin bertanya tentang produk Anda.');
                        $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
                    @endphp
                    
                    <a href="{{ $whatsappLink }}" 
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2 w-full justify-center px-6 py-3 bg-white text-green-600 font-bold rounded-full hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Chat Sekarang
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Contact Form Side - Redirects to WhatsApp -->
            <div class="lg:col-span-3" data-aos="fade-left">
                <div class="bg-gray-50 p-8 md:p-10 border border-gray-100 rounded-xl">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Kirim Pesan via WhatsApp</h2>
                    <p class="text-gray-600 mb-8">Isi formulir di bawah ini dan pesan akan dikirim ke WhatsApp kami.</p>
                    
                    <form id="contactForm" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       required
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                       placeholder="Masukkan nama Anda">
                            </div>
                            
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP <span class="text-red-500">*</span></label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       required
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                       placeholder="Contoh: 08123456789">
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Subjek</label>
                            <select id="subject" 
                                    name="subject"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                                <option value="Tanya Produk">Tanya Produk</option>
                                <option value="Pemesanan">Pemesanan</option>
                                <option value="Reseller">Info Reseller</option>
                                <option value="Custom Order">Custom Order</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Pesan <span class="text-red-500">*</span></label>
                            <textarea id="message" 
                                      name="message" 
                                      rows="5"
                                      required
                                      class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all resize-none"
                                      placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>
                        
                        <!-- Submit - GREEN with WA icon -->
                        <button type="submit" 
                                class="w-full px-6 py-4 bg-green-600 text-white font-bold text-lg rounded-full hover:bg-green-700 transition-all inline-flex items-center justify-center gap-3"
                                style="background-color: #25D366 !important;">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Kirim via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section - Same as Home -->
<section class="py-20 bg-gray-50 font-sans">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 font-sans">Pertanyaan Umum</h2>
            <p class="text-gray-500 mt-3">Jawaban untuk pertanyaan yang sering diajukan</p>
        </div>
        
        <!-- Simple Accordion - Same as Home -->
        <div class="flex flex-col gap-3" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                <button class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Dimana lokasi toko offline Muji Jaya?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="hidden px-5 pb-5 text-gray-600 leading-relaxed">
                    Lokasi kami berada di Kecamatan Bae, Panjang, Kabupaten Kudus, Jawa Tengah. Silakan cari "Mujijaya Sangkar Kudus NEW" di Google Maps untuk melihat lokasi tepatnya.
                </div>
            </div>
            
            <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                <button class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Apakah barang di toko selalu ready stock?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="hidden px-5 pb-5 text-gray-600 leading-relaxed">
                    Sebagian besar produk Best Seller kami usahakan selalu ready di toko. Namun agar lebih pasti sebelum datang, kami sarankan konfirmasi stok via WhatsApp.
                </div>
            </div>
            
            <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                <button class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Apakah bisa melihat langsung kualitas barangnya?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="hidden px-5 pb-5 text-gray-600 leading-relaxed">
                    Sangat bisa! Kami justru menyarankan Anda datang langsung ke toko untuk melihat detail pengerjaan dan merasakan kualitas bahan sangkar kami secara langsung.
                </div>
            </div>
            
            <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                <button class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Mengapa memilih sangkar dari Muji Jaya?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="hidden px-5 pb-5 text-gray-600 leading-relaxed">
                    Kami menggunakan bahan kayu berkualitas premium dengan pengerjaan detail dan rapi. Selain itu, model sangkar kami selalu mengikuti tren terbaru di dunia kicau mania.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section - Black BG -->
<section class="py-20 bg-black" style="background-color: #000000 !important;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-gray-400 font-semibold text-sm uppercase tracking-wider">Lokasi Kami</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-bold text-white">Kunjungi Toko Kami</h2>
            <p class="mt-4 text-gray-300 max-w-2xl mx-auto">Kecamatan Bae, Panjang, Kabupaten Kudus, Jawa Tengah</p>
        </div>
        
        <!-- Map -->
        <div class="bg-gray-800 overflow-hidden shadow-2xl border border-gray-700 rounded-xl" data-aos="zoom-in">
            <div class="aspect-[21/9] relative">
                 <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d41101.972133798445!2d110.81156622734949!3d-6.800949291860162!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70db00752cd94d%3A0x785228d5ee6a3d78!2sMujijaya%20Sangkar%20Kudus%20NEW!5e0!3m2!1sid!2sid!4v1770562396871!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="absolute inset-0 w-full h-full">
                </iframe>
            </div>
        </div>
        
        <!-- Address Card -->
        <div class="mt-8 text-center" data-aos="fade-up">
            <div class="inline-flex items-center gap-3 bg-gray-900 px-6 py-4 rounded-full border border-gray-700">
                <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-white font-medium">Mujijaya Sangkar Kudus NEW - Kec. Bae, Kudus</span>
            </div>
        </div>
    </div>
</section>

<style>
    /* FAQ Icon Rotation */
    .faq-icon.rotate {
        transform: rotate(180deg);
    }
</style>

<script>
    // FAQ Toggle function
    function toggleFaq(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.faq-icon');
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            if(icon) icon.classList.add('rotate');
        } else {
            content.classList.add('hidden');
            if(icon) icon.classList.remove('rotate');
        }
    }
    
    // Form submission to WhatsApp
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const phone = document.getElementById('phone').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        
        // WhatsApp number (without + sign)
        const waNumber = '6287746555685';
        
        // Compose message
        const waMessage = `Halo Muji Jaya Production,

*Nama:* ${name}
*No. HP:* ${phone}
*Subjek:* ${subject}

*Pesan:*
${message}

---
Dikirim dari website Muji Jaya`;
        
        // Encode message
        const encodedMessage = encodeURIComponent(waMessage);
        
        // Open WhatsApp
        window.open(`https://wa.me/${waNumber}?text=${encodedMessage}`, '_blank');
    });
</script>
@endsection
