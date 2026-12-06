@extends('layouts.menu')

@section('content')
    <!-- Welcome Banner -->
    <section class="mb-10 fade-up" id="welcomeBanner">
        <div class="bg-gradient-to-r from-brand-light to-white border border-brand/10 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-2xl">🌿</div>
            <div>
                <h3 class="text-sm font-semibold text-brand-dark mb-1">Welcome to Green Leaf</h3>
                <p class="text-xs text-muted leading-relaxed">We serve organic, fresh, and delicious meals.</p>
            </div>
        </div>
    </section>

    <!-- Dynamic Sections -->
    <section class="mb-10" id="specialSection">
        <h2 class="text-xs font-semibold uppercase tracking-widest text-muted mb-4">Today’s Special ⭐</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="specialsContainer"></div>
    </section>

    <section class="mb-12" id="sliderSection">
        <h2 class="text-xs font-semibold uppercase tracking-widest text-muted mb-4">Recommended 🔥</h2>
        <div class="slider-container" id="topPicksWrapper">
            <button class="slider-btn left" id="prevBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <div class="slider-track" id="recommendedContainer"></div>
            <button class="slider-btn right" id="nextBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </button>
        </div>
    </section>

    <section class="mb-12" id="topSellingSection">
        <h2 class="text-xs font-semibold uppercase tracking-widest text-muted mb-4">Top Selling 🏆</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4" id="topSellingContainer"></div>
    </section>

    <!-- Category Filters -->
    <section class="mb-6 fade-up" id="categorySection">
        <div class="flex gap-2 overflow-x-auto no-scrollbar -mx-5 px-5" id="categoryFilters"></div>
    </section>

    <!-- Menu List -->
    <section id="menuList"><div class="text-center py-10 text-muted">Loading menu...</div></section>

    <div id="paginationContainer" class="flex justify-center items-center gap-2 mt-8 mb-10"></div>

    <section class="mb-10 fade-up">
         <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-light via-white to-brand-light p-6 border border-brand/10 text-center shadow-sm">
            <div class="relative z-10">
                <div class="inline-block bg-white p-2 rounded-xl shadow-sm mb-3"><span class="text-2xl">🌿</span></div>
                <h3 class="font-head text-lg font-bold text-premium">Thank you for visiting Green Leaf Kitchen</h3>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // 1. Missing Utility Functions
        function getCart() { try { return JSON.parse(localStorage.getItem('cart')) || []; } catch(e) { return []; } }
        function saveCart(cart) { localStorage.setItem('cart', JSON.stringify(cart)); updateCartBadge(); }
        function updateCartBadge() { const c = getCart(); const t = c.reduce((s, i) => s + i.quantity, 0); const b = document.getElementById('cartBadge'); if(b){ b.textContent = t; b.style.display = t > 0 ? 'flex' : 'none'; } }
        function showToast(msg) { alert(msg); } // Temporary simple alert

        // 2. Data Injection
        const allCategories = @php echo json_encode($categories ?? []); @endphp;
        const allMenuItems = @php echo json_encode($menuItems ?? []); @endphp;

        // DEBUG CHECK
        console.log("Total Categories:", allCategories.length);
        console.log("Total Menu Items:", allMenuItems.length);

        // ✅ FIX: Simple Redirect (Black screen aur Back button bug fix)
        function loadFoodDetail(slug) {
            const url = `{{ route('customer.menu.show', ':slug') }}`.replace(':slug', slug);
            window.location.href = url;
        }

        // 4. Safe DOM Elements
        const welcomeBanner = document.getElementById('welcomeBanner');
        const recommendedContainer = document.getElementById('recommendedContainer');
        const topPicksWrapper = document.getElementById('topPicksWrapper');
        const categoryFilters = document.getElementById('categoryFilters');
        const menuList = document.getElementById('menuList');
        const paginationContainer = document.getElementById('paginationContainer');
        const specialsContainer = document.getElementById('specialsContainer');
        const topSellingContainer = document.getElementById('topSellingContainer');
        
        const searchBtn = document.getElementById('searchBtn');
        const searchOverlay = document.getElementById('searchOverlay');
        const searchInput = document.getElementById('searchInput');
        const closeSearchBtn = document.getElementById('closeSearchBtn');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const voiceSearchBtn = document.getElementById('voiceSearchBtn');

        const specialSection = document.getElementById('specialSection');
        const sliderSection = document.getElementById('sliderSection');
        const topSellingSection = document.getElementById('topSellingSection');

        let currentFilter = 'all';
        let currentPage = 1;
        const itemsPerPage = 10;
        let sliderPosition = 0;
        let cardWidth = 160; 
        let totalCards = 0;

        // 5. Init
        document.addEventListener('DOMContentLoaded', () => {
            renderCategories();
            renderSpecials(allMenuItems.filter(i => i.is_special));
            renderRecommended(allMenuItems.filter(i => i.is_recommended));
            renderTopSelling(allMenuItems.filter(i => i.is_top_selling));
            applyFilter('all');
            initEvents();
            initVoiceSearch();
            initSectionAnimations();
            
            // ✅ UPDATED: QR Table Logic
            handleTableLogic();
        });

        // ✅ NEW FUNCTION: Handle Table Logic for LocalStorage
        function handleTableLogic() {
            @if(isset($table))
                // Agar PHP se table variable aaya hai (QR Scan)
                console.log("Setting table from Server:", '{{ $table }}');
                localStorage.setItem('table_number', '{{ $table }}');
            @else
                // Agar direct aaya hai, to table data clear karo (Safety)
                console.log("Clearing table data (Direct Access)");
                localStorage.removeItem('table_number');
            @endif
        }

        function toggleLayoutMode(isFilterActive) {
            if (!welcomeBanner) return;
            if (isFilterActive) {
                welcomeBanner.style.display = 'none';
                if(specialSection) specialSection.style.display = 'none';
                if(sliderSection) sliderSection.style.display = 'none';
                if(topSellingSection) topSellingSection.style.display = 'none';
            } else {
                welcomeBanner.style.display = 'block';
                if(specialSection && allMenuItems.some(i => i.is_special)) specialSection.style.display = 'block';
                if(sliderSection && allMenuItems.some(i => i.is_recommended)) sliderSection.style.display = 'block';
                if(topSellingSection && allMenuItems.some(i => i.is_top_selling)) topSellingSection.style.display = 'block';
            }
        }

        function renderCategories() {
            if(!categoryFilters) return;
            categoryFilters.innerHTML = '';
            const allBtn = createFilterBtn('All', 'all', '🍽️');
            categoryFilters.appendChild(allBtn);
            allCategories.forEach(cat => {
                categoryFilters.appendChild(createFilterBtn(cat.name, cat.id, cat.icon || '🍴'));
            });
        }

        function createFilterBtn(name, id, icon) {
            const btn = document.createElement('button');
            const isActive = id === currentFilter;
            btn.className = `filter-btn px-4 py-2 text-xs font-medium border border-gray-200 rounded-full whitespace-nowrap transition-colors hover:border-brand text-premium ${isActive ? 'active' : ''}`;
            btn.innerHTML = `<span>${icon}</span> ${name}`;
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                applyFilter(id);
            });
            return btn;
        }

        function renderSpecials(items) {
            if(!specialsContainer) return;
            specialsContainer.innerHTML = '';
            if(items.length === 0) { if(specialSection) specialSection.style.display = 'none'; return; }
            
            items.forEach(item => {
                const card = document.createElement('div');
                card.className = "special-card cursor-pointer";
                card.onclick = () => loadFoodDetail(item.slug);
                card.innerHTML = `
                    <img src="${item.img_large || item.image}" alt="${item.name}">
                    <div class="special-overlay">
                        <span class="text-white/60 text-[10px] uppercase tracking-widest font-bold">Limited Offer</span>
                        <h3 class="text-white font-head font-bold text-xl mt-1">${item.name}</h3>
                        <div class="mt-3"><span class="bg-brand text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-lg">₹${item.price}</span></div>
                    </div>`;
                specialsContainer.appendChild(card);
            });
        }

        function renderRecommended(items) {
            if(!recommendedContainer) return;
            recommendedContainer.innerHTML = '';
            if(items.length === 0) { if(sliderSection) sliderSection.style.display = 'none'; return; }

            items.forEach(item => {
                const card = document.createElement('div');
                card.className = "pick-card flex-shrink-0 mr-4 cursor-pointer";
                card.onclick = () => loadFoodDetail(item.slug);
                card.innerHTML = `
                    <div class="w-36 rounded-2xl overflow-hidden bg-white shadow-sm border border-gray-100">
                        <div class="h-28 w-full overflow-hidden bg-gray-50">
                            <img src="${item.img_medium || item.image}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <h4 class="text-sm font-semibold text-premium truncate">${item.name}</h4>
                            <p class="text-xs text-muted mt-0.5 mb-2">₹${item.price}</p>
                        </div>
                    </div>`;
                recommendedContainer.appendChild(card);
            });
            initSlider();
        }

        function renderTopSelling(items) {
            if(!topSellingContainer) return;
            topSellingContainer.innerHTML = '';
            if(items.length === 0) { if(topSellingSection) topSellingSection.style.display = 'none'; return; }

            items.forEach(item => {
                const card = document.createElement('div');
                card.className = "top-selling-card cursor-pointer";
                card.onclick = () => loadFoodDetail(item.slug);
                card.innerHTML = `
                    <div class="w-full h-28 overflow-hidden bg-gray-50">
                        <img src="${item.img_large || item.image}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-3 text-center">
                        <h4 class="text-xs font-semibold text-premium truncate">${item.name}</h4>
                        <p class="text-xs text-brand font-bold mt-1">₹${item.price}</p>
                    </div>`;
                topSellingContainer.appendChild(card);
            });
        }
        
        function applyFilter(filterId) {
            currentFilter = filterId;
            currentPage = 1;
            toggleLayoutMode(currentFilter !== 'all');
            updateView();
        }

        function updateView() {
            let filteredItems = allMenuItems;
            if (currentFilter !== 'all') {
                filteredItems = allMenuItems.filter(i => i.category_id == currentFilter);
            }
            const totalItems = filteredItems.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const paginatedItems = filteredItems.slice(startIndex, startIndex + itemsPerPage);

            renderMenuItems(paginatedItems, startIndex);
            renderPagination(totalPages);
        }

        function renderMenuItems(items, startIndex) {
            if(!menuList) return;
            menuList.innerHTML = '';
            if (items.length === 0) {
                menuList.innerHTML = `<p class="text-center text-muted py-20 text-sm bg-gray-50 rounded-xl">No items found.</p>`;
                return;
            }
            
            items.forEach((item, index) => {
                const globalIndex = startIndex + index + 1;
                const card = document.createElement('div');
                card.className = "menu-item-card cursor-pointer";
                card.onclick = () => loadFoodDetail(item.slug);
                card.innerHTML = `
                    <div class="flex gap-3 items-center">
                        <div class="serial-badge">${globalIndex}</div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-semibold text-premium truncate">${item.name}</h3>
                            <p class="text-xs text-muted leading-relaxed line-clamp-1 mt-0.5">${item.desc || item.description}</p>
                            <span class="text-sm font-bold text-brand mt-1 inline-block">₹${item.price}</span>
                        </div>
                        <div class="img-zoom-container w-20 h-20 bg-gray-50 self-center">
                            <img src="${item.img_thumb || item.image}" class="w-full h-full object-cover">
                        </div>
                    </div>`;
                menuList.appendChild(card);
            });
            
            if(typeof gsap !== 'undefined') {
                gsap.fromTo("#menuList > div", { opacity: 0, y: 20 }, { opacity: 1, y: 0, stagger: 0.05, duration: 0.5 });
            }
        }

        function renderPagination(totalPages) {
            if(!paginationContainer) return;
            paginationContainer.innerHTML = '';
            if (totalPages <= 1) return;
            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.className = `page-btn ${i === currentPage ? 'active' : 'bg-white text-premium hover:bg-gray-50'}`;
                btn.textContent = i;
                btn.addEventListener('click', () => {
                    currentPage = i; updateView();
                    window.scrollTo({ top: menuList.offsetTop - 140, behavior: 'smooth' });
                });
                paginationContainer.appendChild(btn);
            }
        }

        function initEvents() {
            if (nextBtn) nextBtn.addEventListener('click', slideNext);
            if (prevBtn) prevBtn.addEventListener('click', slidePrev);

            if (searchBtn && searchOverlay) {
                searchBtn.addEventListener('click', () => {
                    searchOverlay.classList.remove('hidden');
                    if(typeof gsap !== 'undefined') gsap.fromTo(searchOverlay, { y: -20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4 });
                    setTimeout(() => { if(searchInput) searchInput.focus(); }, 100);
                });
            }

            if (closeSearchBtn && searchOverlay) {
                closeSearchBtn.addEventListener('click', () => {
                    if(typeof gsap !== 'undefined') gsap.to(searchOverlay, { y: -20, opacity: 0, duration: 0.3, onComplete: () => searchOverlay.classList.add('hidden') });
                    else searchOverlay.classList.add('hidden');
                    if(searchInput) searchInput.value = '';
                    applyFilter(currentFilter);
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const term = e.target.value.toLowerCase();
                    if(!term) { applyFilter(currentFilter); return; }
                    toggleLayoutMode(true);
                    const res = allMenuItems.filter(i => i.name.toLowerCase().includes(term));
                    currentPage = 1;
                    renderMenuItems(res, 0); 
                    if(paginationContainer) paginationContainer.innerHTML = ''; 
                });
            }
        }

        function initVoiceSearch() {
            if (!voiceSearchBtn || !searchInput) return;
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (SpeechRecognition) {
                const recognition = new SpeechRecognition();
                recognition.continuous = false; recognition.lang = 'en-US'; 
                recognition.onstart = () => { voiceSearchBtn.classList.add('listening'); searchInput.placeholder = "Listening..."; searchInput.value = ""; };
                recognition.onend = () => { voiceSearchBtn.classList.remove('listening'); searchInput.placeholder = "Search food..."; };
                recognition.onresult = (event) => { searchInput.value = event.results[0][0].transcript; searchInput.dispatchEvent(new Event('input')); };
                recognition.onerror = () => { voiceSearchBtn.classList.remove('listening'); };
                voiceSearchBtn.addEventListener('click', () => { recognition.start(); });
            } else { voiceSearchBtn.style.display = 'none'; }
        }

        function initSlider() {
            if(!recommendedContainer) return;
            totalCards = recommendedContainer.querySelectorAll('.pick-card').length;
            updateSliderButtons();
        }
        
        function slideNext() {
            if(!topPicksWrapper || !recommendedContainer) return;
            const maxScroll = (totalCards * cardWidth) - topPicksWrapper.offsetWidth;
            if (Math.abs(sliderPosition) < maxScroll) {
                sliderPosition -= cardWidth;
                if(typeof gsap !== 'undefined') gsap.to(recommendedContainer, { x: sliderPosition, duration: 0.5, ease: "power2.out" });
                else recommendedContainer.style.transform = `translateX(${sliderPosition}px)`;
            }
            updateSliderButtons();
        }
        
        function slidePrev() {
            if(!recommendedContainer) return;
            if (sliderPosition < 0) {
                sliderPosition += cardWidth;
                if(typeof gsap !== 'undefined') gsap.to(recommendedContainer, { x: sliderPosition, duration: 0.5, ease: "power2.out" });
                else recommendedContainer.style.transform = `translateX(${sliderPosition}px)`;
            }
            updateSliderButtons();
        }
        
        function updateSliderButtons() {
            if(!topPicksWrapper || !prevBtn || !nextBtn) return;
            const maxScroll = (totalCards * cardWidth) - topPicksWrapper.offsetWidth;
            prevBtn.style.opacity = sliderPosition >= 0 ? 0 : 1;
            nextBtn.style.opacity = Math.abs(sliderPosition) >= maxScroll - 10 ? 0 : 1;
        }

        function initSectionAnimations() {
            if(typeof gsap !== 'undefined') {
                gsap.to(".fade-up", { opacity: 1, y: 0, duration: 1, stagger: 0.1, ease: "power2.out" });
            } else {
                document.querySelectorAll('.fade-up').forEach(el => { el.style.opacity = 1; el.style.transform = 'translateY(0)'; });
            }
        }
    </script>
@endpush




