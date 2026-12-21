@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->

<section class="bg-[#F8F3EF]">
    <div class="max-w-7xl mx-auto px-6 py-16 md:py-24">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

        <!-- Hero Text -->
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-[#C58D91] mb-5">
                Natural Beauty, Naturally You
            </p>

            <h1 class="text-4xl md:text-6xl font-bold text-[#382D29] leading-tight">
                Your Skin,<br>
                Your Natural Beauty.
            </h1>

            <p class="text-gray-600 mt-6 leading-relaxed max-w-lg">
                Discover skincare products that help you feel confident,
                beautiful, and comfortable in your own skin.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">

                <a href="{{ route('products.index') }}"
                   class="bg-[#382D29] text-white px-7 py-3 rounded-full hover:bg-[#C58D91] transition">
                    Shop Now
                </a>

                <a href="{{ route('products.index') }}"
                   class="border border-[#382D29] text-[#382D29] px-7 py-3 rounded-full hover:bg-[#382D29] hover:text-white transition">
                    Explore Products
                </a>

            </div>
        </div>

        <!-- Hero Image -->
        <div class="relative">
            <div class="absolute -top-5 -right-5 w-32 h-32 bg-[#E8C8C6] rounded-full blur-2xl opacity-60"></div>

            <img
                src="https://placehold.co/700x600/F5EDE8/382D29?text=Skincare+Beauty"
                alt="Skincare beauty"
                class="relative w-full h-[350px] md:h-[500px] object-cover rounded-[2rem] shadow-lg"
            >
        </div>

    </div>

</div>

</section>

<!-- BENEFITS SECTION -->

<!-- BENEFITS SECTION -->
<section class="bg-white py-16">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Benefit 1 -->
            <div class="text-center p-6">
                <div class="text-3xl mb-4">✦</div>

                <h3 class="text-lg font-semibold text-[#382D29]">
                    Quality Ingredients
                </h3>

                <p class="text-gray-500 text-sm mt-3">
                    Carefully selected ingredients for your skincare routine.
                </p>
            </div>

            <!-- Benefit 2 -->
            <div class="text-center p-6">
                <div class="text-3xl mb-4">♡</div>

                <h3 class="text-lg font-semibold text-[#382D29]">
                    Love Your Skin
                </h3>

                <p class="text-gray-500 text-sm mt-3">
                    Products designed to support healthy-looking skin.
                </p>
            </div>

            <!-- Benefit 3 -->
            <div class="text-center p-6">
                <div class="text-3xl mb-4">✧</div>

                <h3 class="text-lg font-semibold text-[#382D29]">
                    Everyday Beauty
                </h3>

                <p class="text-gray-500 text-sm mt-3">
                    Simple skincare essentials for your everyday life.
                </p>
            </div>

        </div>

    </div>

</section>

<!-- FEATURED PRODUCTS SECTION -->

<!-- FEATURED PRODUCTS SECTION -->
<section class="py-20 bg-[#F8F3EF]">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
        <div class="flex justify-between items-end mb-10">

            <div>
                <p class="text-sm uppercase tracking-widest text-[#C58D91] mb-2">
                    Our Collection
                </p>

                <h2 class="text-3xl md:text-4xl font-bold text-[#382D29]">
                    Featured Products
                </h2>
            </div>

            <a href="{{ route('products.index') }}"
               class="text-sm font-semibold text-[#382D29] hover:text-[#C58D91]">
                View All Products →
            </a>

        </div>


        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse($featuredProducts as $product)

                <!-- Product Card -->
                <div class="bg-white rounded-2xl p-3 group">

                    <!-- Image -->
                    <div class="relative overflow-hidden rounded-xl bg-[#F5EDE8]">

                        <img
                            src="{{ $product->image ?: 'https://placehold.co/600x400/F5EDE8/382D29?text=Skincare' }}"
                            alt="{{ $product->name }}"
                            class="w-full aspect-[4/3] object-cover transition duration-500 group-hover:scale-105"
                        >

                        <span class="absolute top-3 left-3 bg-white/90 text-[#382D29] text-xs px-3 py-2 rounded-full">
                            ✦ Featured
                        </span>

                        <button
                            type="button"
                            class="absolute top-3 right-3 bg-white/90 w-9 h-9 rounded-full hover:bg-[#C58D91] hover:text-white transition">
                            ♡
                        </button>

                    </div>


                    <!-- Product Details -->
                    <div class="px-2 pt-4 pb-2">

                        <p class="text-sm text-[#C58D91] mb-1">
                            {{ $product->category }}
                        </p>

                        <h3 class="text-base font-semibold text-[#382D29]">
                            {{ $product->name }}
                        </h3>

                        <div class="flex justify-between items-center mt-4">

                            <span class="font-bold text-[#382D29]">
                                ${{ number_format($product->price, 2) }}
                            </span>

                            <button
                                type="button"
                                class="text-sm font-semibold text-[#382D29] hover:text-[#C58D91]">
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center py-12">
                    <h3 class="text-xl font-semibold text-[#382D29]">
                        No Featured Products Yet
                    </h3>
                </div>

            @endforelse

        </div>

    </div>

</section>

<!-- PROMOTION SECTION -->

<section class="py-20 bg-white">

<div class="max-w-7xl mx-auto px-6">

    <div class="bg-[#F5EDE8] rounded-[2rem] overflow-hidden">

        <div class="grid grid-cols-1 md:grid-cols-2 items-center">

            <div class="p-8 md:p-16">

                <p class="text-sm uppercase tracking-widest text-[#C58D91] mb-4">
                    Your Daily Skincare Routine
                </p>

                <h2 class="text-3xl md:text-4xl font-bold text-[#382D29] leading-tight">
                    Make Time for Your Skin.
                </h2>

                <p class="text-gray-600 mt-5 leading-relaxed">
                    Your skin deserves a little love every day.
                    Discover the right products and create a routine
                    that makes you feel good.
                </p>

                <a href="{{ route('products.index') }}"
                   class="inline-block mt-8 bg-[#382D29] text-white px-7 py-3 rounded-full hover:bg-[#C58D91] transition">
                    Discover More
                </a>

            </div>

            <div class="h-full min-h-[280px]">

                <img
                    src="https://placehold.co/700x500/E8C8C6/382D29?text=Daily+Skincare"
                    alt="Daily skincare routine"
                    class="w-full h-full min-h-[280px] object-cover"
                >

            </div>

        </div>

    </div>

</div>

</section>

<!-- NEWSLETTER SECTION -->

<section class="py-20 bg-[#382D29]">

<div class="max-w-3xl mx-auto px-6 text-center">

    <p class="text-sm uppercase tracking-widest text-[#E8C8C6] mb-4">
        Stay Connected
    </p>

    <h2 class="text-3xl md:text-4xl font-bold text-white">
        Beauty Starts With You.
    </h2>

    <p class="text-gray-300 mt-5">
        Subscribe to receive skincare tips, product updates,
        and special offers.
    </p>

    <form action="#" method="POST"
          class="flex flex-col sm:flex-row gap-3 mt-8">

        <input
            type="email"
            placeholder="Enter your email address"
            class="flex-1 px-5 py-4 rounded-full outline-none text-[#382D29]"
            required
        >

        <button
            type="submit"
            class="bg-[#C58D91] text-white px-8 py-4 rounded-full hover:bg-white hover:text-[#382D29] transition">
            Subscribe
        </button>

    </form>

</div>

</section>

@endsection