@php
    $type  = $field['type'] ?? 'string';
    $label = $field['label'] ?? $key;
    $hint  = $field['hint'] ?? null;
    $id    = 'field-' . str_replace('.', '-', $key);
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700 mb-1.5">
        {{ $label }}
    </label>

    @switch($type)

        @case('string')
            <input type="text"
                   name="{{ $key }}"
                   id="{{ $id }}"
                   value="{{ $value }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                   @if(str_contains($key, 'merchant') || str_contains($key, 'api')) dir="ltr" @endif>
            @break

        @case('password')
            <div class="relative">
                <input type="password"
                       name="{{ $key }}"
                       id="{{ $id }}"
                       value="{{ $value }}"
                       dir="ltr"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none pr-10">
                <button type="button"
                        onclick="togglePassword(this)"
                        class="absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-gray-400 hover:text-gray-600"
                        aria-label="نمایش/مخفی">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @break

        @case('text')
            <textarea name="{{ $key }}"
                      id="{{ $id }}"
                      rows="3"
                      class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ $value }}</textarea>
            @break

        @case('number')
            <input type="number"
                   name="{{ $key }}"
                   id="{{ $id }}"
                   value="{{ $value }}"
                   step="any"
                   dir="ltr"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            @break

        @case('bool')
            <label class="flex items-center justify-between gap-3 p-3 bg-gray-50 rounded-lg cursor-pointer active:bg-gray-100 transition">
                <span class="text-xs text-gray-600">
                    {{ $value ? 'فعال' : 'غیرفعال' }}
                </span>
                <input type="checkbox"
                       name="{{ $key }}"
                       value="1"
                       class="peer sr-only"
                       @checked($value)>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all
                             bg-gray-100 text-gray-500
                             peer-checked:bg-emerald-50 peer-checked:text-emerald-700
                             peer-focus:ring-2 peer-focus:ring-indigo-500 peer-focus:ring-offset-1">
                    <span class="peer-checked:hidden">غیرفعال</span>
                    <span class="hidden peer-checked:inline">فعال</span>
                </span>
            </label>
            @break

        @case('color')
            <div class="flex items-center gap-3">
                <input type="color"
                       name="{{ $key }}"
                       id="{{ $id }}"
                       value="{{ $value ?? '#000000' }}"
                       class="w-12 h-10 rounded-lg border border-gray-200 cursor-pointer">
                <input type="text"
                       value="{{ $value ?? '#000000' }}"
                       oninput="this.previousElementSibling.value = this.value"
                       class="flex-1 border border-gray-200 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none"
                       dir="ltr">
            </div>
            @break

        @case('select')
            <select name="{{ $key }}"
                    id="{{ $id }}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                @foreach($field['options'] ?? [] as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected($value == $optValue)>
                        {{ $optLabel }}
                    </option>
                @endforeach
            </select>
            @break

        @case('image')
            @if($value)
                <div class="flex items-start gap-3 mb-2">
                    <div class="w-20 h-20 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                        <img src="{{ asset('storage/' . $value) }}" alt="" class="w-full h-full object-contain">
                    </div>
                    <label class="flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer select-none mt-1">
                        <input type="checkbox"
                               name="_remove_{{ $key }}"
                               value="1"
                               class="w-3.5 h-3.5 rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                        حذف تصویر فعلی
                    </label>
                </div>
            @endif
            <input type="file"
                   name="{{ $key }}"
                   id="{{ $id }}"
                   accept="image/*"
                   class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @break

    @endswitch

    @if($hint)
        <p class="text-xs text-gray-400 mt-1.5">{{ $hint }}</p>
    @endif
</div>