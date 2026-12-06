<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your Cart | Green Leaf Kitchen</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'primary': '#1A1A2E', 'secondary': '#16213E', 'accent': '#E94560', 'accent-light': '#FFE8EC', 'warm': '#F8F4F0', 'muted': '#6B7280', 'success': '#059669', 'warning': '#D97706', 'danger': '#DC2626', 'brand': '#14B8A6' },
                    fontFamily: { 'sans': ['DM Sans', 'sans-serif'], 'display': ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'DM Sans', sans-serif; background: linear-gradient(180deg, #F8F4F0 0%, #FFFFFF 100%); min-height: 100vh; }
        .cart-item-card { background: white; border-radius: 16px; padding: 16px; margin-bottom: 12px; border: 1px solid #F1F5F9; transition: all 0.3s ease; }
        .cart-item-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.06); }
        .img-zoom-container { overflow: hidden; border-radius: 12px; background-color: #f3f4f6; }
        .img-zoom-container img { transition: transform 0.8s ease; object-fit: cover; width: 100%; height: 100%; }
        
        .qty-control { display: flex; align-items: center; gap: 12px; background: #F3F4F6; border-radius: 10px; padding: 4px 6px; }
        .qty-btn { width: 32px; height: 32px; border-radius: 8px; background: white; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 18px; font-weight: 600; color: #1A1A2E; transition: all 0.2s ease; }
        .qty-btn:hover { background: #E94560; color: white; border-color: #E94560; }
        
        .bottom-bar { position: fixed; bottom: 0; left: 0; right: 0; background: white; padding: 12px 16px; padding-bottom: max(12px, env(safe-area-inset-bottom)); box-shadow: 0 -4px 20px rgba(0,0,0,0.08); z-index: 40; }
        .add-cart-btn { flex: 1; background: linear-gradient(135deg, #E94560 0%, #C73E54 100%); color: white; border: none; border-radius: 14px; padding: 16px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 24px rgba(233, 69, 96, 0.35); }
        
        .empty-cart-icon { font-size: 80px; opacity: 0.5; }
    </style>
</head>
<body class="text-primary pb-24">

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-3xl mx-auto px-5 h-14 flex items-center gap-4">
            <button onclick="history.back()" class="text-muted hover:text-primary transition-colors p-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <h1 class="font-display text-lg font-bold text-primary">Your Cart</h1>
            <div class="ml-auto bg-accent-light text-accent text-xs font-bold px-3 py-1 rounded-full">
                <span id="headerItemCount">0</span> Items
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto px-5 pt-20">
        
        <!-- Empty State -->
        <div id="emptyState" class="hidden flex flex-col items-center justify-center py-24 text-center">
            <div class="empty-cart-icon mb-6">🛒</div>
            <h3 class="font-display text-xl font-bold text-primary mb-2">Your cart is empty</h3>
            <p class="text-sm text-muted mb-6">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('home') }}" class="add-cart-btn inline-block text-center" style="box-shadow: none; width: auto; padding: 12px 32px;">
                Browse Menu
            </a>
        </div>

        <!-- Cart Items List -->
        <div id="cartItemsList"></div>

        <!-- ✅ NEW: Bill Details Section -->
        <div id="billDetails" class="hidden mt-6 mb-6 bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="bg-warm px-5 py-3 border-b border-gray-100">
                <h3 class="text-sm font-bold text-primary">Bill Details</h3>
            </div>
            <div class="p-5 space-y-3">
                <!-- Food Price -->
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Food Price</span>
                    <span class="text-sm font-semibold text-primary">₹<span id="foodPrice">0</span></span>
                </div>
                
                <!-- Taxes -->
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Taxes (5%)</span>
                    <span class="text-sm font-semibold text-primary">+ ₹<span id="taxesPrice">0</span></span>
                </div>
                
                <!-- Delivery Fee -->
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Delivery Fee</span>
                    <span class="text-sm font-semibold text-success">FREE</span>
                </div>

                <!-- Divider -->
                <div class="border-t border-dashed border-gray-200 pt-3 mt-4"></div>

                <!-- Grand Total -->
                <div class="flex items-center justify-between">
                    <span class="text-base font-bold text-primary">Grand Total</span>
                    <span class="text-lg font-bold text-accent">₹<span id="grandTotal">0</span></span>
                </div>
            </div>
        </div>

    </main>

    <!-- Bottom Bar -->
    <div id="bottomBar" class="bottom-bar hidden">
        <div class="max-w-3xl mx-auto flex items-center justify-between gap-4">
            <div>
                <p class="text-xs text-muted">Grand Total</p>
                <p class="text-xl font-bold text-accent">₹<span id="totalPriceBottom">0</span></p>
            </div>
            
            <!-- ✅ UPDATED: Checkout Link Button -->
            <a href="{{ route('checkout') }}" class="add-cart-btn flex items-center justify-center text-center" style="max-width: 200px; text-decoration: none;">
                Proceed to Checkout
            </a>
        </div>
    </div>

    <!-- Simple Toast -->
    <div id="toast" style="position: fixed; bottom: 110px; left: 50%; transform: translateX(-50%); background: #1A1A2E; color: white; padding: 12px 20px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.2); opacity: 0; pointer-events: none; z-index: 200; font-size: 13px; font-weight: 500; max-width: 90%; text-align: center; transition: opacity 0.3s;">Toast Message</div>

    <script>
        // 1. Get Cart from LocalStorage
        function getCart() {
            try { return JSON.parse(localStorage.getItem('cart')) || []; } catch(e) { return []; }
        }

        // 2. Render Cart
        function renderCart() {
            const cart = getCart();
            const list = document.getElementById('cartItemsList');
            const emptyState = document.getElementById('emptyState');
            const bottomBar = document.getElementById('bottomBar');
            const billDetails = document.getElementById('billDetails');
            const headerCount = document.getElementById('headerItemCount');
            
            list.innerHTML = '';
            
            if (cart.length === 0) {
                emptyState.classList.remove('hidden');
                bottomBar.classList.add('hidden');
                billDetails.classList.add('hidden');
                headerCount.textContent = '0';
                return;
            }

            emptyState.classList.add('hidden');
            bottomBar.classList.remove('hidden');
            billDetails.classList.remove('hidden');
            headerCount.textContent = cart.length;

            let foodTotal = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                foodTotal += itemTotal;

                list.innerHTML += `
                    <div class="cart-item-card" id="item-${item.id}">
                        <div class="flex gap-4 items-center">
                            <div class="img-zoom-container w-20 h-20 flex-shrink-0">
                                <img src="${item.image || 'https://via.placeholder.com/150'}" alt="${item.name}">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-semibold text-primary truncate">${item.name}</h3>
                                <p class="text-sm font-bold text-accent mt-1">₹${item.price}</p>
                            </div>
                            <button onclick="removeItem(${item.id})" class="text-gray-400 hover:text-danger transition-colors p-1 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                        <div class="flex items-center justify-between mt-3 border-t border-gray-100 pt-3">
                            <div class="qty-control">
                                <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                                <span class="text-sm font-bold text-primary w-6 text-center">${item.quantity}</span>
                                <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <p class="text-sm font-bold text-primary">₹${itemTotal}</p>
                        </div>
                    </div>
                `;
            });

            // ✅ Calculate Taxes and Grand Total
            const taxes = Math.round(foodTotal * 0.05); // 5% Tax
            const grandTotal = foodTotal + taxes;

            document.getElementById('foodPrice').textContent = foodTotal;
            document.getElementById('taxesPrice').textContent = taxes;
            document.getElementById('grandTotal').textContent = grandTotal;
            document.getElementById('totalPriceBottom').textContent = grandTotal;
        }

        // 3. Update Quantity
        function updateQty(id, change) {
            let cart = getCart();
            const index = cart.findIndex(i => i.id === id);
            
            if (index > -1) {
                cart[index].quantity += change;
                if (cart[index].quantity <= 0) {
                    cart.splice(index, 1); // Remove if quantity is 0
                } else {
                    localStorage.setItem('cart', JSON.stringify(cart));
                }
                renderCart();
            }
        }

        // 4. Remove Item
        function removeItem(id) {
            let cart = getCart().filter(i => i.id !== id);
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // GSAP Animation before removing
            const el = document.getElementById(`item-${id}`);
            if(el) {
                gsap.to(el, {
                    x: 300, opacity: 0, height: 0, padding: 0, marginBottom: 0, duration: 0.3,
                    onComplete: () => renderCart()
                });
            } else {
                renderCart();
            }
        }

        // 5. Toast
        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.style.opacity = '1';
            setTimeout(() => { t.style.opacity = '0'; }, 2500);
        }

        // 6. Init on Load
        document.addEventListener('DOMContentLoaded', () => {
            renderCart();
        });
    </script>
</body>
</html>