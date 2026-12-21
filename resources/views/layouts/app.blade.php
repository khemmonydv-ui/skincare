<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SkinCare | Your Natural Beauty</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-white text-gray-900">

<!-- NAVBAR -->
<header class="bg-white sticky top-0 z-50 border-b border-gray-100">

    <nav class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <a href="/" class="text-2xl font-bold tracking-tight text-[#382D29]">
            SkinCare<span class="text-[#C58D91]">.</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="/" class="hover:text-[#C58D91]">Home</a>
            <a href="/products" class="hover:text-[#C58D91]">Products</a>
            <a href="/about" class="hover:text-[#C58D91]">About</a>
            <a href="/contact" class="hover:text-[#C58D91]">Contact</a>
        </div>

        <div class="flex items-center gap-5 text-sm">
            <a href="/products" class="text-[#382D29] hover:text-[#C58D91]">
                Shop Now →
            </a>
        </div>

    </nav>

</header>


<!-- MAIN CONTENT -->
<main>
    @yield('content')
</main>


<!-- FOOTER -->
<footer class="bg-[#F8F3EF] px-6 py-12">

    <div class="max-w-7xl mx-auto">

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">

            <div>
                <h2 class="text-2xl font-bold text-[#382D29]">
                    SkinCare.
                </h2>

                <p class="text-sm text-gray-500 mt-4 leading-6">
                    Discover your natural beauty with
                    our carefully selected skincare essentials.
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-[#382D29]">Explore</h3>
                <div class="flex flex-col gap-3 mt-4 text-sm text-gray-500">
                    <a href="/">Home</a>
                    <a href="/products">Products</a>
                    <a href="/about">About Us</a>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-[#382D29]">Customer Service</h3>
                <div class="flex flex-col gap-3 mt-4 text-sm text-gray-500">
                    <a href="/contact">Contact Us</a>
                    <a href="#">Shipping Information</a>
                    <a href="#">Privacy Policy</a>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-[#382D29]">Get In Touch</h3>
                <p class="text-sm text-gray-500 mt-4">
                    Email: hello@skincare.com
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Cambodia
                </p>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-12 pt-6 text-center">
            <p class="text-sm text-gray-500">
                © 2026 SkinCare. All rights reserved.
            </p>
        </div>

    </div>

</footer>

</body>
</html>