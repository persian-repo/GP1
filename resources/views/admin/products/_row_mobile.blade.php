@php
    $isActive = (bool) $product->is_active;
@endphp

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3 product-row-mobile"
     data-product-id="{{ $product->id }}">

    {{-- ردیف بالا --}}
    <div class="flex items-start gap-3">
        <a href="{{ route('admin.products.edit', $product) }}"
           class="w-14 h-14 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
            @if($product->thumbnail)
                <img src="{{ asset('storage/products/' . $product->thumbnail) }}"
                     alt="{{ $product->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif
        </a>

        <div class="flex-1 min-w-0">
            <button type="button" onclick="openEditProduct({{ $product->id }})"
                    class="font-medium text-gray-800 text-sm block truncate text-right w-full hover:text-indigo-600 transition">
                {{ $product->title }}
            </button>
            <div class="text-[11px] text-gray-400 mt-0.5 truncate">
                {{ $product->category?->title ?? 'بدون دسته' }} · <span class="font-mono">{{ $product->sku }}</span>
            </div>
            <div class="flex items-center gap-2 mt-1.5">
                <span class="text-sm font-semibold text-gray-700">{{ number_format($product->price) }}</span>
                <span class="text-[10px] text-gray-400">تومان</span>

                @if($product->stock > 5)
                    <span class="ms-auto px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700">موجودی {{ $product->stock }}</span>
                @elseif($product->stock > 0)
                    <span class="ms-auto px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700">موجودی {{ $product->stock }}</span>
                @else
                    <span class="ms-auto px-2 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 text-rose-700">ناموجود</span>
                @endif
            </div>
        </div>
    </div>

    {{-- ردیف پایین --}}
    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">

        {{-- Toggle وضعیت (AJAX) --}}
        <button type="button"
                onclick="toggleProductActive(this, {{ $product->id }})"
                class="btn-toggle-active inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition
                       {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
            <span class="toggle-label">{{ $isActive ? 'فعال' : 'غیرفعال' }}</span>
            <svg class="toggle-spinner hidden w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
        </button>

        <span class="flex-1"></span>

        {{-- ویرایش سریع (مودال) --}}
        <button type="button" onclick="openEditProduct({{ $product->id }})"
                class="p-2 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 active:bg-indigo-100 transition-colors"
                title="ویرایش سریع">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </button>

        {{-- حذف (AJAX) --}}
        <button type="button" onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->title) }}')"
                class="p-2 rounded-lg text-gray-500 hover:text-rose-600 hover:bg-rose-50 active:bg-rose-100 transition-colors"
                title="حذف">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
</div>