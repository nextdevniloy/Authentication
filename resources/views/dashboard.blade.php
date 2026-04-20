<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-red-500">FoodZone 🍕</h1>

        <div class="flex items-center gap-4">
             <a href="{{ route("innerpage") }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-1 rounded">
                Rice Items 🍚
             </a>
            <span class="text-gray-700">
                Hi, {{ Auth::user()->name }}
            </span>

            <form method="POST" action="/logout">
                @csrf

            <a class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded" href="{{ route('logout') }}">Logout</a>
            </form>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-red-500 text-white text-center py-10">
        <h2 class="text-3xl font-bold">Delicious Food Delivered Fast 🍔</h2>
        <p class="mt-2">Choose your favorite meals and enjoy fresh taste</p>
    </div>

    <!-- Food Menu -->
    <div class="max-w-6xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">Popular Foods</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Food Card 1 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1571091718767-18b5b1457add?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8dmVnZ2llJTIwYnVyZ2VyfGVufDB8fDB8fHww"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Cheese Burger</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Juicy beef burger with cheese & fresh veggies.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-red-500 font-bold">৳250</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 2 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Pizza Margherita</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Classic Italian pizza with fresh basil & cheese.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-red-500 font-bold">৳450</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Food Card 3 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1550317138-10000687a72b"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Chicken BBQ</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Smoky grilled chicken with BBQ sauce.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-red-500 font-bold">৳350</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Section -->
        <div class="mt-10 text-center text-gray-500 text-sm">
            © 2026 FoodZone. All rights reserved.
        </div>

    </div>

</body>
</html> 