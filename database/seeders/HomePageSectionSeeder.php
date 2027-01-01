<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomePageSection;

class HomePageSectionSeeder extends Seeder
{
    public function run(): void
    {
        HomePageSection::truncate();

        /*
        |--------------------------------------------------------------------------
        | Hero Slider
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'اسلایدر اصلی',
            'slug' => 'hero-slider',
            'type' => 'hero_slider',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'slides' => [
                    [
                        'title' => 'دنیای تکنولوژی',
                        'subtitle' => 'جدیدترین گجت‌ها را اینجا پیدا کنید',
                        'image' => '/images/hero/slide1.jpg',
                        'link' => '/products'
                    ],
                    [
                        'title' => 'تخفیف ویژه',
                        'subtitle' => 'تا ۳۰٪ تخفیف روی محصولات منتخب',
                        'image' => '/images/hero/slide2.jpg',
                        'link' => '/products'
                    ],
                ]
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | Promo Banners
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'بنرها',
            'slug' => 'promo-banners',
            'type' => 'banner',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'banners' => [
                    [
                        'title' => 'لپ تاپ',
                        'image' => '/images/banners/laptop.jpg',
                        'link' => '/category/laptop'
                    ],
                    [
                        'title' => 'موبایل',
                        'image' => '/images/banners/mobile.jpg',
                        'link' => '/category/mobile'
                    ],
                    [
                        'title' => 'هدفون',
                        'image' => '/images/banners/headphone.jpg',
                        'link' => '/category/headphone'
                    ]
                ]
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | Latest Products
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'جدیدترین محصولات',
            'slug' => 'latest-products',
            'type' => 'product_slider',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'sort' => 'latest',
                'limit' => 8
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | Popular Products
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'محبوب‌ترین محصولات',
            'slug' => 'popular-products',
            'type' => 'product_slider',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'sort' => 'popular',
                'limit' => 8
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | Categories Grid
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'دسته‌بندی‌ها',
            'slug' => 'categories-grid',
            'type' => 'category_grid',
            'sort_order' => 5,
            'is_active' => true,
            'data' => [
                'limit' => 8
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | Blog Posts
        |--------------------------------------------------------------------------
        */

        HomePageSection::create([
            'title' => 'آخرین مقالات',
            'slug' => 'latest-posts',
            'type' => 'post_slider',
            'sort_order' => 6,
            'is_active' => true,
            'data' => [
                'limit' => 6
            ]
        ]);
    }
}
