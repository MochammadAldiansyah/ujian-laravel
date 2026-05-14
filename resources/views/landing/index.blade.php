<x-layouts.landing>
    <x-slot:title>Home</x-slot:title>

    {{-- Hero Section --}}
    <x-landing.hero />

    {{-- Services Bento Grid --}}
    <x-landing.services />

    {{-- About Section --}}
    <x-landing.about />

    {{-- Doctors Section --}}
    <x-landing.doctors :featuredDoctors="$featuredDoctors" />

    {{-- Testimonials Masonry --}}
    <x-landing.testimonials />

</x-layouts.landing>
