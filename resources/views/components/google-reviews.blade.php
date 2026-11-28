{{-- Customer reviews. Edit the $reviews list below with REAL Google reviews (copy name + text from the Google Business Profile). --}}
@php
    $googleUrl = 'https://www.google.com/maps/search/?api=1&query=Courtice+Home+Health+Care+1423+King+St+E+Courtice+ON';
    // Add up to 6. Example line (delete the // to use):
    // ['name' => 'Jane D.', 'text' => 'Exact words from the Google review.', 'when' => 'October 2026'],
    $reviews = [
    ];
@endphp
<section class="gr">
<style>
.gr{--gr-ink:#0d1e3b;--gr-muted:#566078;--gr-line:#e4e0f0;--gr-brand:#493174;background:#f6f4fc;padding:clamp(48px,6vw,80px) 0;font-family:"Outfit","Segoe UI",system-ui,sans-serif;color:var(--gr-ink)}
.gr .gr-wrap{max-width:1220px;margin:0 auto;padding:0 20px}
.gr h2{font-size:clamp(1.7rem,3.4vw,2.5rem);font-weight:600;line-height:1.15;margin:0 0 10px}
.gr .gr-sub{color:var(--gr-muted);max-width:56ch;margin:0}
.gr .gr-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px 32px;margin-bottom:32px}
.gr .gr-btn{display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:10px;font-weight:600;text-decoration:none;background:var(--gr-brand);color:#fff;border:2px solid var(--gr-brand)}
.gr .gr-btn.out{background:transparent;color:var(--gr-ink);border-color:var(--gr-line)}
.gr .gr-btn:hover{opacity:.92}
.gr .gr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
.gr .gr-card{background:#fff;border:1px solid var(--gr-line);border-radius:16px;padding:26px;display:flex;flex-direction:column;gap:14px}
.gr .gr-stars{display:flex;gap:3px;color:#f5a623}
.gr .gr-stars svg{width:20px;height:20px;fill:currentColor}
.gr .gr-card p{margin:0;line-height:1.65}
.gr .gr-who{margin-top:auto;font-weight:600}
.gr .gr-who small{display:block;color:var(--gr-muted);font-weight:400}
.gr .gr-src{margin-top:22px;color:var(--gr-muted);font-size:.92rem}
</style>
<div class="gr-wrap">
  <div class="gr-head">
    <div>
      <h2>What our customers say</h2>
      <p class="gr-sub">@if(count($reviews)) Real reviews from people we have helped in Courtice, Oshawa and Durham Region. @else See what customers say about Courtice Home Health Care on Google. @endif</p>
    </div>
    <a class="gr-btn {{ count($reviews) ? 'out' : '' }}" href="{{ $googleUrl }}" target="_blank" rel="noopener">@if(count($reviews)) Read all reviews on Google @else Find us on Google @endif</a>
  </div>
  @if(count($reviews))
  <div class="gr-grid">
    @foreach($reviews as $r)
    <figure class="gr-card" style="margin:0">
      <div class="gr-stars" role="img" aria-label="5 out of 5 stars">@for($i=0;$i<5;$i++)<svg viewBox="0 0 24 24"><path d="m12 2 3 6.9 7.5.7-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 8.9z"/></svg>@endfor</div>
      <blockquote style="margin:0;border:0;padding:0"><p>{{ $r['text'] }}</p></blockquote>
      <figcaption class="gr-who">{{ $r['name'] }}@if(!empty($r['when']))<small>{{ $r['when'] }}</small>@endif</figcaption>
    </figure>
    @endforeach
  </div>
  <p class="gr-src">Reviews are quoted from our Google Business Profile.</p>
  @endif
</div>
</section>
