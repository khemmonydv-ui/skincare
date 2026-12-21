@extends('layouts.app')

@section('content')

<section class="py-16 bg-[#F8F3EF] min-h-screen">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
        <div class="text-center mb-12">

            <p class="text-sm uppercase tracking-widest text-[#C58D91] mb-3">
                Discover Your Beauty
            </p>

            <h1 class="text-4xl font-bold text-[#382D29]">
                All Products
            </h1>

            <p class="text-gray-500 mt-3">
                Find the perfect skincare products for your routine.
            </p>

        </div>


        <!-- Product Count -->
        <div class="flex justify-between items-center mb-8">

            <p class="text-sm text-gray-500">
                Showing {{ $products->firstItem() ?? 0 }} -
                {{ $products->lastItem() ?? 0 }}
                of {{ $products->total() }} products
            </p>

        </div>


        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            @forelse($products as $product)

                <div class="group bg-white rounded-2xl p-3 flex flex-row md:flex-col gap-4 shadow-sm hover:shadow-lg transition">

                    <!-- Product Image -->
                    <div class="relative overflow-hidden rounded-xl bg-[#F5EDE8]
                                w-32 shrink-0 aspect-square
                                md:w-full md:aspect-[3/2]">

                        <img
                            src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-700 md:group-hover:scale-110"
                        >

                        @if($product->is_featured)
                            <span class="absolute top-2 left-2 bg-white/90 text-[#382D29] text-[10px] md:text-xs font-semibold px-3 py-1.5 rounded-full">
                                ✦ Featured
                            </span>
                        @endif

                    </div>


                    <!-- Product Information -->
                    <div class="flex flex-1 flex-col justify-between min-w-0 py-1 md:pt-2">

                        <div>

                            <p class="text-xs md:text-sm text-[#C58D91] mb-1">
                                {{ $product->category }}
                            </p>

                            <h2 class="text-sm md:text-lg font-semibold text-[#382D29] line-clamp-2">
                                {{ $product->name }}
                            </h2>

                        </div>


                        <!-- Price and Button -->
                        <div class="flex justify-between items-end gap-2 mt-3">

                            <p class="text-sm md:text-lg font-bold text-[#382D29]">
                                ${{ number_format($product->price, 2) }}
                            </p>

                            <button class="text-xs md:text-sm font-semibold text-[#C58D91] hover:text-[#382D29]">
                                Add to Cart +
                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center py-16">

                    <h3 class="text-xl font-semibold text-[#382D29]">
                        No Products Found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Products will appear here when available.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- Pagination -->
        <div class="mt-12">

            {{ $products->links() }}

        </div>

    </div>

</section>

@endsection