{{-- ইকমার্স হোমপেজ লেআউট - অপ্টিমাইজড সেকশন অর্ডার --}}
@extends('layouts.app')

@section('title', 'হোম - ইকমার্স স্টোর')

@section('content')
<!-- Above the Fold - সর্বোচ্চ প্রাধান্য -->
{{-- ১. হিরো ব্যানার - প্রথম ইমপ্রেশন --}}
@include('frontend.sections.hero_banner')

{{-- ২. সার্ভিস ফিচারস - ট্রাস্ট বিল্ডিং --}}
@include('frontend.sections.service_features')

<!-- Core Content - কোর কন্টেন্ট -->
{{-- ৩. ফিচার্ড ক্যাটাগরিস - নেভিগেশন --}}
@include('frontend.sections.featured_categories')

{{-- ৪. ফিচার্ড প্রোডাক্টস - মূল পণ্য --}}
@include('frontend.sections.featured_products')

{{-- ৫. ফ্ল্যাশ সেল - আর্জেন্ট সেল --}}
@include('frontend.sections.flash_sale')

<!-- Trust Building - ট্রাস্ট বিল্ডিং -->
{{-- ৬. ফিচার্ড ব্র্যান্ডস - ব্র্যান্ড ট্রাস্ট --}}
@include('frontend.sections.featured_brands')

{{-- ৭. কাউন্টার - সোশ্যাল প্রুফ --}}
@include('frontend.sections.counter')

<!-- Additional Content - অতিরিক্ত কন্টেন্ট (লেজি লোড) -->
@php
$additionalSections = [
    'top_selling_products',
    'best_selling_products', 
    'recent_viewed'
];
@endphp

@isset($showAdditionalContent)
    {{-- ৮. টপ সেলিং প্রোডাক্টস --}}
    @include('frontend.sections.top_selling_products')
    
    {{-- ৯. বেস্ট সেলিং প্রোডাক্টস --}}
    @include('frontend.sections.best_selling_products')
    
    {{-- ১০. রিসেন্ট ভিউড --}}
    @include('frontend.sections.recent_viewed')
@endisset

<!-- Promotional Content - প্রমোশনাল কন্টেন্ট -->
@isset($showPromotionalContent)
    {{-- ১১. ব্যানার --}}
    @include('frontend.sections.banner')
    
    {{-- ১২. প্রোমো ব্যানার --}}
    @include('frontend.sections.promo_banner')
    
    {{-- ১৩. অফার --}}
    @include('frontend.sections.offer')
@endisset

<!-- Optional Content - ঐচ্ছিক কন্টেন্ট -->
@isset($showOptionalContent)
    {{-- ১৪. আউট আস (ঐচ্ছিক) --}}
    @if(config('homepage.show_about_us'))
        @include('frontend.sections.about_us')
    @endif
    
    {{-- ১৫. কোট (ঐচ্ছিক) --}}
    @if(config('homepage.show_testimonials'))
        @include('frontend.sections.quote')
    @endif
@endisset

<!-- Hidden/Unused Sections - এগুলো বর্তমানে ব্যবহার করা হচ্ছে না -->
{{-- 
@include('frontend.sections.brand_showcase')
@include('frontend.sections.category_products')
@include('frontend.sections.category_showcase')
@include('frontend.sections.collection')
@include('frontend.sections.feature')
@include('frontend.sections.services')
--}}

@endsection

@push('styles')
<style>
/* সেকশন অনুযায়ী অপ্টিমাইজেশন */
.hero-section { 
    min-height: 500px; 
    animation: fadeIn 0.8s ease-in;
}

.service-features { 
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

/* লেজি লোডিং অ্যানিমেশন */
.lazy-section {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.lazy-section.loaded {
    opacity: 1;
    transform: translateY(0);
}

/* মোবাইল অপ্টিমাইজেশন */
@media (max-width: 768px) {
    .additional-sections {
        display: none;
    }
    
    .promotional-sections {
        order: 99;
    }
}

/* পারফরম্যান্স অপ্টিমাইজেশন */
.section-container {
    contain: layout style paint;
}

.product-card {
    will-change: transform;
}
</style>
@endpush

@push('scripts')
<script>
// লেজি লোডিং ইমপ্লিমেন্টেশন
document.addEventListener('DOMContentLoaded', function() {
    // ইন্টারসেকশন অবজারভার ফর লেজি লোডিং
    const lazySections = document.querySelectorAll('.lazy-section');
    
    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('loaded');
                    sectionObserver.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.1
        });
        
        lazySections.forEach(section => {
            sectionObserver.observe(section);
        });
    } else {
        // ফলব্যাক ফর ওল্ডার ব্রাউজার
        lazySections.forEach(section => {
            section.classList.add('loaded');
        });
    }
    
    // স্ক্রল পারফরম্যান্স অপ্টিমাইজেশন
    let ticking = false;
    function updateScrollProgress() {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                // স্ক্রল প্রোগ্রেস আপডেট
                ticking = false;
            });
            ticking = true;
        }
    }
    
    window.addEventListener('scroll', updateScrollProgress);
    
    // প্রি-লোডিং ক্রিটিক্যাল রিসোর্সেস
    preloadCriticalResources();
});

function preloadCriticalResources() {
    // ক্রিটিক্যাল ইমেজ প্রি-লোডিং
    const criticalImages = [
        '/images/hero-banner.jpg',
        '/images/featured-categories.jpg'
    ];
    
    criticalImages.forEach(src => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'image';
        link.href = src;
        document.head.appendChild(link);
    });
}

// এনালিটিক্স ট্র্যাকিং
function trackSectionView(sectionName) {
    if (typeof gtag !== 'undefined') {
        gtag('event', 'section_view', {
            'section_name': sectionName,
            'page': 'homepage'
        });
    }
}

// সেকশন ভিউ ট্র্যাকিং
const sections = document.querySelectorAll('[data-section-name]');
const sectionTracker = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const sectionName = entry.target.dataset.sectionName;
            trackSectionView(sectionName);
            sectionTracker.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

sections.forEach(section => {
    sectionTracker.observe(section);
});
</script>
@endpush
