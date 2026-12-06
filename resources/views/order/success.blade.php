<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Order Confirmed | Green Leaf Kitchen</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        'primary': '#1A1A2E', 
                        'brand': '#14B8A6',
                        'brand-dark': '#0D9488'
                    },
                    fontFamily: { 
                        'sans': ['Inter', 'sans-serif'], 
                        'display': ['Playfair Display', 'serif'] 
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Main Container -->
    <div class="flex-grow flex items-center justify-center p-4 py-8">
        
        <div class="max-w-lg w-full space-y-6 opacity-0" id="mainContainer">
            
            <!-- Success Animation Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center p-8 border border-gray-100">
                <div class="w-20 h-20 bg-brand/10 rounded-full flex items-center justify-center mx-auto mb-4 success-icon">
                    <svg class="w-10 h-10 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="font-display text-3xl font-bold text-primary mb-2">Order Confirmed!</h1>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $message }}</p>
            </div>

            <!-- Order Details Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <!-- ✅ UPDATED: Order ID Header Background -->
                <div class="px-6 py-4 flex justify-between items-center" style="background-color: #3FB9A7;">
                    <div>
                        <p class="text-xs text-white/70 uppercase tracking-wider mb-1">Order ID</p>
                        <p class="font-mono text-lg font-bold text-white tracking-widest">{{ $order->order_number }}</p>
                    </div>
                    <!-- ✅ UPDATED: Badge Color for Contrast -->
                    <div class="bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full border border-white/30 backdrop-blur-sm">
                        PAID
                    </div>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-5">
                    
                    <!-- Customer Info -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $order->customer->name }}</p>
                            <p class="text-xs text-gray-500">{{ $order->customer->mobile }}</p>
                        </div>
                    </div>

                    <!-- Meta Info (Table/Type) -->
                    <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl">
                        <div>
                            <p class="text-[10px] uppercase text-gray-400 font-semibold tracking-wider mb-1">Order Type</p>
                            <p class="text-sm font-semibold text-primary capitalize">{{ $order->order_type }}</p>
                        </div>
                        @if($order->order_type == 'dine_in')
                        <div>
                            <p class="text-[10px] uppercase text-gray-400 font-semibold tracking-wider mb-1">Table</p>
                            <p class="text-sm font-bold text-brand">{{ $order->table_number }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Items List -->
                    <div>
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Order Items</h3>
                        <div class="space-y-3">
                            @foreach($order->items as $item)
                            <div class="flex justify-between items-center text-sm pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $item->menuItem->name }}</p>
                                    <p class="text-xs text-gray-400">Qty: {{ $item->quantity }}</p>
                                </div>
                                <div class="font-semibold text-gray-700">
                                    ₹{{ number_format($item->total_price) }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="border-t border-dashed border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Taxes (5%)</span>
                            <span>₹{{ number_format($order->tax) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="font-display font-bold text-lg text-primary">Total Paid</span>
                            <span class="font-display font-bold text-xl text-brand">₹{{ number_format($order->total_amount) }}</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 gap-3">
                
                <!-- ✅ UPDATED: Download Bill Button Background -->
                <a href="{{ route('bill.download', $order->id) }}" class="flex items-center justify-center gap-2 text-white font-semibold py-4 rounded-xl shadow-lg hover:opacity-90 transition transform hover:-translate-y-1" style="background-color: #3FB9A7;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download Bill (PDF)
                </a>
                
                <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 bg-white text-gray-700 border border-gray-200 font-semibold py-4 rounded-xl hover:bg-gray-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Order Again
                </a>
            </div>

        </div>
    </div>

    <!-- GSAP Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.to("#mainContainer", {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: "power3.out",
                startAt: { y: 20 }
            });

            // Icon Bounce
            gsap.from(".success-icon", {
                scale: 0,
                duration: 0.6,
                ease: "back.out(1.7)",
                delay: 0.3
            });
        });
    </script>
</body>
</html>