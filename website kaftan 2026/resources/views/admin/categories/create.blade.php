@extends('admin.layout')

@section('title', 'Add New Category')

@section('content')
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
    @csrf
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">Category Name</label>
            <input type="text" name="name" required class="w-full px-4 py-2 border border-stone-200 rounded-xl focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-shadow">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">Category Image</label>
            <div class="border-2 border-dashed border-stone-200 rounded-xl p-8 text-center hover:border-stone-900/50 transition-colors cursor-pointer">
                <input type="file" name="image" class="hidden" id="imageInput">
                <label for="imageInput" class="cursor-pointer">
                     <svg class="w-8 h-8 mx-auto text-stone-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm text-stone-500">Click to upload image</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-stone-900 text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-stone-800 transition-colors shadow-lg">Save Category</button>
        </div>
    </div>
</form>
@endsection
