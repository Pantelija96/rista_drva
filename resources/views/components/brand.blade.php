<a class="ngo-brand" href="{{ route('home') }}" aria-label="{{ __('public.ecosync_home') }}">
@if(App\Support\BrandAssets::logoUrl())
<img class="ngo-brand-image" src="{{ App\Support\BrandAssets::logoUrl() }}" alt="EcoSync — Zelena diploma">
@else
<span class="ngo-logo-placeholder" aria-hidden="true">{{ __('public.e') }}</span><span><strong>{{ __('public.ecosync') }}</strong><small>{{ __('public.zelena_diploma') }}</small><span class="ngo-logo-note">{{ __('public.temporary_mark_awaiting_the_official_logo') }}</span></span>
@endif
</a>
