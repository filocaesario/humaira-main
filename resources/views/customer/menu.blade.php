<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-serif font-bold text-xl text-coffee-900 leading-tight">
            Menu: {{ $table->name }}
        </h2>
    </x-slot>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    @endpush

    <div class="py-6 bg-cream-200 min-h-screen relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">

            <div class="relative rounded-2xl overflow-hidden shadow-xl border border-coffee-900/10 mb-8">
                <img src="{{ asset('images/banner.jpg') }}" alt="Humaira Coffee Banner" class="w-full h-48 md:h-64 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-coffee-900/80 to-transparent flex items-end">
                    <div class="p-6">
                        <h1 class="text-white font-serif text-3xl font-bold">Humaira Coffee & Kitchen</h1>
                        <p class="text-cream-200 text-sm mt-1">Rasakan kehangatan dalam setiap seduhan.</p>
                    </div>
                </div>
            </div>

            <div class="mb-10 relative group">
              
                <button id="prev-diskon" class="absolute left-2 top-1/2 -translate-y-1/2 bg-coffee-900/80 text-cream-100 p-2 rounded-full opacity-0 group-hover:opacity-100 transition hover:bg-terracotta-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button id="next-diskon" class="absolute right-2 top-1/2 -translate-y-1/2 bg-coffee-900/80 text-cream-100 p-2 rounded-full opacity-0 group-hover:opacity-100 transition hover:bg-terracotta-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <div class="relative mb-12 h-32 flex justify-between items-center px-4 overflow-hidden md:overflow-visible">
                <img id="logo-left" src="{{ asset('images/logo.png') }}" alt="Logo Left" class="w-24 h-24 md:w-32 md:h-32 object-contain drop-shadow-lg relative z-10">
                <div class="flex-1 border-b-2 border-dashed border-coffee-300 mx-4"></div>
                <img id="logo-right" src="{{ asset('images/logo.png') }}" alt="Logo Right" class="w-24 h-24 md:w-32 md:h-32 object-contain drop-shadow-lg relative z-10">
            </div>

            <nav class="mb-10 overflow-x-auto pb-2 scrollbar-hide">
                <div class="flex space-x-3 min-w-max px-1">
                    <a href="{{ route('customer.menu.show', $table) }}"
                       class="px-5 py-2 rounded-full text-sm font-bold transition shadow-sm border
                       {{ !$selectedCategory ? 'bg-coffee-900 text-cream-100 border-coffee-900' : 'bg-white text-coffee-700 border-coffee-200 hover:border-terracotta-500 hover:text-terracotta-600' }}">
                        ALL MENU
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('customer.menu.category', [$table, $cat]) }}"
                           class="px-5 py-2 rounded-full text-sm font-bold transition shadow-sm border
                           {{ $selectedCategory && $selectedCategory->id == $cat->id ? 'bg-coffee-900 text-cream-100 border-coffee-900' : 'bg-white text-coffee-700 border-coffee-200 hover:border-terracotta-500 hover:text-terracotta-600' }}">
                            {{ strtoupper($cat->name) }}
                        </a>
                    @endforeach
                </div>
            </nav>

            <main id="menu">
                @foreach ($categories as $category)
                    <section class="mb-12">
                        @if (!$selectedCategory)
                            <div class="flex items-center mb-6">
                                <h2 class="text-2xl font-serif font-bold text-coffee-900 pr-4 bg-cream-200 z-10">
                                    {{ $category->name }}
                                </h2>
                                <div class="flex-grow h-px bg-coffee-300"></div>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                            @forelse ($category->products as $product)
                                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300 border border-coffee-100 overflow-hidden flex flex-col h-full group">

                                    <div class="relative overflow-hidden h-40 bg-cream-100">
                                        @if ($product->image)
                                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-coffee-300">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l-1-1m6-3l-2 2"/></svg>
                                            </div>
                                        @endif

                                        @if($product->average_rating > 0)
                                            <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-lg shadow-sm flex items-center text-xs font-bold text-coffee-900">
                                                <svg class="w-3 h-3 text-yellow-400 fill-current mr-1" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                                {{ number_format($product->average_rating, 1) }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-4 flex flex-col flex-grow">
                                        <h3 class="font-serif font-bold text-coffee-900 text-lg leading-tight mb-1 line-clamp-2">{{ $product->name }}</h3>

                                        <div class="mt-2 mb-4">
                                            @if($product->discounted_price < $product->price)
                                                <div class="flex flex-col">
                                                    <span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                                    <span class="text-lg font-bold text-terracotta-600">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</span>
                                                </div>
                                            @else
                                                <span class="text-lg font-bold text-coffee-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            @endif
                                        </div>

                                        <div class="mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form relative z-20">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full bg-coffee-900 text-cream-100 font-bold py-2 rounded-lg hover:bg-terracotta-500 transition-colors duration-300 flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                                    Tambah
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-8 text-center bg-white rounded-xl border border-dashed border-coffee-200">
                                    <p class="text-coffee-500 font-serif italic">Belum ada menu di kategori ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </main>
        </div>

        <a href="{{ route('cart.show') }}" class="fixed bottom-6 right-6 z-40 bg-terracotta-500 hover:bg-terracotta-600 text-white font-bold py-3 px-6 rounded-full shadow-2xl transition duration-300 transform hover:scale-105 flex items-center gap-3 border-2 border-white ring-2 ring-terracotta-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Keranjang</span>
        </a>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. GSAP LOGIC (Sama seperti sebelumnya) ---
        const logoLeft = document.getElementById('logo-left');
        const logoRight = document.getElementById('logo-right');

        if(logoLeft && logoRight) {
            const mainTl = gsap.timeline();

            // Animasi Masuk
            mainTl.fromTo(logoLeft,
                { x: -100, opacity: 0, rotation: -180, scale: 0.5 },
                { x: 0, opacity: 1, rotation: 0, scale: 1, duration: 1.5, ease: "back.out(1.7)" }
            ).fromTo(logoRight,
                { x: 100, opacity: 0, rotation: 180, scale: 0.5 },
                { x: 0, opacity: 1, rotation: 0, scale: 1, duration: 1.5, ease: "back.out(1.7)" }, "-=1.2"
            );

            // Hover Effects
            const addHoverEffect = (el, rot) => {
                el.addEventListener('mouseenter', () => gsap.to(el, { scale: 1.1, rotation: rot, duration: 0.4 }));
                el.addEventListener('mouseleave', () => gsap.to(el, { scale: 1, rotation: 0, duration: 0.4 }));
            };
            addHoverEffect(logoLeft, 15);
            addHoverEffect(logoRight, -15);
        }

        // --- 2. SLIDER LOGIC ---
        const slider = document.getElementById('diskon-slider');
        const prevBtn = document.getElementById('prev-diskon');
        const nextBtn = document.getElementById('next-diskon');

        if(slider && prevBtn && nextBtn) {
            let currentSlide = 0;
            const totalSlides = 3;

            function updateSlider() {
                slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            }

            prevBtn.addEventListener('click', () => {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateSlider();
            });

            nextBtn.addEventListener('click', () => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            });

            // Auto slide setiap 5 detik
            setInterval(() => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            }, 5000);
        }

        // --- 3. AJAX CART LOGIC ---
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Tambahkan efek loading pada tombol
                const btn = this.querySelector('button');
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                btn.disabled = true;

                const formData = new FormData(this);
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Gagal menambahkan ke keranjang.', 'error');
                })
                .finally(() => {
                    // Kembalikan tombol ke semula
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                });
            });
        });

        // --- 4. CUSTOM NOTIFICATION (Themed) ---
        function showNotification(message, type) {
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) existingNotification.remove();

            const notification = document.createElement('div');
            // Warna disesuaikan dengan tema Rustic (Coffee/Terracotta)
            const bgClass = type === 'success' ? 'bg-coffee-900 border-l-4 border-terracotta-500' : 'bg-red-600 border-l-4 border-red-800';

            notification.className = `notification fixed top-24 right-4 px-6 py-4 rounded-lg shadow-2xl z-50 text-cream-100 flex items-center gap-3 transform translate-x-full transition-transform duration-500 ease-out ${bgClass}`;

            const icon = type === 'success'
                ? '<svg class="w-6 h-6 text-terracotta-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
                : '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';

            notification.innerHTML = `
                ${icon}
                <div>
                    <h4 class="font-bold font-serif text-sm">${type === 'success' ? 'Berhasil' : 'Gagal'}</h4>
                    <p class="text-xs text-cream-200">${message}</p>
                </div>
            `;

            document.body.appendChild(notification);

            // Animasi Slide In (menggunakan requestAnimationFrame agar smooth)
            requestAnimationFrame(() => {
                notification.classList.remove('translate-x-full');
            });

            // Hilangkan otomatis
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 500);
            }, 3000);
        }
    });
    </script>
</x-guest-layout>
