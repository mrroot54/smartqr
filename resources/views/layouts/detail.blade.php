@php
    // ✅ AJAX SPEED TRICK: Agar request AJAX hai, toh poora CSS/JS/Config bhejo warna black screen aayega
    if(request()->ajax() || request()->header('x-fetch-request')){
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">';
        echo '<script src="https://cdn.tailwindcss.com"><\/script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"><\/script>';
        
        // ✅ ADDED: Tailwind Config (Colors like primary, accent work karenge)
        echo "<script>tailwind.config={theme:{extend:{colors:{'primary':'#1A1A2E','secondary':'#16213E','accent':'#E94560','accent-light':'#FFE8EC','warm':'#F8F4F0','muted':'#6B7280','success':'#059669','warning':'#D97706','danger':'#DC2626','card':'#FFFFFF','border':'#E5E7EB'},fontFamily:{'sans':['DM Sans','sans-serif'],'display':['Playfair Display','serif']}}}<\/script>";
        
        // ✅ ADDED: Required Custom CSS
        echo '<style>
            ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 10px; }
            .veg-indicator { width: 18px; height: 18px; border: 2px solid currentColor; border-radius: 3px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
            .veg-indicator::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
            .tag { display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border-radius: 16px; font-size: 11px; font-weight: 600; transition: transform 0.2s ease; }
            .fade-up { opacity: 0; transform: translateY(30px); }
            .hero-image { width: 100%; height: 280px; object-fit: cover; object-position: center; background-color: #e5e7eb; transition: opacity 0.3s ease; }
            @media (min-width: 400px) { .hero-image { height: 320px; } }
            .content-wrapper { background: white; border-radius: 28px 28px 0 0; margin-top: -40px; position: relative; z-index: 10; padding-bottom: 20px; }
            .status-card { border-radius: 16px; padding: 16px; margin-bottom: 12px; border: 1px solid; transition: all 0.3s ease; background: #F9FAFB; }
            .status-available { background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%); border-color: #A7F3D0; }
            .status-few-left { background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border-color: #FCD34D; }
            .status-out-of-stock { background: linear-gradient(135deg, #FEF2F2 0%, #FECACA 100%); border-color: #FCA5A5; animation: shakeAndPulse 2s infinite; }
            .info-card-neutral { background: #FFFFFF; border-color: #E5E7EB; }
            @keyframes shakeAndPulse { 0% { transform: translateX(0); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); } 20%, 80% { transform: translateX(2px); } 40%, 60% { transform: translateX(-2px); } 100% { transform: translateX(0); box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); } }
            .status-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
            .status-available .status-icon { background: #059669; } .status-few-left .status-icon { background: #D97706; } .status-out-of-stock .status-icon { background: #DC2626; }
            .pulse-dot { width: 8px; height: 8px; border-radius: 50%; animation: pulse 1.5s ease-in-out infinite; }
            @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(1.2); } }
            .countdown-timer { font-weight: 700; color: #E94560; }
            .bottom-bar { position: fixed; bottom: 0; left: 0; right: 0; background: white; padding: 12px 14px; padding-bottom: max(12px, env(safe-area-inset-bottom)); box-shadow: 0 -4px 20px rgba(0,0,0,0.08); z-index: 40; }
            .bottom-bar-inner { display: flex; align-items: center; gap: 10px; max-width: 500px; margin: 0 auto; }
            .qty-control { display: flex; align-items: center; gap: 12px; background: #F3F4F6; border-radius: 12px; padding: 6px 8px; }
            .qty-btn { width: 34px; height: 34px; min-width: 34px; border-radius: 10px; background: white; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 18px; font-weight: 600; color: #1A1A2E; transition: all 0.2s ease; }
            .qty-btn:hover { background: #E94560; color: white; border-color: #E94560; }
            .qty-display { font-size: 16px; font-weight: 700; color: #1A1A2E; min-width: 24px; text-align: center; }
            .add-cart-btn { flex: 1; min-width: 0; background: linear-gradient(135deg, #E94560 0%, #C73E54 100%); color: white; border: none; border-radius: 14px; padding: 14px 16px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 24px rgba(233, 69, 96, 0.35); display: flex; align-items: center; justify-content: center; gap: 8px; }
            .add-cart-btn:disabled { background: #9CA3AF; cursor: not-allowed; box-shadow: none; }
            .cart-btn-content { display: flex; align-items: center; justify-content: space-between; width: 100%; }
            .cart-btn-left { display: flex; align-items: center; gap: 8px; }
            .cart-btn-price { font-size: 15px; font-weight: 700; }
            .ingredient-item { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #F3F4F6; }
            .ingredient-item:last-child { border-bottom: none; }
            .review-card { background: #FAFAFA; border-radius: 14px; padding: 14px; margin-bottom: 10px; border: 1px solid #F3F4F6; }
            .feedback-section { background: linear-gradient(135deg, #F8F4F0 0%, #FFFFFF 100%); border-radius: 20px; padding: 20px; border: 1px solid #E5E7EB; }
            .star-rating { display: flex; gap: 8px; flex-direction: row-reverse; justify-content: flex-end; }
            .star-rating input { display: none; }
            .star-rating label { cursor: pointer; font-size: 28px; color: #D1D5DB; transition: all 0.2s ease; }
            .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #FBBF24; transform: scale(1.1); }
            .form-input { width: 100%; padding: 14px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; font-family: "DM Sans", sans-serif; transition: all 0.3s ease; background: white; }
            .form-input:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1); }
            .form-textarea { min-height: 100px; resize: vertical; }
            .submit-btn { width: 100%; padding: 14px 24px; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(5, 150, 105, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px; }
            .toast { position: fixed; bottom: 110px; left: 50%; transform: translateX(-50%); background: #1A1A2E; color: white; padding: 12px 20px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.2); opacity: 0; pointer-events: none; z-index: 200; font-size: 13px; font-weight: 500; max-width: 90%; text-align: center; }
            .back-btn { position: fixed; top: 14px; left: 14px; z-index: 50; width: 40px; height: 40px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); cursor: pointer; transition: all 0.2s ease; border: none; }
            .cart-btn { position: fixed; top: 14px; right: 14px; z-index: 50; width: 44px; height: 44px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); cursor: pointer; transition: all 0.2s ease; border: none; }
            .cart-badge { position: absolute; top: -4px; right: -4px; width: 20px; height: 20px; background: #E94560; color: white; font-size: 11px; font-weight: 700; border-radius: 50%; display: flex; align-items: center; justify-content: center; opacity: 0; transform: scale(0); transition: all 0.3s ease; }
            .cart-badge.show { opacity: 1; transform: scale(1); }
        <\/style>';

        // ✅ ADDED: Wrapper div for background so parent menu page body is not affected
        echo '<div style="background: linear-gradient(180deg, #F8F4F0 0%, #FFFFFF 100%); min-height: 100vh; padding-bottom: 100px; overflow-x: hidden; font-family: DM Sans, sans-serif;">';
        echo $__env->yieldContent('content');
        echo '</div>';
        
        // ✅ ADDED: Toast Container (JS isko dhundhta hai)
        echo '<div id="toast" class="toast"><span id="toastMessage"></span></div>';

        echo $__env->yieldContent('scripts');
        exit;
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Food Details | Green Leaf Kitchen')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'primary': '#1A1A2E', 'secondary': '#16213E', 'accent': '#E94560', 'accent-light': '#FFE8EC', 'warm': '#F8F4F0', 'muted': '#6B7280', 'success': '#059669', 'warning': '#D97706', 'danger': '#DC2626', 'card': '#FFFFFF', 'border': '#E5E7EB' },
                    fontFamily: { 'sans': ['DM Sans', 'sans-serif'], 'display': ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: linear-gradient(180deg, #F8F4F0 0%, #FFFFFF 100%); min-height: 100vh; -webkit-font-smoothing: antialiased; overflow-x: hidden; padding-bottom: 100px; }
        ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 10px; }
        
        /* Detail Page Specific CSS */
        .veg-indicator { width: 18px; height: 18px; border: 2px solid currentColor; border-radius: 3px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .veg-indicator::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
        .tag { display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border-radius: 16px; font-size: 11px; font-weight: 600; transition: transform 0.2s ease; }
        .fade-up { opacity: 0; transform: translateY(30px); }
        .hero-image { width: 100%; height: 280px; object-fit: cover; object-position: center; background-color: #e5e7eb; transition: opacity 0.3s ease; }
        @media (min-width: 400px) { .hero-image { height: 320px; } }
        .content-wrapper { background: white; border-radius: 28px 28px 0 0; margin-top: -40px; position: relative; z-index: 10; padding-bottom: 20px; }
        
        .status-card { border-radius: 16px; padding: 16px; margin-bottom: 12px; border: 1px solid; transition: all 0.3s ease; background: #F9FAFB; }
        .status-available { background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%); border-color: #A7F3D0; }
        .status-few-left { background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border-color: #FCD34D; }
        .status-out-of-stock { background: linear-gradient(135deg, #FEF2F2 0%, #FECACA 100%); border-color: #FCA5A5; animation: shakeAndPulse 2s infinite; }
        .info-card-neutral { background: #FFFFFF; border-color: #E5E7EB; }
        @keyframes shakeAndPulse { 0% { transform: translateX(0); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); } 20%, 80% { transform: translateX(2px); } 40%, 60% { transform: translateX(-2px); } 100% { transform: translateX(0); box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); } }
        .status-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .status-available .status-icon { background: #059669; } .status-few-left .status-icon { background: #D97706; } .status-out-of-stock .status-icon { background: #DC2626; }
        .pulse-dot { width: 8px; height: 8px; border-radius: 50%; animation: pulse 1.5s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(1.2); } }
        .countdown-timer { font-weight: 700; color: #E94560; }
        
        .bottom-bar { position: fixed; bottom: 0; left: 0; right: 0; background: white; padding: 12px 14px; padding-bottom: max(12px, env(safe-area-inset-bottom)); box-shadow: 0 -4px 20px rgba(0,0,0,0.08); z-index: 40; }
        .bottom-bar-inner { display: flex; align-items: center; gap: 10px; max-width: 500px; margin: 0 auto; }
        .qty-control { display: flex; align-items: center; gap: 12px; background: #F3F4F6; border-radius: 12px; padding: 6px 8px; }
        .qty-btn { width: 34px; height: 34px; min-width: 34px; border-radius: 10px; background: white; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 18px; font-weight: 600; color: #1A1A2E; transition: all 0.2s ease; }
        .qty-btn:hover { background: #E94560; color: white; border-color: #E94560; }
        .qty-display { font-size: 16px; font-weight: 700; color: #1A1A2E; min-width: 24px; text-align: center; }
        .add-cart-btn { flex: 1; min-width: 0; background: linear-gradient(135deg, #E94560 0%, #C73E54 100%); color: white; border: none; border-radius: 14px; padding: 14px 16px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 24px rgba(233, 69, 96, 0.35); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .add-cart-btn:disabled { background: #9CA3AF; cursor: not-allowed; box-shadow: none; }
        .cart-btn-content { display: flex; align-items: center; justify-content: space-between; width: 100%; }
        .cart-btn-left { display: flex; align-items: center; gap: 8px; }
        .cart-btn-price { font-size: 15px; font-weight: 700; }
        
        .ingredient-item { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #F3F4F6; }
        .ingredient-item:last-child { border-bottom: none; }
        .review-card { background: #FAFAFA; border-radius: 14px; padding: 14px; margin-bottom: 10px; border: 1px solid #F3F4F6; }
        .feedback-section { background: linear-gradient(135deg, #F8F4F0 0%, #FFFFFF 100%); border-radius: 20px; padding: 20px; border: 1px solid #E5E7EB; }
        .star-rating { display: flex; gap: 8px; flex-direction: row-reverse; justify-content: flex-end; }
        .star-rating input { display: none; }
        .star-rating label { cursor: pointer; font-size: 28px; color: #D1D5DB; transition: all 0.2s ease; }
        .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #FBBF24; transform: scale(1.1); }
        .form-input { width: 100%; padding: 14px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; font-family: 'DM Sans', sans-serif; transition: all 0.3s ease; background: white; }
        .form-input:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1); }
        .form-textarea { min-height: 100px; resize: vertical; }
        .submit-btn { width: 100%; padding: 14px 24px; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(5, 150, 105, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .toast { position: fixed; bottom: 110px; left: 50%; transform: translateX(-50%); background: #1A1A2E; color: white; padding: 12px 20px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.2); opacity: 0; pointer-events: none; z-index: 200; font-size: 13px; font-weight: 500; max-width: 90%; text-align: center; }
        .back-btn { position: fixed; top: 14px; left: 14px; z-index: 50; width: 40px; height: 40px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); cursor: pointer; transition: all 0.2s ease; border: none; }
        .cart-btn { position: fixed; top: 14px; right: 14px; z-index: 50; width: 44px; height: 44px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); cursor: pointer; transition: all 0.2s ease; border: none; }
        .cart-badge { position: absolute; top: -4px; right: -4px; width: 20px; height: 20px; background: #E94560; color: white; font-size: 11px; font-weight: 700; border-radius: 50%; display: flex; align-items: center; justify-content: center; opacity: 0; transform: scale(0); transition: all 0.3s ease; }
        .cart-badge.show { opacity: 1; transform: scale(1); }
    </style>
</head>
<body>
    <div id="app-content">
        @yield('content')
    </div>

    <div id="toast" class="toast"><span id="toastMessage"></span></div>

    <script>
        // ✅ FIX: Cart key ko 'greenLeafCart' se 'cart' kar diya (Menu page ke saath sync ke liye)
        function getCart() { const c = localStorage.getItem('cart'); return c ? JSON.parse(c) : []; }
        function saveCart(c) { localStorage.setItem('cart', JSON.stringify(c)); updateCartBadge(); }
        function updateCartBadge() {
            const cart = getCart(); const total = cart.reduce((s, i) => s + i.quantity, 0);
            const b = document.getElementById('cartBadge');
            if(b){ b.textContent = total; if(total > 0) b.classList.add('show'); else b.classList.remove('show'); }
        }
        function showToast(msg) { const t = document.getElementById('toast'); document.getElementById('toastMessage').textContent=msg; gsap.timeline().to(t, {opacity:1,y:-10,duration:.3}).to(t, {opacity:0,y:0,duration:.3,delay:2}); }
        updateCartBadge();
    </script>

    @stack('scripts')
</body>
</html>