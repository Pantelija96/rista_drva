<footer id="footer" class="ngo-footer border-0 m-0">
<div class="container container-xl-custom">
<div class="row g-5">
<div class="col-lg-4"><x-brand />
<p>{{ __('public.the_future_is_planted_today_2') }}</p>
<p class="ngo-footer-small">{{ __('public.connecting_education_people_and_nature') }}<br>{{ __('public.one_graduate_one_tree') }}</p></div>
<div class="col-6 col-lg-2">
<h2>{{ __('public.explore') }}</h2><a href="{{ route('home') }}">{{ __('public.home') }}</a><a href="{{ route('mission') }}">{{ __('public.our_mission_2') }}</a><a href="{{ route('join') }}">{{ __('public.get_involved_2') }}</a><a href="{{ route('green-trace') }}">{{ __('public.our_green_footprint') }}</a><a href="{{ route('gallery') }}">{{ __('public.gallery') }}</a><a href="{{ route('contact') }}">{{ __('public.contact') }}</a></div>
<div class="col-6 col-lg-3">
<h2>{{ __('public.contact') }}</h2><a href="mailto:eoecosync@gmail.com">eoecosync@gmail.com</a><a href="tel:+381606955554">0606955554</a><a href="{{ route('home') }}#podrzi-inicijativu">{{ __('public.support_the_initiative_2') }}</a><button class="ngo-text-link" data-demo-notice="{{ __('public.privacy_notice') }}">{{ __('public.privacy') }}</button></div>
<div class="col-lg-3">
<p class="ngo-footer-small ngo-digital-credit">{{ __('branding.digital_credit') }} <a href="https://s2d2.rs" target="_blank" rel="noopener noreferrer">S2D2 <i class="fas fa-arrow-right" aria-hidden="true"></i></a></p></div></div>
<section class="ngo-funding-statement" aria-labelledby="funding-heading"><h2 id="funding-heading">{{ __('branding.funding_heading') }}</h2><p lang="sr-Latn">{{ __('branding.funding_statement') }}</p></section>
<div class="ngo-footer-bottom"><span>© <span data-year></span> {{ __('public.ecosync_zelena_diploma_2') }}</span><span>{{ __('public.ecosync_the_future_is_planted_today') }}</span></div></div></footer>
