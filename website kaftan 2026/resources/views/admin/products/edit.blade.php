@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    @method('PUT')
    <div class="space-y-6">
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta transition-shadow">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Price (MAD)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>
        </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-100">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-4">Main Product Image</label>
                @if($product->image_path)
                    <div class="mb-4 relative group w-32 h-32">
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="Current Image" class="w-full h-full object-cover rounded-xl shadow-sm">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex items-center justify-center">
                            <span class="text-[10px] text-white font-bold">Current</span>
                        </div>
                    </div>
                @endif
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-terracotta/50 transition-colors cursor-pointer bg-slate-50/30">
                    <input type="file" name="image" class="hidden" id="imageInput">
                    <label for="imageInput" class="cursor-pointer">
                         <svg class="w-6 h-6 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-[11px] text-slate-500 font-medium">Replace Main Image</span>
                    </label>
                </div>
            </div>

            <div class="space-y-6">
                <label class="block text-sm font-medium text-slate-700">Gallery Collection (3 slots)</label>
                <div class="grid grid-cols-3 gap-4">
                    @for ($i = 1; $i <= 3; $i++)
                    @php $path = "image_{$i}_path"; @endphp
                    <div class="space-y-3">
                        @if($product->$path)
                            <div class="relative group aspect-square rounded-xl overflow-hidden border border-slate-100 shadow-sm">
                                <img src="{{ asset('storage/' . $product->$path) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-[8px] text-white font-bold uppercase tracking-widest">Active</span>
                                </div>
                            </div>
                        @else
                            <div class="aspect-square rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center">
                                <span class="text-[10px] text-slate-300 font-serif italic">Empty</span>
                            </div>
                        @endif
                        
                        <div class="border border-slate-200 rounded-lg p-2 text-center hover:border-terracotta/40 transition-colors cursor-pointer">
                            <input type="file" name="image_{{ $i }}" class="hidden" id="imageInput{{ $i }}">
                            <label for="imageInput{{ $i }}" class="cursor-pointer block">
                                <span class="text-[9px] text-slate-500 uppercase tracking-widest font-bold">Upload {{ $i }}</span>
                            </label>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-terracotta text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-terracotta/90 transition-colors shadow-lg shadow-terracotta/20">Update Product</button>
        </div>
    </div>
</form>
@endsection
