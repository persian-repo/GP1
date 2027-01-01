@php
    $typeLabels = [
        'hero_slider'    => 'هیرو',
        'banner'         => 'بنر',
        'category_grid'  => 'دسته‌بندی',
        'product_slider' => 'محصولات',
        'post_slider'    => 'مقالات',
        'featured_posts' => 'مقالات ویژه',
        'posts_list'     => 'لیست مقالات',
        'popular_posts'  => 'پربازدیدترین',
        'newsletter'     => 'خبرنامه',
        'custom_html'    => 'HTML',
    ];
    $typeLabel = $typeLabels[$section->type] ?? $section->type;

    $data = $section->data ?? [];
    $isScheduled = $section->starts_at && $section->starts_at->isFuture();
    $isExpired   = $section->ends_at && $section->ends_at->isPast();
@endphp

<div class="builder-section" data-section-id="{{ $section->id }}" data-type="{{ $section->type }}">

    {{-- ═══════ هدر کارت ═══════ --}}
    <div class="flex items-center gap-2 p-3">

        <span class="drag-handle" title="جابه‌جایی">☰</span>

        <span class="text-xs font-mono text-gray-400 w-6 text-center">
            <span class="sort-order-value">{{ $loop->iteration }}</span>
        </span>

        <div class="flex-1 min-w-0">
            <input type="text"
                   class="title-input w-full bg-transparent border-0 focus:outline-none focus:ring-0 px-1 py-0.5 rounded font-medium text-gray-800"
                   value="{{ $section->title }}"
                   onfocus="this.dataset.original = this.value"
                   onblur="if(this.value !== this.dataset.original) { this.style.background = '#fef3c7'; setTimeout(() => this.style.background = '', 1200); }">

            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                <span class="text-[10px] px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded font-medium">{{ $typeLabel }}</span>

                @if($isScheduled)
                    <span class="text-[10px] px-1.5 py-0.5 bg-blue-50 text-blue-700 rounded">زمان‌بندی</span>
                @endif
                @if($isExpired)
                    <span class="text-[10px] px-1.5 py-0.5 bg-rose-50 text-rose-700 rounded">منقضی</span>
                @endif

                @if(!$section->is_active)
                    <span class="text-[10px] px-1.5 py-0.5 bg-gray-100 text-gray-600 rounded">غیرفعال</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-1 flex-shrink-0">

            <label class="flex items-center gap-1 cursor-pointer text-xs text-gray-500 px-2 py-1 rounded hover:bg-gray-100"
                   title="فعال/غیرفعال">
                <input type="checkbox"
                       class="active-toggle"
                       @checked($section->is_active)
                       onchange="toggleActive({{ $section->id }}, this.checked)">
                <span class="hidden sm:inline">{{ $section->is_active ? 'فعال' : 'غیرفعال' }}</span>
            </label>

            <button type="button"
                    onclick="duplicateSection({{ $section->id }})"
                    class="p-1.5 rounded text-gray-400 hover:text-indigo-600 hover:bg-indigo-50"
                    title="کپی">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </button>

            <button type="button"
                    onclick="deleteSection({{ $section->id }})"
                    class="p-1.5 rounded text-gray-400 hover:text-rose-600 hover:bg-rose-50"
                    title="حذف">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>

            <button type="button"
                    onclick="toggleExpand({{ $section->id }})"
                    class="btn-expand px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                ویرایش
            </button>

        </div>
    </div>

    {{-- ═══════ ادیتور (مخفی) ═══════ --}}
    <div class="editor-body" hidden>

        @switch($section->type)

            {{-- ════ هیرو اسلایدر ════ --}}
            @case('hero_slider')
                @php $slides = $data['slides'] ?? []; @endphp
                <div class="mb-3 flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-600">اسلایدها ({{ count($slides) }})</span>
                    <button type="button"
                            onclick="addSlide(this, 'slides')"
                            class="text-xs px-3 py-1 bg-indigo-50 text-indigo-700 rounded hover:bg-indigo-100">
                        + اسلاید
                    </button>
                </div>

                <div data-items-container class="mb-4">
                    @foreach($slides as $i => $slide)
                        <div class="item-card" data-item>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="field-label">تصویر پس‌زمینه</label>
                                    <div class="image-uploader" onclick="pickImage(this)">
                                        @if(!empty($slide['bg_image']))
                                            <img src="{{ asset('storage/' . $slide['bg_image']) }}" alt="">
                                        @else
                                            <span class="placeholder">📷 انتخاب تصویر</span>
                                        @endif
                                        <input type="hidden" data-field="slides.{{ $i }}.bg_image" value="{{ $slide['bg_image'] ?? '' }}">
                                        <input type="file" accept="image/*" onchange="handleImageUpload(this)">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <input class="field-input" placeholder="عنوان اصلی" data-field="slides.{{ $i }}.title" value="{{ $slide['title'] ?? '' }}">
                                    <input class="field-input" placeholder="توضیح" data-field="slides.{{ $i }}.description" value="{{ $slide['description'] ?? '' }}">
                                    <div class="grid grid-cols-2 gap-2">
                                        <input class="field-input" placeholder="متن دکمه" data-field="slides.{{ $i }}.button_text" value="{{ $slide['button_text'] ?? '' }}">
                                        <input class="field-input" placeholder="لینک" data-field="slides.{{ $i }}.button_link" value="{{ $slide['button_link'] ?? '' }}" dir="ltr">
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick="removeItem(this, 'slides')" class="text-xs text-rose-600 hover:text-rose-800">حذف اسلاید</button>
                        </div>
                    @endforeach
                </div>
            @break

            {{-- ════ بنرها ════ --}}
            @case('banner')
                @php $banners = $data['banners'] ?? []; @endphp
                <div class="mb-3 flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-600">بنرها ({{ count($banners) }})</span>
                    <button type="button"
                            onclick="addSlide(this, 'banners')"
                            class="text-xs px-3 py-1 bg-indigo-50 text-indigo-700 rounded hover:bg-indigo-100">
                        + بنر
                    </button>
                </div>

                <div data-items-container class="mb-4">
                    @foreach($banners as $i => $banner)
                        <div class="item-card" data-item>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="field-label">تصویر بنر</label>
                                    <div class="image-uploader" onclick="pickImage(this)">
                                        @if(!empty($banner['image']))
                                            <img src="{{ asset('storage/' . $banner['image']) }}" alt="">
                                        @else
                                            <span class="placeholder">📷 انتخاب تصویر</span>
                                        @endif
                                        <input type="hidden" data-field="banners.{{ $i }}.image" value="{{ $banner['image'] ?? '' }}">
                                        <input type="file" accept="image/*" onchange="handleImageUpload(this)">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <input class="field-input" placeholder="عنوان" data-field="banners.{{ $i }}.title" value="{{ $banner['title'] ?? '' }}">
                                    <input class="field-input" placeholder="توضیح کوتاه" data-field="banners.{{ $i }}.subtitle" value="{{ $banner['subtitle'] ?? '' }}">
                                    <input class="field-input" placeholder="لینک" data-field="banners.{{ $i }}.link" value="{{ $banner['link'] ?? '' }}" dir="ltr">
                                </div>
                            </div>
                            <button type="button" onclick="removeItem(this, 'banners')" class="text-xs text-rose-600 hover:text-rose-800">حذف بنر</button>
                        </div>
                    @endforeach
                </div>
            @break

            {{-- ════ دسته‌بندی‌ها ════ --}}
            @case('category_grid')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="field-label">تعداد نمایش</label>
                        <input type="number" min="1" max="24"
                               class="field-input"
                               data-field="limit"
                               value="{{ $data['limit'] ?? 8 }}">
                    </div>
                    <div>
                        <label class="field-label">فقط زیرمجموعه‌ی این دسته (اختیاری)</label>
                        <select class="field-input" data-field="parent_id">
                            <option value="">— همه دسته‌های ریشه —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(($data['parent_id'] ?? null) == $cat->id)>
                                    {{ $cat->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @break

            {{-- ════ محصولات ════ --}}
            @case('product_slider')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                    <div>
                        <label class="field-label">تعداد</label>
                        <input type="number" min="1" max="20"
                               class="field-input"
                               data-field="limit"
                               value="{{ $data['limit'] ?? 8 }}">
                    </div>
                    <div>
                        <label class="field-label">مرتب‌سازی</label>
                        <select class="field-input" data-field="sort">
                            <option value="latest"     @selected(($data['sort'] ?? '') === 'latest')>جدیدترین</option>
                            <option value="price_asc"  @selected(($data['sort'] ?? '') === 'price_asc')>ارزان‌ترین</option>
                            <option value="price_desc" @selected(($data['sort'] ?? '') === 'price_desc')>گران‌ترین</option>
                            <option value="popular"    @selected(($data['sort'] ?? '') === 'popular')>پربازدیدترین</option>
                            <option value="random"     @selected(($data['sort'] ?? '') === 'random')>تصادفی</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label">فقط این دسته (اختیاری)</label>
                        <select class="field-input" data-field="category_id">
                            <option value="">— همه —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(($data['category_id'] ?? null) == $cat->id)>
                                    {{ $cat->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @break

            {{-- ════ مقالات (post_slider) ════ --}}
            @case('post_slider')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="field-label">تعداد</label>
                        <input type="number" min="1" max="12"
                               class="field-input"
                               data-field="limit"
                               value="{{ $data['limit'] ?? 6 }}">
                    </div>
                    <div>
                        <label class="field-label">مرتب‌سازی</label>
                        <select class="field-input" data-field="sort">
                            <option value="latest"  @selected(($data['sort'] ?? '') === 'latest')>جدیدترین</option>
                            <option value="popular" @selected(($data['sort'] ?? '') === 'popular')>پربازدیدترین</option>
                        </select>
                    </div>
                </div>
            @break

            {{-- ════ مقالات ویژه ════ --}}
            @case('featured_posts')
                <div class="mb-4">
                    <label class="field-label">تعداد نمایش</label>
                    <input type="number" min="1" max="6"
                           class="field-input"
                           data-field="limit"
                           value="{{ $data['limit'] ?? 3 }}">
                    <p class="text-[10px] text-gray-400 mt-1">
                        مقاله‌های اخیر — مقاله اول به‌صورت بزرگ (hero) نمایش داده می‌شود.
                    </p>
                </div>
            @break

            {{-- ════ لیست مقالات (با صفحه‌بندی) ════ --}}
            @case('posts_list')
                <div class="mb-4">
                    <label class="field-label">تعداد مقاله در هر صفحه</label>
                    <input type="number" min="3" max="24"
                           class="field-input"
                           data-field="per_page"
                           value="{{ $data['per_page'] ?? 9 }}">
                    <p class="text-[10px] text-gray-400 mt-1">
                        این سکشن از ?page استفاده می‌کند. در هر صفحه فقط یک «لیست مقالات» توصیه می‌شود.
                    </p>
                </div>
            @break

            {{-- ════ پربازدیدترین مقالات ════ --}}
            @case('popular_posts')
                <div class="mb-4">
                    <label class="field-label">تعداد نمایش</label>
                    <input type="number" min="1" max="12"
                           class="field-input"
                           data-field="limit"
                           value="{{ $data['limit'] ?? 6 }}">
                    <p class="text-[10px] text-gray-400 mt-1">مرتب‌سازی بر اساس تعداد بازدید.</p>
                </div>
            @break

            {{-- ════ خبرنامه ════ --}}
            @case('newsletter')
                <div class="space-y-3 mb-4">
                    <div>
                        <label class="field-label">عنوان</label>
                        <input type="text"
                               class="field-input"
                               data-field="heading"
                               value="{{ $data['heading'] ?? 'عضویت در خبرنامه' }}">
                    </div>
                    <div>
                        <label class="field-label">توضیح</label>
                        <textarea class="field-input" rows="2"
                                  data-field="description">{{ $data['description'] ?? 'جدیدترین مقالات را در ایمیل خود دریافت کنید.' }}</textarea>
                    </div>
                    <div>
                        <label class="field-label">متن دکمه</label>
                        <input type="text"
                               class="field-input"
                               data-field="button_text"
                               value="{{ $data['button_text'] ?? 'عضویت' }}">
                    </div>
                </div>
            @break

            {{-- ════ HTML سفارشی ════ --}}
            @case('custom_html')
                <div class="mb-4">
                    <label class="field-label">کد HTML</label>
                    <textarea class="field-input"
                              data-field="html"
                              rows="8"
                              dir="ltr"
                              style="font-family: monospace; font-size: 0.8rem;"
                              placeholder="<div>...</div>">{{ $data['html'] ?? '' }}</textarea>
                    <p class="text-[10px] text-gray-400 mt-1">HTML به‌صورت مستقیم در صفحه رندر می‌شود.</p>
                </div>
            @break

        @endswitch

        {{-- ═══════ زمان‌بندی ═══════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-4 mt-4 border-t border-gray-200">
            <div>
                <label class="field-label">شروع نمایش (اختیاری)</label>
                <input type="datetime-local"
                       class="field-input"
                       data-schedule="starts_at"
                       value="{{ $section->starts_at?->format('Y-m-d\TH:i') }}">
            </div>
            <div>
                <label class="field-label">پایان نمایش (اختیاری)</label>
                <input type="datetime-local"
                       class="field-input"
                       data-schedule="ends_at"
                       value="{{ $section->ends_at?->format('Y-m-d\TH:i') }}">
            </div>
        </div>

        {{-- ═══════ دکمه ذخیره ═══════ --}}
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
            <span class="save-status text-gray-500"></span>
            <button type="button"
                    onclick="saveSection({{ $section->id }})"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
                ذخیره تغییرات
            </button>
        </div>

    </div>
</div>