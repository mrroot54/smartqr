<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; -webkit-tap-highlight-color: transparent; } </style>
</head>
<body class="bg-gray-50 min-h-screen pb-24">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-lg mx-auto flex items-center p-4 gap-4">
            <button onclick="history.back()" class="text-gray-600 p-1 hover:bg-gray-100 rounded-full">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <h1 class="text-lg font-bold text-gray-800">Checkout</h1>
        </div>
    </header>

    <main class="max-w-lg mx-auto p-4">
        
        <!-- Error Alert -->
        <div id="statusAlert" class="hidden bg-red-50 text-red-600 p-4 rounded-xl mb-4 text-sm font-medium border border-red-100 flex items-center gap-2">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span id="alertMsg"></span>
        </div>

        <form id="checkoutForm" onsubmit="submitOrder(event)" class="space-y-4">
            @csrf
            <input type="hidden" name="cart" id="cartInput">
            <input type="hidden" name="order_type" id="orderTypeInput">
            <input type="hidden" name="table_number" id="tableInput">

            @if($tableData)
                <!-- ✅ SCENARIO 1: DINING TABLE (QR SCAN) -->
                <!-- UI: Only Show Table Info. Hide Options. -->
                <div class="bg-teal-50 border border-teal-100 p-5 rounded-2xl flex items-center justify-between shadow-sm">
                    <div>
                        <p class="text-xs font-bold text-teal-600 uppercase tracking-wider mb-1">Dining Table</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-bold text-teal-900">#{{ $tableData['number'] }}</span>
                        </div>
                    </div>
                    <!-- Icon -->
                    <div class="bg-teal-100 p-3 rounded-full">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </div>
                </div>

                <!-- Hidden Script to set values -->
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        document.getElementById('tableInput').value = '{{ $tableData['number'] }}';
                        document.getElementById('orderTypeInput').value = 'dine_in';
                    });
                </script>

            @else
                <!-- ✅ SCENARIO 2: NORMAL ENTRY (Show Options) -->
                <!-- UI: Show "How would you like to order?" -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <label class="block text-sm font-bold text-gray-800 mb-3">How would you like to order?</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" onclick="setOrderType('dine_in')" id="btn-dine_in" class="group relative border-2 border-gray-200 p-4 rounded-xl text-center transition-all duration-200 hover:border-teal-500 hover:bg-teal-50">
                            <div class="text-2xl mb-1">🍽️</div>
                            <span class="text-sm font-semibold text-gray-700 group-hover:text-teal-800">Eat Here</span>
                            <!-- Active State Dot (Hidden by default) -->
                            <div class="hidden absolute top-2 right-2 w-3 h-3 bg-teal-500 rounded-full" id="dot-dine_in"></div>
                        </button>
                        
                        <button type="button" onclick="setOrderType('takeaway')" id="btn-takeaway" class="group relative border-2 border-gray-200 p-4 rounded-xl text-center transition-all duration-200 hover:border-teal-500 hover:bg-teal-50">
                            <div class="text-2xl mb-1">🥡</div>
                            <span class="text-sm font-semibold text-gray-700 group-hover:text-teal-800">Take Away</span>
                            <div class="hidden absolute top-2 right-2 w-3 h-3 bg-teal-500 rounded-full" id="dot-takeaway"></div>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Customer Details -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="font-bold text-gray-800 text-lg">Contact Details</h3>
                
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Full Name</label>
                    <input type="text" name="name" placeholder="John Doe" required class="w-full mt-1.5 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 text-gray-900 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition">
                </div>
                
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Mobile Number</label>
                    <input type="tel" name="mobile" placeholder="9876543210" required pattern="[0-9]{10}" class="w-full mt-1.5 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 text-gray-900 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition">
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Special Instructions</label>
                <textarea name="instructions" rows="2" placeholder="E.g. Less spicy, no onions..." class="w-full mt-1.5 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition resize-none"></textarea>
            </div>

            <!-- Total Summary -->
            <div class="flex justify-between items-end px-2 pt-2">
                <span class="text-gray-600 font-medium">Total Payable</span>
                <div class="text-right">
                    <span class="text-xs text-gray-400 block mb-0.5">Incl. Taxes</span>
                    <span class="text-2xl font-bold text-teal-600">₹<span id="finalTotal">0</span></span>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn" class="w-full bg-teal-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-teal-200 hover:bg-teal-700 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                <span>Place Order</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </form>
    </main>

    <script>
        // 1. Init Logic
        document.addEventListener('DOMContentLoaded', () => {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];

            if (cart.length === 0) {
                alert("Your cart is empty!");
                window.location.href = '/';
                return;
            }

            // Calculation
            const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            const tax = Math.round(subtotal * 0.05);
            document.getElementById('finalTotal').innerText = (subtotal + tax).toLocaleString('en-IN');

            // Prepare Cart Data
            document.getElementById('cartInput').value = JSON.stringify(cart);
        });

        // 2. Selection Logic
        function setOrderType(type) {
            document.getElementById('orderTypeInput').value = type;
            
            // UI Reset
            ['dine_in', 'takeaway'].forEach(t => {
                const btn = document.getElementById('btn-' + t);
                const dot = document.getElementById('dot-' + t);
                
                // Remove Active Styles
                btn.classList.remove('border-teal-500', 'bg-teal-50');
                dot.classList.add('hidden');
            });

            // Add Active Styles
            const activeBtn = document.getElementById('btn-' + type);
            const activeDot = document.getElementById('dot-' + type);
            activeBtn.classList.add('border-teal-500', 'bg-teal-50');
            activeDot.classList.remove('hidden');
        }

        // 3. Submit
        async function submitOrder(e) {
            e.preventDefault();
            
            // Simple Validation for Generic Flow
            if (!document.getElementById('tableInput').value) {
                if (!document.getElementById('orderTypeInput').value) {
                    showError("Please select Eat Here or Take Away.");
                    return;
                }
            }

            const btn = document.getElementById('submitBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...`;
            btn.disabled = true;
            btn.classList.add('opacity-75');

            const formData = new FormData(e.target);

            try {
                const res = await fetch('{{ route("order.place") }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();

                if (data.success) {
                    localStorage.removeItem('cart');
                    localStorage.removeItem('table_number'); // Clear local storage
                    window.location.href = '/order-success/' + data.order_id;
                } else {
                    showError(data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    btn.classList.remove('opacity-75');
                }
            } catch (err) {
                console.error(err);
                showError("Something went wrong. Please try again.");
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.classList.remove('opacity-75');
            }
        }

        function showError(msg) {
            const el = document.getElementById('statusAlert');
            document.getElementById('alertMsg').innerText = msg;
            el.classList.remove('hidden');
        }
    </script>
</body>
</html>