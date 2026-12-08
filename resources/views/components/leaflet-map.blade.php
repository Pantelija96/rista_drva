@props([
    'id' => null, 'markers' => null, 'center' => null, 'zoom' => null,
    'editable' => false, 'filters' => true, 'clustering' => true,
    'fitToMarkers' => true, 'categories' => ['school', 'tree', 'adopted', 'group'],
])
@php
    $mapId = $id ?? 'map-'.Illuminate\Support\Str::uuid();
    $explorer = $filters && !$editable;
    $settings = [
        'tileUrl' => config('maps.tile_url'), 'attribution' => config('maps.attribution'),
        'center' => $center ?? ['lat' => config('maps.latitude'), 'lng' => config('maps.longitude')],
        'zoom' => $zoom ?? config('maps.zoom'), 'maxZoom' => config('maps.max_zoom'),
        'markers' => $markers, 'url' => route('map.markers'), 'editable' => $editable,
        'clustering' => $clustering, 'fitToMarkers' => $fitToMarkers, 'categories' => $categories,
        'labels' => __('map'),
    ];
@endphp
<div @class(['ecosync-map-container', 'ecosync-map-explorer'=>$explorer, 'ecosync-map-compact'=>!$explorer]) data-leaflet-map>
    <script type="application/json" data-map-settings>{!! Illuminate\Support\Js::encode($settings) !!}</script>
    @if ($explorer)
    <div class="ngo-map-toolbar" role="group" aria-label="{{ __('public.map_filters') }}">
        <div><label for="{{ $mapId }}-search">{{ __('map.search') }}</label><input id="{{ $mapId }}-search" type="search" class="form-control" data-map-search placeholder="{{ __('map.search_placeholder') }}"></div>
        <div><label for="{{ $mapId }}-status">{{ __('map.status') }}</label><select id="{{ $mapId }}-status" class="form-select" data-map-filter="adoption_status"><option value="">{{ __('public.all_statuses') }}</option><option value="available">{{ __('public.available') }}</option><option value="adopted">{{ __('public.adopted') }}</option><option value="unavailable">{{ __('public.unavailable') }}</option></select></div>
        <span data-map-count role="status"></span>
    </div>
    <details class="ngo-map-more" open><summary><i class="fas fa-sliders" aria-hidden="true"></i> {{ __('map.more') }}</summary>
    <div class="ngo-map-additional" role="group" aria-label="{{ __('map.more') }}">
        <label>{{ __('public.show') }}<select class="form-select" data-map-filter="category"><option value="">{{ __('map.all') }}</option><option value="school">{{ __('public.schools') }}</option><option value="tree">{{ __('public.individual_trees') }}</option><option value="adopted">{{ __('public.adopted_trees') }}</option><option value="group">{{ __('public.tree_groups') }}</option></select></label>
        <label>{{ __('public.city_municipality') }}<select class="form-select" data-map-filter="city"><option value="">{{ __('public.all_cities_municipalities') }}</option></select></label>
        <label>{{ __('public.school') }}<select class="form-select" data-map-filter="school_id"><option value="">{{ __('public.all_schools') }}</option></select></label>
        <label>{{ __('public.graduating_class') }}<select class="form-select" data-map-filter="graduation_year"><option value="">{{ __('public.all_graduating_classes') }}</option></select></label>
        <label>{{ __('public.tree_species') }}<select class="form-select" data-map-filter="species_id"><option value="">{{ __('public.all_species') }}</option></select></label>
    </div>
    </details>
    <div class="ngo-map-actions"><button type="button" class="ngo-text-link" data-map-reset>{{ __('flows.reset') }}</button><button type="button" class="ngo-text-link" data-map-clear>{{ __('flows.clear') }}</button><span data-map-active class="ngo-small" role="status"></span><a href="#{{ $mapId }}-detail" data-map-selection-link hidden>{{ __('map.view_details') }}</a></div>
    @endif
    <div @class(['ngo-map-content', 'ngo-map-layout'=>$explorer])>
        <div class="ngo-map-main">
            <div class="ngo-map ecosync-real-map">
                <div id="{{ $mapId }}" class="ecosync-leaflet-map" aria-label="{{ $editable ? __('public.choose_a_confirmed_location') : __('public.map_of_confirmed_locations') }}" role="region" wire:ignore></div>
            </div>
            <p data-map-status role="status" @class(['ecosync-sr-only'=>!$explorer && !$editable])>{{ __('public.loading_map') }}</p>
            @if($explorer)
            <div class="ngo-map-legend"><span><b></b><i class="fas fa-tree" aria-hidden="true"></i> {{ __('map.available') }}</span><span><b class="is-adopted"></b><i class="fas fa-heart" aria-hidden="true"></i> {{ __('map.adopted') }}</span><span><i class="fas fa-school" aria-hidden="true"></i> {{ __('map.school') }}</span><span><i class="fas fa-layer-group" aria-hidden="true"></i> {{ __('map.group') }}</span></div>
            @if($explorer)<div class="ngo-map-explainer"><h2>{{ __('map.explainer_title') }}</h2><p>{{ __('map.explainer') }}</p></div>@endif
            <p class="ngo-small">{{ __('public.a_group_s_declared_count_includes_its_individual_trees') }}</p>
            @endif
        </div>
        @if($explorer)
        <aside class="ngo-tree-sidebar" aria-label="{{ __('map.list') }}"><h2>{{ __('map.list') }}</h2><div data-map-links class="ngo-tree-list"></div><p data-map-empty hidden>{{ __('map.empty') }}</p></aside>
        @elseif(!$editable)
        <div data-map-links class="ngo-map-results"></div>
        @endif
    </div>
    @unless($editable)
    <section id="{{ $mapId }}-detail" data-map-preview class="ngo-tree-detail" aria-label="{{ __('map.selection') }}" aria-live="polite" tabindex="-1" hidden></section>
    @endunless
    <noscript><p>{{ __('public.enable_javascript_to_use_the_interactive_map_you_can') }}</p></noscript>
</div>
