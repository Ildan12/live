<div>
    <section class="bg-white py-8">
        <!-- Уведомления -->
        @session('ok')
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endsession
        
        @session('error')
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endsession

        <div class="container mx-auto px-4">
            <!-- Простая кнопка -->
            <div class="mb-6">
                <button wire:click='toggleActive' class="border border-gray-300 px-4 py-2 rounded hover:bg-gray-50">
                    AddProduct
                </button>
            </div>
            
            @if ($is_active)
                <!-- Форма -->
                <div class="bg-gray-50 rounded-lg shadow p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Add Product</h2>

                    <form wire:submit="addProduct" class="space-y-6">
                        <!-- Название -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                            <input type="text" 
                                   id="name" 
                                   wire:model="name"
                                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('name')
                                <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Описание -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea id="description" 
                                      wire:model="description"
                                      rows="3"
                                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            @error('description')
                                <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Цена и Количество -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Цена -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                                <input type="number" 
                                       id="price" 
                                       wire:model="price"
                                       step="0.01"
                                       min="0.01"
                                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('price')
                                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Количество -->
                            <div>
                                <label for="count" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                <input type="number" 
                                       id="count" 
                                       wire:model="count"
                                       min="0"
                                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('count')
                                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Категория и Страна -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Категория -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                <select id="category_id" 
                                        wire:model="category_id"
                                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Страна -->
                            <div>
                                <label for="country_id" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <select id="country_id" 
                                        wire:model="country_id"
                                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                @error('country_id')
                                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Изображение -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                            <div class="mt-1">
                                <input type="file" 
                                       wire:model="image" 
                                       accept="image/*"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            @error('image')
                                <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Кнопка отправки -->
                        <div class="pt-4">
                            <button type="submit"
                                    class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Add Product
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>
</div>