<div class="bg-gray-100 p-4">
    <div class="max-w-7xl mx-auto">
        
        <!-- Заголовок -->
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Products</h1>
            <p class="text-gray-600 mb-6">Find what you need</p>
            
            <!-- Поиск -->
            <div class="max-w-md mx-auto">
                <input 
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-gray-400"
                    placeholder="Search products..."
                >
            </div>
        </div>

        <!-- Продукты -->
        @if($products->isEmpty())
            <div class="text-center py-12">
                <div class="mb-4">
                    <svg class="w-12 h-12 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-gray-600">No products found</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white border border-gray-300 rounded-lg overflow-hidden"
                     wire:key="{{ $product->id }}">
                    
                    <!-- Изображение -->
                    <div class="h-40 bg-gray-200 overflow-hidden">
                        @if($product->image)
                            <img 
                                src="{{ $product->image }}" 
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-gray-500">No image</span>
                            </div>
                        @endif
                    </div>

                    <!-- Контент -->
                    <div class="p-4">
                        <!-- Название -->
                        <div class="mb-3">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-semibold text-gray-800 truncate mr-2">
                                    {{ $product->name }}
                                </h3>
                                <span class="text-sm text-gray-500">
                                    #{{ $product->id }}
                                </span>
                            </div>
                        </div>

                        <!-- Описание -->
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 line-clamp-2">
                                {{ $product->description }}
                            </p>
                        </div>

                        <!-- Цена и количество -->
                        <div class="flex justify-between mb-4">
                            <div>
                                <div class="text-sm text-gray-500">Price</div>
                                <div class="text-xl font-bold text-gray-800">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Stock</div>
                                <div class="text-xl font-bold {{ $product->count > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $product->count }}
                                </div>
                            </div>
                        </div>

                        <!-- Категория и страна -->
                        <div class="flex justify-between text-sm mb-4">
                            <div>
                                <span class="text-gray-500">Category:</span>
                                <span class="ml-1 text-gray-800">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-500">Country:</span>
                                <span class="ml-1 text-gray-800">
                                    {{ $product->country->name ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Кнопки -->
                        <div class="flex gap-3">
                            <button 
                                onclick="alert('Cart feature coming soon')"
                                class="flex-1 bg-gray-800 text-white py-2 rounded hover:bg-gray-700 transition-colors"
                            >
                                Add to Cart
                            </button>
                            
                            <button 
                                wire:click="deleteProduct({{ $product->id }})"
                                onclick="return confirm('Delete this product?')"
                                class="flex-1 bg-red-600 text-white py-2 rounded hover:bg-red-700 transition-colors"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Пагинация -->
            @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @endif
        @endif
    </div>
</div>