<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Menu | Green Leaf Kitchen</title>
    
    <!-- Fonts & CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'premium': '#333333', 'muted': '#64748b', 'brand': '#14B8A6',
                        'brand-light': '#CCFBF1', 'brand-dark': '#0D9488',
                    },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'head': ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    
    <style>
        body { background-color: #FFFFFF; font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        ::-webkit-scrollbar { width: 0px; background: transparent; }
        .fade-up { opacity: 0; transform: translateY(20px); }
        .slider-container { position: relative; overflow: hidden; }
        .slider-track { display: flex; }

        /* ✅ MENU LIST CARD: Compact & Clean */
        .menu-item-card {
            background-color: #FFFFFF; 
            padding: 12px; /* Reduced padding */
            margin-bottom: 12px; 
            border-radius: 16px;
            border: 1px solid #F1F5F9;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .menu-item-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.06); transform: translateY(-2px); }
        
        /* ✅ IMAGE: Proper Rounded Corners */
        .img-zoom-container { 
            overflow: hidden; 
            border-radius: 12px; /* Rounded corners for image */
            background-color: #f3f4f6; 
            flex-shrink: 0; /* Prevent shrinking */
        }
        .img-zoom-container img { 
            transition: transform 0.8s ease; 
            object-fit: cover; /* Fill the box nicely */
            width: 100%;
            height: 100%;
        }
        .menu-item-card:hover .img-zoom-container img { transform: scale(1.08); }

        .filter-btn { display: flex; align-items: center; gap: 6px; }
        .filter-btn.active { background-color: #14B8A6; color: white; border-color: #14B8A6; box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3); }

        .page-btn { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; border: 1px solid #E5E7EB; transition: all 0.2s; background-color: white; }
        .page-btn.active { background-color: #14B8A6; color: white; border-color: #14B8A6; }
        
        .slider-btn { width: 36px; height: 36px; background: #14B8A6; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(20, 184, 166, 0.3); position: absolute; top: 50%; transform: translateY(-50%); z-index: 20; border: none; color: white; }
        .slider-btn.left { left: 8px; }
        .slider-btn.right { right: 8px; }

        .serial-badge { width: 24px; height: 24px; background-color: #F0FDFA; color: #0D9488; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }

        #searchOverlay { position: fixed; top: 56px; left: 0; right: 0; z-index: 40; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(241, 245, 249, 0.5); }

        /* ✅ SPECIAL CARD: Full width image overlay */
        .special-card { position: relative; border-radius: 20px; overflow: hidden; height: 180px; width: 100%; box-shadow: 0 10px 20px rgba(0,0,0,0.08); cursor: pointer; }
        .special-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 3s ease; }
        .special-card:hover img { transform: scale(1.1); }
        .special-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.2)); display: flex; flex-direction: column; justify-content: center; padding: 24px; }
        
        /* ✅ TOP SELLING CARD: Proper structure */
        .top-selling-card { 
            background: white; 
            border-radius: 16px; 
            border: 1px solid #F1F5F9; 
            overflow: hidden; 
            transition: 0.3s; 
        }
        .top-selling-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0,0,0,0.1); }

        .voice-btn { transition: all 0.3s; }
        .voice-btn.listening { color: #EF4444; animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }
        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            100% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        }
    </style>
</head>
<body class="text-premium pb-20">

    <!-- HEADER -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-3xl mx-auto px-5 h-14 flex items-center justify-between">
            <a href="#" class="font-head text-xl font-bold tracking-tight text-brand">Green Leaf 🥗</a>
            <button id="searchBtn" class="text-muted hover:text-brand transition-colors p-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </button>
        </div>
    </header>

    <!-- SEARCH OVERLAY -->
    <div id="searchOverlay" class="hidden">
        <div class="max-w-3xl mx-auto px-5 py-3">
            <div class="flex items-center gap-3 bg-white border border-gray-200 rounded-2xl px-4 py-3 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" id="searchInput" placeholder="Search food..." class="w-full bg-transparent outline-none text-sm text-premium font-medium">
                
                <!-- VOICE SEARCH BUTTON -->
                <button id="voiceSearchBtn" class="voice-btn p-2 rounded-full hover:bg-gray-100 text-muted hover:text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                    </svg>
                </button>

                <button id="closeSearchBtn" class="text-xs text-brand font-bold px-3 py-1 hover:bg-brand/10 rounded-full">Close</button>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="max-w-3xl mx-auto px-5 pt-20">
        @yield('content')
    </main>

    <footer class="text-center py-4 text-xs text-muted border-t border-gray-100 bg-white">
        <div class="max-w-3xl mx-auto px-5"><span>© 2026 Green Leaf Kitchen</span></div>
    </footer>

    @stack('scripts')
</body>
</html>