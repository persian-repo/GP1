@extends('admin.layouts.app')

@section('title', 'تنظیمات')
@section('page_title', 'تنظیمات')

@section('content')

<div class="max-w-3xl mx-auto space-y-4">

    {{-- ═══════ هدر ═══════ --}}
    <div class="flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-bold text-gray-800">تنظیمات</h1>
            <p class="text-xs text-gray-500 mt-0.5">تغییرات بلافاصله روی سایت اعمال می‌شود</p>
        </div>
    </div>

    {{-- ═══════ فرم اصلی ═══════ --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        @foreach($groups as $groupKey => $group)
            <div class="bg-white rounded-xl border border-gray-200 mb-3 overflow-hidden"
                 data-group="{{ $groupKey }}">

                {{-- هدر گروه (قابل کلیک) --}}
                <button type="button"
                        onclick="toggleGroup('{{ $groupKey }}')"
                        class="w-full flex items-center justify-between gap-3 p-4 text-right hover:bg-gray-50 transition">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-gray-800 text-sm">{{ $group['label'] }}</span>
                        <span class="text-xs text-gray-400">
                            ({{ count($group['fields']) }} فیلد)
                        </span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-chevron"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- بدنه گروه --}}
                <div class="group-body border-t border-gray-100 p-4 space-y-4"
                     id="group-body-{{ $groupKey }}"
                     hidden>

                    @foreach($group['fields'] as $key => $field)
                        @include('admin.settings._field', [
                            'key'   => $key,
                            'field' => $field,
                            'value' => $values[$key] ?? ($field['default'] ?? null),
                        ])
                    @endforeach

                </div>
            </div>
        @endforeach

        {{-- دکمه ذخیره --}}
        <div class="sticky bottom-3 z-10 bg-white rounded-xl shadow-lg border border-gray-200 p-3 flex items-center justify-between">
            <span class="text-xs text-gray-500">
                بعد از ذخیره، کش سایت به‌روزرسانی می‌شود
            </span>
            <button type="submit"
                    class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                ذخیره تنظیمات
            </button>
        </div>
    </form>

</div>

<script>
(function () {
    'use strict';

    window.toggleGroup = function (key) {
        var body = document.getElementById('group-body-' + key);
        if (!body) return;

        var group = document.querySelector('[data-group="' + key + '"]');
        var chevron = group.querySelector('.group-chevron');

        var isOpen = !body.hidden;
        body.hidden = isOpen;
        if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
    };

    window.togglePassword = function (btn) {
        var input = btn.previousElementSibling;
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    };
})();
</script>

@endsection