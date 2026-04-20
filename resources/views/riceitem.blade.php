<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rice Items</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md px-4 py-3 flex justify-between items-center">
        
        <!-- Left -->
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold text-yellow-600">Rice Corner 🍚</h1>
        </div>

        <!-- Right -->
        <div class="flex items-center gap-3">

            <!-- Back Button -->
            <a href="dashboard" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-1 rounded">
                Fast Food🍔
            </a>

            <!-- User -->
            <span class="text-gray-700 text-sm">
                Hi, {{ Auth::user()->name }}
            </span>

            <!-- Logout -->
            <form method="POST" action="/logout">
                @csrf
                <a class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounde " href="{{ route('logout') }}" >Logout
                </a>
            </form> 
        </div>
    </nav>

    <!-- Header -->
    <div class="bg-yellow-500 text-white text-center py-10">
        <h2 class="text-3xl font-bold">Delicious Rice Items 🍛</h2>
        <p class="mt-2">Fresh cooked rice meals for your hunger</p>
    </div>

    <!-- Rice Items -->
    <div class="max-w-6xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">Popular Rice Dishes</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Item 1 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://www.shutterstock.com/image-photo/hyderabadi-chicken-biryani-aromatic-flavorful-260nw-2497040151.jpg"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Chicken Biryani</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Aromatic basmati rice with spicy chicken.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-yellow-600 font-bold">৳180</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://images3.alphacoders.com/670/thumb-1920-670514.jpg"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Mutton Khichuri</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Traditional spicy rice with beef & lentils.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-yellow-600 font-bold">৳150</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                <img src="https://www.carolinescooking.com/wp-content/uploads/2016/01/vegetable-egg-fried-rice-photo-1.jpg"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="text-xl font-semibold">Egg Fried Rice</h3>
                    <p class="text-gray-600 text-sm mt-1">
                        Simple and tasty fried rice with egg.
                    </p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-yellow-600 font-bold">৳120</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                            Order
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</body>
</html>