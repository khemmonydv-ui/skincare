@extends('layouts.app')

@section('content')

<section class="min-h-screen bg-[#F8F3EF] py-16">

    <div class="max-w-2xl mx-auto px-6">

        <div class="bg-white rounded-2xl shadow-sm p-8">

            <h1 class="text-3xl font-bold text-[#382D29]">
                Add New Product
            </h1>

            <p class="text-gray-500 mt-2 mb-8">
                Add a new skincare product to your collection.
            </p>

            <!-- Response Message -->
            <div id="responseMessage"
                 class="hidden mb-6 p-4 rounded-xl text-sm">
            </div>

            <form id="productForm" class="space-y-5">

                <!-- Product Name -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter product name"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#C58D91]"
                        required
                    >
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Category
                    </label>

                    <input
                        type="text"
                        name="category"
                        placeholder="Example: Cleanser"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#C58D91]"
                        required
                    >
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Price ($)
                    </label>

                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        placeholder="Enter price"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#C58D91]"
                        required
                    >
                </div>

                <!-- Image URL -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Product Image URL
                    </label>

                    <input
                        type="url"
                        name="image"
                        placeholder="https://example.com/image.jpg"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#C58D91]"
                    >
                </div>

                <!-- Featured -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Featured Product?
                    </label>

                    <select
                        name="is_featured"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#C58D91]">

                        <option value="0">No</option>
                        <option value="1">Yes</option>

                    </select>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="submitButton"
                    class="w-full bg-[#382D29] text-white py-3 rounded-xl font-semibold hover:bg-[#C58D91] transition">

                    Save Product

                </button>

            </form>

        </div>

    </div>

</section>


<!-- JavaScript API Request -->
<script>
document.getElementById('productForm').addEventListener('submit', async function(event) {

    event.preventDefault();

    const form = this;
    const button = document.getElementById('submitButton');
    const messageBox = document.getElementById('responseMessage');

    const formData = new FormData(form);

    const data = {
        name: formData.get('name'),
        category: formData.get('category'),
        price: formData.get('price'),
        image: formData.get('image') || null,
        is_featured: formData.get('is_featured') === '1'
    };

    button.disabled = true;
    button.textContent = 'Saving...';

    messageBox.classList.add('hidden');

    try {

        const response = await fetch('/api/products', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {

            messageBox.className =
                'mb-6 p-4 rounded-xl text-sm bg-green-100 text-green-700';

            messageBox.textContent = result.message;

            form.reset();

        } else {

            messageBox.className =
                'mb-6 p-4 rounded-xl text-sm bg-red-100 text-red-700';

            if (result.errors) {
                const errors = Object.values(result.errors).flat();
                messageBox.textContent = errors.join(' ');
            } else {
                messageBox.textContent =
                    result.message || 'Unable to create product.';
            }

        }

    } catch (error) {

        messageBox.className =
            'mb-6 p-4 rounded-xl text-sm bg-red-100 text-red-700';

        messageBox.textContent =
            'Something went wrong. Please check your server connection.';

    } finally {

        messageBox.classList.remove('hidden');

        button.disabled = false;
        button.textContent = 'Save Product';

    }

});
</script>

@endsection