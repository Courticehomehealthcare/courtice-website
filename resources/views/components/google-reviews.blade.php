{{-- Google reviews: live from Google Places API (cached 24h). If the API key / place id are not set, or Google is unreachable,
     it falls back to the manual $reviews list below (or just a "Find us on Google" button). --}}
@php
    $googleUrl = 'https://www.google.com/maps/search/?api=1&query=Courtice+Home+Health+Care+1423+King+St+E+Courtice+ON';
    // Manual fallback (optional): ['name' => 'Jane D.', 'text' => 'Exact words.', 'when' => 'October 2026', 'rating' => 5],
    $reviews = [
    ];
    $rating = null; $total = null;
    $gKey = config('googleplaces.key'); $gId = config('googleplaces.place_id');
    if ($gKey && $gId) {
        $ck = 'google_reviews_v1_' . md5($gId);
        $payload = \Illuminate\Support\Facades\Cache::get($ck);
        if ($payload === null) {
            $payload = ['ok' => false];
            try {
                $resp = \Illuminate\Support\Facades\Http::timeout(6)
                    ->withHeaders(['X-Goog-Api-Key' => $gKey, 'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri,reviews'])
                    ->get('https://places.googleapis.com/v1/places/' . $gId);
                if ($resp->successful()) { $payload = ['ok' => true, 'data' => $resp->json()]; }
            } catch (\Throwable $e) { }
            \Illuminate\Support\Facades\Cache::put($ck, $payload, $payload['ok'] ? 86400 : 900);
        }
        if (!empty($payload['ok'])) {
            $d = $payload['data'];
            $rating = $d['rating'] ?? null; $total = $d['userRatingCount'] ?? null;
            if (!empty($d['googleMapsUri'])) { $googleUrl = $d['googleMapsUri']; }
            $live = [];
            foreach (($d['reviews'] ?? []) as $rv) {
                $txt = $rv['text']['text'] ?? ($rv['originalText']['text'] ?? '');
                if (trim($txt) === '') { continue; }
                $live[] = ['name' => $rv['authorAttribution']['displayName'] ?? 'Google user', 'text' => $txt,
                           'when' => $rv['relativePublishTimeDescription'] ?? '', 'rating' => (int) ($rv['rating'] ?? 5)];
            }
            if (count($live)) { $reviews = $live; }
        }
    }
@endphp
<section class="gr">
<style>
.gr{--gr-ink:#0d1e3b;--gr-muted:#566078;--gr-line:#e4e0f0;--gr-brand:#493174;background:#f6f4fc;padding:clamp(48px,6vw,80px) 0;font-family:"Outfit","Segoe UI",system-ui,sans-serif;color:var(--gr-ink)}
.gr .gr-wrap{max-width:1220px;margin:0 auto;padding:0 20px}
.gr h2{font-size:clamp(1.7rem,3.4vw,2.5rem);font-weight:600;line-height:1.15;margin:0 0 10px}
.gr .gr-sub{color:var(--gr-muted);max-width:56ch;margin:0}
.gr .gr-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px 32px;margin-bottom:32px}
.gr .gr-sum{display:flex;align-items:center;gap:10px;margin:0 0 10px;font-weight:600}
.gr .gr-sum b{font-size:1.5rem}
.gr .gr-btn{display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:10px;font-weight:600;text-decoration:none;background:var(--gr-brand);color:#fff;border:2px solid var(--gr-brand)}
.gr .gr-btn.out{background:transparent;color:var(--gr-ink);border-color:var(--gr-line)}
.gr .gr-btn:hover{opacity:.92}
.gr .gr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
.gr .gr-card{background:#fff;border:1px solid var(--gr-line);border-radius:16px;padding:26px;display:flex;flex-direction:column;gap:14px}
.gr .gr-stars{display:flex;gap:3px;color:#f5a623}
.gr .gr-stars svg{width:20px;height:20px;fill:currentColor}
.gr .gr-stars svg.off{color:#d9d6e6}
.gr .gr-card p{margin:0;line-height:1.65;display:-webkit-box;-webkit-line-clamp:6;-webkit-box-orient:vertical;overflow:hidden}
.gr .gr-who{margin-top:auto;font-weight:600}
.gr .gr-who small{display:block;color:var(--gr-muted);font-weight:400}
.gr .gr-src{margin-top:22px;color:var(--gr-muted);font-size:.92rem}
</style>
<div class="gr-wrap">
  <div class="gr-head">
    <div>
      @if($rating)<div class="gr-sum"><b>{{ number_format($rating, 1) }}</b><span class="gr-stars" role="img" aria-label="{{ number_format($rating, 1) }} out of 5 stars">@for($i=1;$i<=5;$i++)<svg viewBox="0 0 24 24" class="{{ $i <= round($rating) ? '' : 'off' }}"><path d="m12 2 3 6.9 7.5.7-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 8.9z"/></svg>@endfor</span>@if($total)<span>{{ number_format($total) }} Google reviews</span>@endif</div>@endif
      <h2>What our customers say</h2>
      <p class="gr-sub">@if(count($reviews)) Real reviews from people we have helped in Courtice, Oshawa and Durham Region. @else See what customers say about Courtice Home Health Care on Google. @endif</p>
    </div>
    <a class="gr-btn {{ count($reviews) ? 'out' : '' }}" href="{{ $googleUrl }}" target="_blank" rel="noopener">@if(count($reviews)) Read all reviews on Google @else Find us on Google @endif</a>
  </div>
  @if(count($reviews))
  <div class="gr-grid">
    @foreach($reviews as $r)
    <figure class="gr-card" style="margin:0">
      <div class="gr-stars" role="img" aria-label="{{ $r['rating'] ?? 5 }} out of 5 stars">@for($i=1;$i<=5;$i++)<svg viewBox="0 0 24 24" class="{{ $i <= ($r['rating'] ?? 5) ? '' : 'off' }}"><path d="m12 2 3 6.9 7.5.7-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 8.9z"/></svg>@endfor</div>
      <blockquote style="margin:0;border:0;padding:0"><p>{{ $r['text'] }}</p></blockquote>
      <figcaption class="gr-who">{{ $r['name'] }}@if(!empty($r['when']))<small>{{ $r['when'] }}</small>@endif</figcaption>
    </figure>
    @endforeach
  </div>
  <p class="gr-src">Reviews from Google.</p>
  @endif
</div>
</section>