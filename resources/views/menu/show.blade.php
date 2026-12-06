@extends('layouts.detail')

@section('content')
    <!-- Back Button -->
    <button class="back-btn" onclick="goBack()">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <!-- Cart Icon -->
    <button class="cart-btn" onclick="window.location.href='{{ route('cart.view') }}'">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span id="cartBadge" class="cart-badge">0</span>
    </button>

    <!-- Hero Image -->
    <header class="relative">
        <img id="heroImage" src="{{ $imageUrl }}" alt="{{ $item->name }}" class="hero-image">
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-transparent"></div>
    </header>

    <!-- Main Content -->
    <main class="content-wrapper px-4 pt-6">
        
        <!-- Title, Price & Veg -->
        <section class="mb-5 fade-up">
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="veg-indicator {{ $item->is_veg ? 'text-green-600' : 'text-red-600' }}" title="{{ $item->is_veg ? 'Vegetarian' : 'Non-Vegetarian' }}"></div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-accent bg-accent-light px-2 py-1 rounded-full">
                            {{ $item->category->name ?? 'Food' }}
                        </span>
                    </div>
                    <h1 class="font-display text-xl md:text-2xl font-bold text-primary leading-tight">{{ $item->name }}</h1>
                </div>
                <div class="text-right flex-shrink-0">
                    @if($item->original_price && $item->original_price > 0)
                        <span class="text-xs text-muted line-through opacity-60 block">₹{{ number_format($item->original_price) }}</span>
                    @endif
                    <div class="text-xl font-bold text-accent">₹{{ number_format($item->price) }}</div>
                </div>
            </div>
        </section>

        <!-- Tags -->
        <section class="flex flex-wrap gap-2 mb-5 fade-up">
            <span class="tag bg-yellow-50 text-yellow-700">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                {{ $avgRating }}
            </span>
            @if($item->is_special)
            <span class="tag bg-blue-50 text-blue-600">⚡ Special</span>
            @endif
            @if($item->is_recommended)
            <span class="tag bg-red-50 text-red-600">🔥 Recommended</span>
            @endif
            @if($item->is_top_selling)
            <span class="tag bg-purple-50 text-purple-700">⭐ Top Selling</span>
            @endif
        </section>

        <!-- Description -->
        <p class="text-sm text-muted leading-relaxed mb-5 fade-up">{{ $item->description }}</p>
        
        <!-- Availability Card -->
        <div id="availabilitySection" class="mb-3 fade-up"></div>

        <!-- Prep Time -->
        <div class="status-card info-card-neutral mb-5 fade-up">
            <div class="flex items-center gap-4">
                <div class="status-icon bg-accent/10">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1">
                    <div class="text-base font-bold text-primary mb-1">Preparation Time</div>
                    <p class="text-xs text-muted">Ready in <span id="prepTime" class="countdown-timer">--:--</span> mins.</p>
                </div>
            </div>
        </div>

        <!-- Ingredients -->
        @if(count($ingredients) > 0)
        <div class="mb-5 fade-up">
            <h3 class="text-xs font-semibold text-primary mb-3 uppercase tracking-wider">Ingredients</h3>
            <div class="bg-gray-50 rounded-2xl p-4">
                @foreach($ingredients as $ing)
                <div class="ingredient-item">
                    <span class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-lg flex-shrink-0">{{ $ing['icon'] ?? '🍽️' }}</span>
                    <span class="text-sm text-primary font-medium">{{ $ing['name'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Reviews Section -->
        <div class="mb-6 fade-up">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-semibold text-primary uppercase tracking-wider">Customer Reviews</h3>
                <div class="flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded-full">
                    <svg class="w-3 h-3 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span class="text-xs font-bold text-yellow-700">{{ $avgRating }}</span>
                    <span class="text-[10px] text-yellow-600">/5</span>
                </div>
            </div>

            <div id="reviewsList">
                @if(count($reviews) > 0)
                    @php $colors = ['from-accent to-pink-400', 'from-blue-400 to-indigo-500', 'from-green-400 to-emerald-500', 'from-yellow-400 to-orange-500']; @endphp
                    @foreach($reviews as $index => $review)
                    <div class="review-card">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $colors[$index % 4] }} flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($review->customer_name, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-primary">{{ $review->customer_name }}</h4>
                                <div class="flex items-center gap-1">
                                    <span class="text-yellow-500 text-[10px]">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                    <span class="text-[10px] text-muted">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-muted">{{ $review->comment }}</p>
                    </div>
                    @endforeach
                @else
                    <p class="text-sm text-muted text-center py-4 bg-gray-50 rounded-xl">No reviews yet. Be the first to review!</p>
                @endif
            </div>

            <!-- ✅ Load More Button -->
            <div id="loadMoreBtnWrapper" class="text-center mt-4" style="display: none;">
                <button onclick="loadMoreReviews()" id="loadMoreBtn" class="text-sm font-semibold text-accent bg-accent-light px-6 py-2.5 rounded-full hover:bg-accent hover:text-white transition-all shadow-sm">
                    View All Reviews
                </button>
            </div>
        </div>

        <!-- Feedback Form -->
        <div class="mb-6 fade-up">
            <div class="feedback-section">
                <div class="text-center mb-4">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 mb-2">
                        <svg class="w-6 h-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-primary">Share Your Feedback</h3>
                    <p class="text-xs text-muted">Help us improve your experience</p>
                </div>
                <form id="feedbackForm" onsubmit="submitFeedback(event)">
                    @csrf
                    <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                    <div class="mb-4">
                        <label class="text-xs font-medium text-primary mb-2 block">Your Rating</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5"><label for="star5" title="5 stars">★</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="4 stars">★</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="3 stars">★</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="2 stars">★</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="1 star">★</label>
                        </div>
                    </div>
                    <div class="mb-3"><input type="text" name="customer_name" class="form-input" placeholder="Your Name" required></div>
                    <div class="mb-4"><textarea name="comment" class="form-input form-textarea" placeholder="Share your experience..." required></textarea></div>
                    <button type="submit" id="submitFeedbackBtn" class="submit-btn">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Submit Feedback
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- ✅ Share Popup Overlay -->
    <div id="sharePopupOverlay" class="fixed inset-0 bg-black/40 z-[60] hidden flex items-end justify-center" onclick="toggleSharePopup()">
        <div class="bg-white w-full max-w-md rounded-t-3xl p-6 pb-8" onclick="event.stopPropagation()">
            <div class="w-10 h-1 bg-gray-300 rounded-full mx-auto mb-5"></div>
            <h3 class="text-lg font-bold text-primary mb-6 text-center">Share this item</h3>
            
            <div class="flex flex-col gap-3">
                <!-- WhatsApp -->
                <a id="whatsappShareBtn" href="#" target="_blank" class="flex items-center gap-4 p-4 rounded-2xl bg-green-50 hover:bg-green-100 transition-colors group">
                    <div class="w-11 h-11 bg-green-500 rounded-full flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-gray-800">WhatsApp</div>
                        <div class="text-xs text-gray-500">Share with friends</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-green-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <!-- Copy Link -->
                <button onclick="copyToClipboard()" class="flex items-center gap-4 p-4 rounded-2xl bg-blue-50 hover:bg-blue-100 transition-colors group w-full text-left">
                    <div class="w-11 h-11 bg-blue-500 rounded-full flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-gray-800" id="copyLinkText">Copy Link</div>
                        <div class="text-xs text-gray-500">Copy to clipboard</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ✅ Bottom Bar -->
    <div class="bottom-bar">
        <div class="bottom-bar-inner">
            <!-- Share Button -->
            <button onclick="toggleSharePopup()" class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200 flex-shrink-0">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            </button>

            <!-- Qty Control -->
            <div class="qty-control">
                <button class="qty-btn" onclick="decreaseQty()">−</button>
                <span id="qtyDisplay" class="qty-display">1</span>
                <button class="qty-btn" onclick="increaseQty()">+</button>
            </div>

            <!-- Add to Cart Button -->
            <button id="addToCartBtn" class="add-cart-btn" onclick="addToCart()">
                <div class="cart-btn-content">
                    <div class="cart-btn-left">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span id="cartBtnText">Add</span>
                    </div>
                    <span id="cartBtnPrice" class="cart-btn-price">₹{{ number_format($item->price) }}</span>
                </div>
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // 1. DATA INJECTION FROM DATABASE
    const itemData = {
        id: {{ $item->id }},
        name: "{{ $item->name }}",
        price: {{ $item->price }},
        availability_status: "{{ $item->availability_status }}",
        stock_quantity: {{ $item->stock_quantity ?? 0 }},
        prep_time: {{ $item->prep_time ?? 10 }},
        image: "{{ $thumbUrl }}"
    };
    let quantity = 1;
    let countdownInterval;

    // ✅ Review Tracking Variables
    let loadedReviewsCount = {{ count($reviews) }};
    let totalReviewsCount = {{ $totalReviews }};
    const reviewColors = ['from-accent to-pink-400', 'from-blue-400 to-indigo-500', 'from-green-400 to-emerald-500', 'from-yellow-400 to-orange-500'];

    // Init
    renderAvailabilityCard(itemData);
    startPrepCountdown(itemData.prep_time, itemData.id);
    updateCartBadge();
    runAnimations();
    updateLoadMoreButton();

    // ---------------------------------------------
    // ✅ REVIEW HTML GENERATOR HELPER
    // ---------------------------------------------
    function generateReviewHTML(review, index) {
        const initials = review.customer_name.substring(0, 2).toUpperCase();
        const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
        return `
            <div class="review-card">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br ${reviewColors[index % 4]} flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                        ${initials}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-primary">${review.customer_name}</h4>
                        <div class="flex items-center gap-1">
                            <span class="text-yellow-500 text-[10px]">${stars}</span>
                            <span class="text-[10px] text-muted">${review.created_at}</span>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-muted">${review.comment}</p>
            </div>`;
    }

    // ---------------------------------------------
    // ✅ REAL AJAX SUBMIT FEEDBACK
    // ---------------------------------------------
    async function submitFeedback(e) {
        e.preventDefault();
        const rating = document.querySelector('input[name="rating"]:checked');
        if (!rating) { showToast('Please select a rating!'); return; }

        const btn = document.getElementById('submitFeedbackBtn');
        const originalBtnHTML = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Submitting...';

        const formData = new FormData(document.getElementById('feedbackForm'));
        formData.append('_token', document.querySelector('input[name="_token"]').value);

        try {
            const res = await fetch('{{ route('customer.review.submit') }}', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const data = await res.json();

            if (data.success) {
                const list = document.getElementById('reviewsList');
                if (list.querySelector('p')) list.innerHTML = '';

                list.insertAdjacentHTML('afterbegin', generateReviewHTML(data.review, loadedReviewsCount));
                
                if(typeof gsap !== 'undefined') {
                    gsap.from(list.firstElementChild, { opacity: 0, y: -20, duration: 0.5, ease: 'power2.out' });
                }

                document.getElementById('feedbackForm').reset();
                loadedReviewsCount++;
                totalReviewsCount++;
                updateLoadMoreButton();
                showToast('Thank you for your feedback! 🎉');
            } else {
                showToast('Failed to submit.');
            }
        } catch (error) {
            showToast('Network error.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalBtnHTML;
        }
    }

    // ---------------------------------------------
    // ✅ LOAD MORE REVIEWS AJAX
    // ---------------------------------------------
    async function loadMoreReviews() {
        const btn = document.getElementById('loadMoreBtn');
        btn.disabled = true;
        btn.textContent = 'Loading...';

        try {
            const res = await fetch('{{ route('customer.review.load-more') }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ menu_item_id: itemData.id, skip: loadedReviewsCount })
            });

            const data = await res.json();

            if (data.success) {
                const list = document.getElementById('reviewsList');
                data.reviews.forEach((review, index) => {
                    list.insertAdjacentHTML('beforeend', generateReviewHTML(review, loadedReviewsCount + index));
                });

                if(typeof gsap !== 'undefined') {
                    const cards = list.querySelectorAll('.review-card');
                    const start = cards.length - data.reviews.length;
                    gsap.fromTo(Array.from(cards).slice(start), 
                        { opacity: 0, y: 20 }, 
                        { opacity: 1, y: 0, stagger: 0.1, duration: 0.4, ease: 'power2.out' }
                    );
                }

                loadedReviewsCount += data.reviews.length;
                updateLoadMoreButton(data.remaining);
            }
        } catch (error) {
            showToast('Failed to load reviews.');
        } finally {
            btn.disabled = false;
        }
    }

    // ---------------------------------------------
    // ✅ LOAD MORE BUTTON VISIBILITY LOGIC
    // ---------------------------------------------
    function updateLoadMoreButton(remaining = null) {
        const wrapper = document.getElementById('loadMoreBtnWrapper');
        const btn = document.getElementById('loadMoreBtn');
        if (!wrapper || !btn) return;

        const left = remaining !== null ? remaining : (totalReviewsCount - loadedReviewsCount);

        if (left > 0) {
            wrapper.style.display = 'block';
            btn.textContent = `View All Reviews (${left} more)`;
        } else {
            wrapper.style.display = 'none';
        }
    }

    // ---------------------------------------------
    // ✅ SHARE POPUP LOGIC
    // ---------------------------------------------
    const pageUrl = window.location.href;
    const shareText = `Hey! Check out this amazing dish: *{{ $item->name }}* at just ₹{{ $item->price }}. Order now! ${pageUrl}`;

    function toggleSharePopup() {
        const popup = document.getElementById('sharePopupOverlay');
        popup.classList.toggle('hidden');
        
        document.getElementById('whatsappShareBtn').href = `https://wa.me/?text=${encodeURIComponent(shareText)}`;
        
        if(typeof gsap !== 'undefined') {
            if (!popup.classList.contains('hidden')) {
                gsap.from(popup.children[0], { y: 100, opacity: 0, duration: 0.3, ease: 'power2.out' });
            }
        }
    }

    function copyToClipboard() {
        navigator.clipboard.writeText(pageUrl).then(() => {
            const txt = document.getElementById('copyLinkText');
            txt.textContent = "Copied!";
            showToast("Link copied to clipboard! 📋");
            setTimeout(() => { txt.textContent = "Copy Link"; }, 2000);
        }).catch(() => {
            const input = document.createElement('input');
            input.value = pageUrl;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showToast("Link copied! 📋");
        });
    }

    // ---------------------------------------------
    // OLD FUNCTIONS (Cart, Availability, Timer etc.)
    // ---------------------------------------------
    function renderAvailabilityCard(item) {
        const section = document.getElementById('availabilitySection');
        const btn = document.getElementById('addToCartBtn');
        const qtyCtrl = document.querySelector('.qty-control');
        let html = '';

        if (item.availability_status === 'available') {
            html = `<div class="status-card status-available"><div class="flex items-center gap-4"><div class="status-icon"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></div><div class="flex-1"><div class="flex items-center gap-2 mb-1"><span class="pulse-dot bg-success"></span><span class="text-base font-bold text-success">Available</span></div><p class="text-xs text-success/80">Ready to order now.</p></div></div></div>`;
            btn.disabled = false; document.getElementById('cartBtnText').textContent = 'Add'; qtyCtrl.style.display = 'flex';
        } 
        else if (item.availability_status === 'few_left') {
            html = `<div class="status-card status-few-left"><div class="flex items-center gap-4"><div class="status-icon"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div><div class="flex-1"><div class="flex items-center gap-2 mb-1"><span class="pulse-dot bg-warning"></span><span class="text-base font-bold text-warning">Hurry up! Few Left</span></div><p class="text-xs text-warning/80">Only <strong>${item.stock_quantity}</strong> items remaining.</p></div></div></div>`;
            btn.disabled = false; document.getElementById('cartBtnText').textContent = 'Add'; qtyCtrl.style.display = 'flex';
        } 
        else if (item.availability_status === 'out_of_stock') {
            html = `<div class="status-card status-out-of-stock"><div class="flex flex-col gap-2"><h3 class="text-xl font-bold text-danger flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-danger animate-pulse"></span>Out of Stock</h3><p class="text-sm text-danger/80">This item is currently unavailable.</p></div></div>`;
            btn.disabled = true; document.getElementById('cartBtnText').textContent = 'Sold Out'; qtyCtrl.style.display = 'none';
        }
        section.innerHTML = html;
    }

    function startPrepCountdown(minutes, itemId) {
        let timeLeft = parseInt(sessionStorage.getItem('prep_time_' + itemId)) || (minutes * 60);
        const display = document.getElementById('prepTime');
        if (countdownInterval) clearInterval(countdownInterval);
        function updateDisplay() {
            const m = Math.floor(timeLeft / 60); const s = timeLeft % 60;
            display.textContent = `${m}:${s < 10 ? '0' : ''}${s}`;
            sessionStorage.setItem('prep_time_' + itemId, timeLeft);
        }
        updateDisplay();
        countdownInterval = setInterval(() => {
            if (timeLeft > 0) { timeLeft--; updateDisplay(); } 
            else { clearInterval(countdownInterval); display.textContent = "Done!"; sessionStorage.removeItem('prep_time_' + itemId); }
        }, 1000);
    }

    function increaseQty() {
        if(itemData.availability_status === 'few_left' && quantity >= itemData.stock_quantity) { showToast(`Only ${itemData.stock_quantity} items left!`); return; }
        quantity++; document.getElementById('qtyDisplay').textContent = quantity; updateCartButtonPrice();
        gsap.fromTo('#qtyDisplay', { scale: 1.3 }, { scale: 1, duration: 0.2, ease: 'back.out(2)' });
    }
    function decreaseQty() {
        if (quantity > 1) { quantity--; document.getElementById('qtyDisplay').textContent = quantity; updateCartButtonPrice(); gsap.fromTo('#qtyDisplay', { scale: 0.7 }, { scale: 1, duration: 0.2, ease: 'back.out(2)' }); }
    }
    function updateCartButtonPrice() { document.getElementById('cartBtnPrice').textContent = '₹' + (itemData.price * quantity); }

    function addToCart() {
        if (itemData.availability_status === 'out_of_stock') return;
        const cart = getCart();
        const index = cart.findIndex(i => i.id === itemData.id);
        if(index > -1) { cart[index].quantity += quantity; } 
        else { cart.push({ id: itemData.id, name: itemData.name, price: itemData.price, image: itemData.image, quantity }); }
        saveCart(cart);
        
        document.getElementById('cartBtnText').textContent = 'Added ✓';
        gsap.fromTo('#addToCartBtn', { scale: 0.95 }, { scale: 1, duration: 0.2, ease: 'elastic.out(1, 0.5)' });
        showToast(`${quantity}x ${itemData.name} added to cart!`);
        
        setTimeout(() => { document.getElementById('cartBtnText').textContent = 'Add'; quantity = 1; document.getElementById('qtyDisplay').textContent = 1; updateCartButtonPrice(); }, 1500);
    }

    function goBack() { window.history.back(); }

    function runAnimations() {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.fromTo('#heroImage', { scale: 1.1, opacity: 0.8 }, { scale: 1, opacity: 1, duration: 1 });
        tl.fromTo('.content-wrapper', { y: 50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, '-=0.5');
        tl.to('.fade-up', { opacity: 1, y: 0, stagger: 0.08, duration: 0.5 }, '-=0.3');
        tl.fromTo('.bottom-bar', { y: 100, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5 }, '-=0.2');
        gsap.fromTo('.back-btn', { scale: 0 }, { scale: 1, duration: 0.5, ease: 'back.out(1.7)', delay: 0.3 });
        gsap.fromTo('.cart-btn', { scale: 0 }, { scale: 1, duration: 0.5, ease: 'back.out(1.7)', delay: 0.4 });
    }
</script>
@endpush