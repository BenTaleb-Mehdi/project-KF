@extends('admin.layout')

@section('title', 'Add New Kaftan')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    <div class="space-y-6">
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Product Name</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta transition-shadow">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Price (MAD)</label>
                <input type="number" step="0.01" name="price" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>
        </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Stock</label>
                <input type="number" name="stock" value="1" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Main Product Image</label>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-terracotta/50 transition-colors cursor-pointer">
                    <input type="file" name="image" class="hidden" id="imageInput">
                    <label for="imageInput" class="cursor-pointer">
                         <svg class="w-6 h-6 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs text-slate-500">Main Image</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                @for ($i = 1; $i <= 3; $i++)
                <div>
                    <label class="block text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2">Img {{ $i }}</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-4 text-center hover:border-terracotta/50 transition-colors cursor-pointer h-32 flex flex-col items-center justify-center">
                        <input type="file" name="image_{{ $i }}" class="hidden" id="imageInput{{ $i }}">
                        <label for="imageInput{{ $i }}" class="cursor-pointer w-full h-full flex flex-col items-center justify-center">
                            <svg class="w-5 h-5 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span class="text-[9px] text-slate-400">Add</span>
                        </label>
                    </div>
                </div>
                @endfor
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-terracotta text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-terracotta/90 transition-colors shadow-lg shadow-terracotta/20">Save Product</button>
        </div>
    </div>
</form>
@endsection
