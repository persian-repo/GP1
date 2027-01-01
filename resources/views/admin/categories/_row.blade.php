<div class="bg-white rounded-xl border border-gray-200 p-3 flex items-center gap-3 hover:border-gray-300 transition-colors"
     data-category-id="{{ $category->id }}"
     data-title="{{ $category->title }}"
     data-slug="{{ $category->slug }}"
     data-parent-id="{{ $category->parent_id ?? '' }}"
     data-order="{{ $category->order }}"
     data-active="{{ $category->is_active ? '1' : '0' }}"
     data-icon-url="{{ $category->icon ? asset('storage/' . $category->icon) : '' }}">

    {{-- آیکن --}}
    <div class="w-10 h-10 rounded-lg bg-gray-100 flex-shrink-0 flex items-center justify-center overflow-hidden">
        @if($category->icon)
            <img src="{{ asset('storage/' . $category->icon) }}" alt="" class="w-full h-full object-cover">
        @else
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
        @endif
    </div>

    {{-- اطلاعات --}}
    <div class="flex-1 min-w-0">
        <div class="font-medium text-gray-800 truncate text-sm">{{ $category->title }}</div>
        <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[11px]">
            <span class="text-gray-400 font-mono truncate max-w-[100px]" dir="ltr">{{ $category->slug }}</span>

            @if($category->is_active)
                <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-700 rounded">فعال</span>
            @else
                <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 rounded">غیرفعال</span>
            @endif

            @if($category->parent)
                <span class="text-gray-400">·</span>
                <span class="text-gray-500 truncate">در: {{ $category->parent->title }}</span>
            @endif

            @if(($category->products_count ?? 0) > 0)
                <span class="text-gray-400">·</span>
                <span class="text-indigo-600">{{ $category->products_count }} محصول</span>
            @endif
        </div>
    </div>

    {{-- عملیات --}}
    <div class="flex items-center gap-1 flex-shrink-0">
        <button type="button"
                onclick="editCategory({{ $category->id }})"
                class="p-2 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors"
                title="ویرایش">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </button>

        <button type="button"
                onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->title) }}')"
                class="p-2 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                title="حذف">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
</div>