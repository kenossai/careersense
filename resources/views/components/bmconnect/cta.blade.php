@props(['title', 'sub' => null])

<div class="bm-cta dark-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <x-bmconnect.section-title :sub="$sub" :title="$title" :center="true">{{ $slot }}</x-bmconnect.section-title>
                <div class="hero-body-btn justify-content-center wow fadeInUp" data-wow-delay="0.4s">
                    <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Become a member'])" :highlighted="true">Become a Member</x-bmconnect.button>
                    <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Find a mentor'])">Find a Mentor</x-bmconnect.button>
                    <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Partner with us'])">Partner With Us</x-bmconnect.button>
                </div>
            </div>
        </div>
    </div>
</div>
