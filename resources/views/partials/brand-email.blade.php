@if(App\Support\BrandAssets::logoPath())
<p><img src="{{ $message->embed(App\Support\BrandAssets::logoPath()) }}" alt="EcoSync — Zelena diploma" width="200"></p>
@else
<p><strong>EcoSync</strong> · Zelena diploma</p>
@endif
