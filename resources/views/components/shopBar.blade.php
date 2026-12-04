@php
    $hcLink = function (array $l) {
        if (!empty($l['service'])) return service_url($l['service']);
        return route('collections', ['tag' => implode(',', $l['tags'])]);
    };
    $hcAll = fn($tag) => route('collections', ['tag' => $tag]);
    $hcPromo = function ($u) {
        if (str_starts_with($u, 'service:')) return service_url(substr($u, 8));
        return url($u);
    };
@endphp
<div class="hc-shopbar" aria-label="Shop categories">
    <div class="hc-shopbar__in">
        <ul class="hc-shopbar__list">
            @foreach(config('shop_menu.groups') as $g)
            <li class="hc-sb">
                <a class="hc-sb__top" href="{{ isset($g['columns'][0]['all']) && count($g['columns']) === 1 ? $hcAll($g['columns'][0]['all']) : route('collections') }}">
                    {{ $g['label'] }}@if(!empty($g['badge']))<span class="hc-sb__badge">{{ $g['badge'] }}</span>@endif
                </a>
                <div class="hc-sb__panel">
                    <div class="hc-sb__cols">
                        @foreach($g['columns'] as $c)
                        <div class="hc-sb__col">
                            @if(!empty($c['all']))
                                <a class="hc-sb__title" href="{{ $hcAll($c['all']) }}">{{ $c['title'] }}</a>
                            @else
                                <span class="hc-sb__title">{{ $c['title'] }}</span>
                            @endif
                            <ul>
                                @foreach($c['links'] as $l)
                                <li><a href="{{ $hcLink($l) }}">{{ $l['label'] }}@if(($l['badge'] ?? '') === 'try')<span class="hc-sb__try">Try at our store</span>@endif</a></li>
                                @endforeach
                                @if(!empty($c['all']))
                                <li class="hc-sb__more"><a href="{{ $hcAll($c['all']) }}">View all</a></li>
                                @endif
                            </ul>
                        </div>
                        @endforeach
                    </div>
                    @if(!empty($g['promo']))
                    <div class="hc-sb__promo">
                        <strong>{{ $g['promo']['title'] }}</strong>
                        <p>{{ $g['promo']['text'] }}</p>
                        <a href="{{ $hcPromo($g['promo']['url']) }}">{{ $g['promo']['cta'] }} &rarr;</a>
                    </div>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
        <a class="hc-shopbar__call" href="tel:+19057210004">Call to order: (905) 721-0004</a>
    </div>
</div>
