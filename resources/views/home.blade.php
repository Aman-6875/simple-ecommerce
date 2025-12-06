@extends('layouts.app')

@section('title', 'Home - ' . ($settings->site_name ?? 'Simple Ecommerce'))

@section('content')
    <!-- Hero Slider -->
    <section class="relative overflow-hidden mb-6 rounded-lg md:rounded-xl shadow-lg group hero-slider" x-data="{
                         activeSlide: 0,
                         slides: [
                            @foreach(\App\Models\Banner::where('is_active', true)->orderBy('sort_order')->get() as $banner)
                                 {
                                    img: '{{ \Illuminate\Support\Facades\Storage::url($banner->image) }}',
                                    title: '{{ $banner->title }}',
                                    text: '{{ $banner->text }}'
                                 },
                            @endforeach
                         ],
                         autoPlay() {
                                     setInterval(() => {
                                         this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                                     }, 5000);
                                 }
                             }" x-init="autoPlay()">
        <style>
            .hero-slider {
                height: 280px;
                margin-left: 0.5rem;
                margin-right: 0.5rem;
            }
            @media (min-width: 768px) {
                .hero-slider {
                    height: 400px;
                    margin-left: 0;
                    margin-right: 0;
                }
            }
        </style>

        <!-- Slides -->
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out" x-show="activeSlide === index"
                x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
                x-transition:leave-end="opacity-0">

                <!-- Background Image -->
                <div class="absolute inset-0 bg-cover bg-center" :style="`background-image: url('${slide.img}')`"></div>

                <!-- Overlay Gradient -->
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-transparent"></div>

                <!-- Content -->
                <div class="relative h-full flex items-center px-4 sm:px-8 md:px-20">
                    <div class="max-w-xl text-white">
                        <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold mb-2 md:mb-4 leading-tight tracking-tight shadow-sm"
                            x-text="slide.title"></h1>
                        <p class="text-sm sm:text-base md:text-xl mb-4 md:mb-8 opacity-90 shadow-sm" x-text="slide.text"></p>
                        <a href="{{ route('products.index') }}"
                            class="inline-block px-4 py-2 sm:px-6 sm:py-3 md:px-8 md:py-3 bg-primary-600 hover:bg-primary-700 text-white text-sm sm:text-base font-bold rounded-full transition transform hover:scale-105 shadow-md border-2 border-transparent">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>
        </template>

        <!-- Navigation Dots -->
        <div class="absolute bottom-5 left-1/2 transform -translate-x-1/2 flex space-x-3">
            <template x-for="(slide, index) in slides" :key="index">
                <button type="button" @click="activeSlide = index"
                    class="w-3 h-3 rounded-full transition-all duration-300 border border-white/50"
                    :class="activeSlide === index ? 'bg-white w-8' : 'bg-white/30 hover:bg-white/50'">
                </button>
            </template>
        </div>

        <!-- Arrows (Desktop Only) -->
        <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1"
            class="hidden md:block absolute left-4 top-1/2 transform -translate-y-1/2 p-2 rounded-full bg-black/20 text-white hover:bg-black/40 transition opacity-0 group-hover:opacity-100 focus:outline-none">
            <i class="fas fa-chevron-left text-xl"></i>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % slides.length"
            class="hidden md:block absolute right-4 top-1/2 transform -translate-y-1/2 p-2 rounded-full bg-black/20 text-white hover:bg-black/40 transition opacity-0 group-hover:opacity-100 focus:outline-none">
            <i class="fas fa-chevron-right text-xl"></i>
        </button>
    </section>

    <!-- Categories Grid (Simulated) -->
    <section class="mb-4 category-section">
        <h2
            style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; border-left: 4px solid var(--color-primary); padding-left: 0.75rem;">
            Top Categories</h2>
        @php
            $categories = \App\Models\Category::where('is_active', true)->take(8)->get();
        @endphp
        <div class="category-grid">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                    @if($category->image_url)
                        <img src="{{ Storage::url($category->image_url) }}" alt="{{ $category->title }}"
                            style="width: 40px; height: 40px; object-fit: contain; margin-bottom: 0.5rem;">
                    @else
                        <!-- Fallback Icons based on name or generic -->
                        <i class="fas fa-leaf" style="font-size: 1.75rem; color: var(--color-primary); margin-bottom: 0.5rem;"></i>
                    @endif
                    <div style="font-weight: 600; font-size: 0.875rem;">{{ $category->title }}</div>
                </a>
            @endforeach
        </div>
        <style>
            .category-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
                padding: 0 0.5rem;
            }
            .category-card {
                background: #fff;
                padding: 1rem;
                border-radius: var(--radius-sm);
                text-align: center;
                border: 1px solid var(--color-border);
                cursor: pointer;
                transition: 0.2s;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                color: inherit;
                text-decoration: none;
                min-height: 100px;
            }
            .category-card:hover {
                border-color: var(--color-primary);
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            }
            @media (min-width: 640px) {
                .category-grid {
                    grid-template-columns: repeat(3, 1fr);
                    gap: 1rem;
                    padding: 0;
                }
                .category-card {
                    padding: 1.25rem;
                }
                .category-card img,
                .category-card i {
                    width: 50px !important;
                    height: 50px !important;
                    font-size: 2rem !important;
                }
                .category-card div {
                    font-size: 1rem !important;
                }
            }
            @media (min-width: 768px) {
                .category-grid {
                    grid-template-columns: repeat(4, 1fr);
                }
            }
        </style>
    </section>

    <section class="mt-4">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2
                style="font-size: 1.5rem; font-weight: 700; border-left: 4px solid var(--color-primary); padding-left: 0.75rem;">
                Our Products</h2>
            <a href="{{ route('products.index') }}" style="color: var(--color-primary); font-weight: 600;">View All</a>
        </div>

        <livewire:home-product-feed />
    </section>
@endsection