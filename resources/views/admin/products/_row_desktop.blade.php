@php
    $isActive = (bool) $product->is_active;
@endphp

<tr class="hover:bg-gray-50/50 transition-colors product-row-desktop" data-product-id="{{ $product->id }}">
    <td class="px-4 py-3 text-gray-500">{{ $product->id }}</td>

    <td class="px-4 py-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                @if($product->thumbnail)
                    <img src="{{ asset('storage/products/' . $product->thumbnail) }}" alt="" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>
            <div class="min-w-0">
                <button type="button" onclick="openEditProduct({{ $product->id }})"
                        class="font-medium text-gray-800 truncate text-right hover:text-indigo-600 transition">
                    {{ $product->title }}
                </button>
                <div class="text-xs text-gray-400 mt-0.5">{{ $product->category?->title ?? 'بدون دسته' }}</div>
            </div>
        </div>
    </td>

    <td class="px-4 py-3 text-gray-600 font-mono text-xs">{{ $product->sku }}</td>

    <td class="px-4 py-3 text-gray-700 font-medium">
        {{ number_format($product->price) }} <span class="text-xs text-gray-400">تومان</span>
    </td>

    <td class="px-4 py-3 text-center">
        @if($product->stock > 5)
            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ $product->stock }}</span>
        @elseif($product->stock > 0)
            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700">{{ $product->stock }}</span>
        @else
            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700">ناموجود</span>
        @endif
    </td>

    <td class="px-4 py-3 text-center">
        <button type="button"
                onclick="toggleProductActive(this, {{ $product->id }})"
                class="btn-toggle-active inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium transition
                       {{ $isActive ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
            <span class="toggle-label">{{ $isActive ? 'فعال' : 'غیرفعال' }}</span>
            <svg class="toggle-spinner hidden w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
        </button>
    </td>

    <td class="px-4 py-3">
        <div class="flex items-center justify-center gap-1">
            <button type="button" onclick="openEditProduct({{ $product->id }})"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition"
                    title="ویرایش سریع">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>

            <a href="{{ route('admin.products.edit', $product) }}"
               class="p-1.5 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition"
               title="ویرایش کامل (گالری و...)"
               onclick="event.stopPropagation()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
            </a>

            <button type="button" onclick="deleteProduct({{ $product->id }}, '{{ addslashes($product->title) }}')"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition"
                    title="حذف">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    </td>
</tr>