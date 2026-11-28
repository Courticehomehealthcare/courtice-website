@extends('layouts.layout3')
@section('title', 'Courtice Home Health Care')
@php
    $css = '';
    $tel = 'tel:+19057210004';
    $aboutPhoto = (isset($aboutCarousels) && $aboutCarousels->count() && !empty($aboutCarousels->first()->image_url))
        ? asset($aboutCarousels->first()->image_url)
        : asset('assets/images/main.png');
    $heroImg = $aboutPhoto;
    $faqs = [
        ['Where is your store?', '1423 King St E, Unit 5, Courtice, Ontario. We serve Courtice, Oshawa, Bowmanville, Whitby and the rest of Durham Region.'],
        ['What are your hours?', 'Monday to Friday 9 am to 5 pm, Saturday 11 am to 2 pm, closed Sunday.'],
        ['Can I rent medical equipment?', 'Yes. We rent hospital beds, wheelchairs, walkers and Medela breast pumps. Call (905) 721-0004 to reserve.'],
        ['Can I try a product before I buy?', 'Yes. Visit the store and our team will help you sit in, test and size the right product.'],
        ['Why can I not buy some products online?', 'Larger items such as wheelchairs, lift chairs and hospital beds are chosen in store so our team can fit them to you. Smaller items can be ordered online.'],
        ['Can you help with funding or insurance?', 'Yes. Our team can guide you through the paperwork for programs such as ADP and other eligible coverage.'],
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ];
@endphp
@section('content')
<style>
.hp{--bg:#fff;--surface:#f6f4fc;--ink:#0d1e3b;--muted:#566078;--line:#e4e0f0;--brand:#493174;--teal:#00bdd6;--teal-text:#00788a;--teal-tint:#e3f6fa;font-family:"Outfit","Segoe UI",system-ui,sans-serif;color:var(--ink);font-size:17px;line-height:1.65;background:var(--bg)}
.hp *{box-sizing:border-box}
.hp h1,.hp h2,.hp h3{font-family:"Outfit","Segoe UI",system-ui,sans-serif;line-height:1.15;margin:0;color:var(--ink);text-wrap:balance}
.hp p{margin:0}.hp a{color:inherit}
.hp svg.i{width:1.25em;height:1.25em;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.hp .wrap{width:100%;max-width:1220px;margin-inline:auto;padding-inline:20px}
.hp .sec{padding-block:clamp(48px,6vw,80px)}.hp .tint{background:var(--surface)}
.hp .sec-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px 32px;flex-wrap:wrap;margin-bottom:clamp(28px,4vw,48px)}
.hp .sec-head h2,.hp .two h2{font-size:clamp(1.7rem,3.4vw,2.5rem);font-weight:600}
.hp .sec-head p{color:var(--muted);max-width:52ch;margin-top:10px}
.hp .btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;border-radius:10px;font-weight:600;font-size:1rem;text-decoration:none;border:2px solid transparent}
.hp .btn.primary{background:var(--brand);color:#fff}.hp .btn.primary:hover{background:#382458}
.hp .btn.outline{border-color:var(--line);color:var(--ink);background:transparent}.hp .btn.outline:hover{border-color:var(--brand)}
.hp .btn.small{padding:10px 16px;font-size:.95rem}
.hp a:focus-visible,.hp summary:focus-visible{outline:3px solid var(--teal);outline-offset:3px}
.hp .link{color:var(--teal-text);font-weight:600;text-decoration:none;display:inline-flex;gap:8px;align-items:center}.hp .link:hover{text-decoration:underline}
.hp .hero{padding-block:clamp(40px,7vw,96px)}
.hp .hero .wrap{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(28px,5vw,72px);align-items:center}
.hp .badge{display:inline-flex;align-items:center;gap:8px;font-size:.88rem;font-weight:500;color:var(--muted);border:1px solid var(--line);padding:7px 14px;border-radius:999px;margin-bottom:24px}
.hp .hero h1{font-size:clamp(2.2rem,5.2vw,3.9rem);font-weight:700;letter-spacing:-.01em}
.hp .hero h1 em{font-style:normal;color:var(--teal-text)}
.hp .lead{font-size:1.15rem;color:var(--muted);max-width:54ch;margin-top:22px}
.hp .cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:34px}
.hp .photo{border-radius:18px;overflow:hidden;aspect-ratio:5/4;background:var(--surface)}
.hp .photo img{width:100%;height:100%;object-fit:cover;display:block}
@media(max-width:860px){.hp .hero .wrap{grid-template-columns:1fr}}
.hp .hbanner{position:relative;border-radius:18px;overflow:hidden;aspect-ratio:5/4;background:var(--surface)}
.hp .hb-slide{position:absolute;inset:0;opacity:0;transition:opacity .7s ease}
.hp .hb-slide.on{opacity:1}
.hp .hb-slide img{width:100%;height:100%;object-fit:cover;display:block}
.hp .hb-dots{position:absolute;left:0;right:0;bottom:12px;display:flex;justify-content:center;gap:8px}
.hp .hb-dot{width:10px;height:10px;border-radius:50%;border:0;padding:0;background:rgba(255,255,255,.65);box-shadow:0 0 0 1px rgba(0,0,0,.25);cursor:pointer}
.hp .hb-dot.on{background:var(--brand);box-shadow:0 0 0 2px #fff}
.hp .res-img{display:block;aspect-ratio:16/10;border-radius:12px;overflow:hidden;background:var(--surface);margin-bottom:16px}
.hp .res-img img{width:100%;height:100%;object-fit:cover;display:block}
.hp .res a{padding-top:0;border-top:0}
.hp .res strong{margin-top:2px}
.hp .res a{border-top:0 !important;padding-top:0 !important}

.hp .split{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(28px,5vw,80px);align-items:start}
.hp .split .side-p{color:var(--muted);margin:14px 0 24px;max-width:38ch}
.hp .visit-sec{border-top:1px solid var(--line)}
.hp .res .res-meta{display:block;font-style:normal;color:var(--muted);font-size:.9rem;margin:2px 0 6px}
@media(max-width:860px){.hp .split{grid-template-columns:1fr}}

.hp .hbn{padding-top:clamp(20px,3vw,36px)}
.hp .hbn .hbanner{aspect-ratio:3/1;border-radius:18px;background:#fff;box-shadow:0 10px 30px rgba(46,42,79,.10)}
.hp .hbn .hb-slide a{display:block;width:100%;height:100%}
.hp .hbn .hb-slide img{object-fit:cover}
.hp .hb-arrow{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:rgba(255,255,255,.92);color:var(--brand);display:grid;place-items:center;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.18);z-index:2}
.hp .hb-arrow:hover{background:#fff}
.hp .hb-prev{left:14px}.hp .hb-next{right:14px}
.hp .hb-arrow .i{width:22px;height:22px}
@media(max-width:700px){.hp .hbn .hb-slide img{object-fit:contain}.hp .hb-arrow{width:34px;height:34px}.hp .hb-prev{left:8px}.hp .hb-next{right:8px}}
.hp .hero-intro{padding-block:clamp(36px,5vw,72px)}
.hp .hero-intro .wrap{align-items:end}
.hp .hero-intro h1{font-size:clamp(2rem,4.2vw,3.2rem)}
.hp .hero-intro .lead{margin-top:0}
.hp .hero-intro .cta{margin-top:24px}

.hp .hs{padding-top:clamp(20px,3vw,36px)}
.hp .hs-box{position:relative;border-radius:22px;overflow:hidden;background:#f3effa;box-shadow:0 10px 30px rgba(46,42,79,.10)}
.hp .hs-stage{display:grid}
.hp .hs-slide{grid-area:1/1;display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);opacity:0;visibility:hidden;transition:opacity .6s ease,visibility .6s}
.hp .hs-slide.on{opacity:1;visibility:visible}
.hp .hs-text{padding:clamp(24px,4vw,56px) clamp(22px,3.5vw,52px) 96px;display:flex;flex-direction:column;justify-content:center;align-items:flex-start}
.hp .hs-eye{margin:0 0 12px;font-weight:600;font-size:.95rem;color:var(--brand);letter-spacing:.01em}
.hp .hs-text h2{font-size:clamp(1.9rem,3.6vw,3.1rem);font-weight:700;color:var(--brand);letter-spacing:-.01em}
.hp .hs-p{margin:16px 0 26px;color:var(--muted);font-size:1.1rem;max-width:44ch}
.hp .hs-img{position:relative;min-height:clamp(300px,32vw,460px)}
.hp .hs-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.hp .hs-ctl{position:absolute;left:clamp(22px,3.5vw,52px);bottom:26px;display:flex;align-items:center;gap:10px;z-index:2}
.hp .hs-arrow{width:36px;height:36px;border:0;background:transparent;color:var(--brand);display:grid;place-items:center;cursor:pointer;border-radius:50%}
.hp .hs-arrow:hover{background:rgba(73,49,116,.10)}
.hp .hs-arrow .i{width:22px;height:22px}
.hp .hs-dot{width:11px;height:11px;border-radius:50%;border:0;padding:0;background:rgba(73,49,116,.28);cursor:pointer;transition:width .25s,background .25s}
.hp .hs-dot.on{width:34px;border-radius:999px;background:var(--brand)}

.hp .hs-img{background:#fff}
.hp .hs-img img{object-fit:contain;padding:clamp(10px,2vw,28px)}
.hp .hs-img.cover img{object-fit:cover;padding:0}
.hp .hs-cta{margin-top:4px;gap:10px}
.hp .hs-cta .btn{padding:12px 18px;font-size:1rem}
.hp .hs-p{margin-bottom:22px}
.hp .hero-intro .wrap{align-items:center}
.hp .hero-intro .lead{margin-top:20px}
.hp .intro-links{display:flex;gap:26px;flex-wrap:wrap;margin:22px 0 0}
.hp .mos{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.hp .mos-t{display:block;background:var(--surface);border-radius:18px;aspect-ratio:4/3;overflow:hidden}
.hp .mos-t img{width:100%;height:100%;object-fit:contain;padding:12px;display:block;mix-blend-mode:multiply}

.hp .hs-img.grid{display:grid;grid-template-columns:1fr 1fr;grid-template-rows:1fr 1fr;gap:12px;padding:14px;background:#fff}
.hp .hs-img.grid .mos-t{aspect-ratio:auto;height:100%;min-height:0;border-radius:14px}
.hp .hs-img.grid .mos-t img{position:static;padding:10px}
.hp .hs-text .badge{margin-bottom:16px;font-size:.84rem}
.hp .hs-h1{font-size:clamp(1.9rem,3.5vw,3rem);font-weight:700;letter-spacing:-.01em;color:var(--ink)}
.hp .hs-h1 em{font-style:normal;color:var(--teal-text)}
@media(max-width:820px){.hp .hs-img.grid{aspect-ratio:auto;min-height:260px}}

.hp .hs-slide{--a:#4b2f7a;--b:#2d1b4e;--tint:#e9e0fa}
.hp .hs-slide.t1{--a:#5b3a96;--b:#34205f;--tint:#eee6fd}
.hp .hs-slide.t2{--a:#008ea3;--b:#005a6b;--tint:#d6f3f8}
.hp .hs-slide.t3{--a:#2a55a0;--b:#122a5c;--tint:#dfe8fa}
.hp .hs-slide.t4{--a:#b0407f;--b:#6c1f4d;--tint:#fbe3ef}
.hp .hs-box{background:#2d1b4e;box-shadow:0 16px 40px rgba(45,27,78,.30)}
.hp .hs-text{background:linear-gradient(135deg,var(--a),var(--b));color:#fff;position:relative;overflow:hidden}
.hp .hs-text::before{content:"";position:absolute;right:-90px;top:-90px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.hp .hs-text::after{content:"";position:absolute;left:-60px;bottom:-110px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.06);pointer-events:none}
.hp .hs-text>*{position:relative;z-index:1}
.hp .hs-eye{color:#ffd23f;text-transform:uppercase;letter-spacing:.08em;font-size:.82rem}
.hp .hs-text h2,.hp .hs-h1{color:#fff}
.hp .hs-h1 em{color:#5ce6f7}
.hp .hs-p{color:rgba(255,255,255,.92)}
.hp .hs-text .badge{color:#fff;border-color:rgba(255,255,255,.4);background:rgba(255,255,255,.12);white-space:normal;max-width:100%}
.hp .hs-cta .btn.primary{background:#ffd23f;color:#1a1233}.hp .hs-cta .btn.primary:hover{background:#ffc400}
.hp .hs-cta .btn.outline{border-color:rgba(255,255,255,.6);color:#fff;background:transparent}.hp .hs-cta .btn.outline:hover{background:rgba(255,255,255,.15);border-color:#fff}
.hp .hs-cta .btn{padding:12px 16px;gap:8px}
.hp .hs-arrow{color:#fff}.hp .hs-arrow:hover{background:rgba(255,255,255,.18)}
.hp .hs-dot{background:rgba(255,255,255,.4)}.hp .hs-dot.on{background:#fff}
.hp .hs-img,.hp .hs-img.grid{background:radial-gradient(circle at 65% 35%,#fff 0,var(--tint) 72%)}
.hp .hs-img img{mix-blend-mode:multiply}
.hp .hs-img.cover img{mix-blend-mode:normal}
.hp .hs-img.grid{grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-rows:minmax(0,1fr) minmax(0,1fr)}
.hp .hs-img.grid .mos-t{position:relative;background:rgba(255,255,255,.62);box-shadow:0 2px 10px rgba(45,27,78,.08)}
.hp .hs-img.grid .mos-t img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:10px;mix-blend-mode:multiply}
@media(min-width:821px){.hp .hs-slide{grid-template-columns:minmax(0,6fr) minmax(0,5fr)}}
@media(max-width:820px){.hp .hs-img.grid{min-height:300px}.hp .hs-text{padding-bottom:84px}}

.hp .hs-img.grid{gap:0;padding:0}
.hp .hs-img.grid .mos-t{background:transparent;box-shadow:none;border-radius:0;overflow:hidden}
.hp .hs-img.grid .mos-t img{padding:0;transform:scale(var(--z,1.2))}
.hp .hs-img.grid .mos-t:nth-child(1) img{--z:1.3}
.hp .hs-img.grid .mos-t:nth-child(2) img{--z:1.3}
.hp .hs-img.grid .mos-t:nth-child(3) img{--z:1.2}
.hp .hs-img.grid .mos-t:nth-child(4) img{--z:1.12}

.hp .hs{padding-top:0}
.hp .hs>.wrap{max-width:none;width:100%;padding-left:0;padding-right:0}
.hp .hs-box{border-radius:0;box-shadow:none;--pad:clamp(24px,6vw,120px)}
.hp .hs-text{padding-left:var(--pad)}
.hp .hs-ctl{left:var(--pad)}
.hp .hs-eye{white-space:normal}
.hp .hs-slide{grid-template-rows:minmax(0,1fr)}
@media(max-width:820px){
.hp .hs-box{--pad:22px}
.hp .hs-slide{grid-template-columns:minmax(0,1fr);grid-template-rows:auto 1fr}
.hp .hs-text{padding-right:22px;min-width:0}
.hp .hs-text h2,.hp .hs-h1,.hp .hs-p{overflow-wrap:anywhere}
.hp .hs-img{aspect-ratio:16/11}
.hp .hs-img.grid{aspect-ratio:auto;min-height:300px}
.hp .hs-cta .btn{flex:1 1 auto;justify-content:center}
}

.hp .hs-curve{display:none}
@media(min-width:821px){
.hp .hs-curve{display:block;position:absolute;inset:0;width:100%;height:100%;z-index:1;pointer-events:none}
.hp .hs-slide{position:relative;background:radial-gradient(circle at 82% 30%,#fff 0,var(--tint) 78%)}
.hp .hs-text{background:transparent;z-index:2;padding-right:clamp(90px,8vw,170px)}
.hp .hs-img,.hp .hs-img.grid{background:transparent;margin-left:clamp(50px,4vw,90px);position:relative;z-index:0}
}

@media(max-width:820px){
.hp .hs-img{order:0}
.hp .hs-text{padding-bottom:26px}
.hp .hs-ctl{position:static;justify-content:center;padding:14px 0;background:#2d1b4e}
}

@media(max-width:820px){
.hp .hs-slide{display:flex !important;flex-direction:column}
.hp .hs-slide .hs-text{order:1 !important;flex:1 0 auto}
.hp .hs-slide .hs-img{order:2 !important;flex:0 0 auto;margin-left:0 !important}
.hp .hs-slide .hs-img:not(.grid){aspect-ratio:16/11;min-height:0}
}
@media(max-width:820px){.hp .hs-slide{grid-template-columns:1fr}.hp .hs-img{order:-1;min-height:0;aspect-ratio:16/10}.hp .hs-text{padding:24px 22px 84px}}
.hp .trust{border-block:1px solid var(--line)}
.hp .trust ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr))}
.hp .trust li{display:flex;gap:14px;align-items:center;padding:22px 20px;font-weight:500;font-size:.98rem}
.hp .trust li+li{border-left:1px solid var(--line)}.hp .trust .i{color:var(--teal-text);width:1.6em;height:1.6em}
@media(max-width:700px){.hp .trust li+li{border-left:0;border-top:1px solid var(--line)}}
.hp .rent{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px}
.hp .rent article{background:#fff;border:1px solid var(--line);border-radius:16px;padding:28px 24px;display:flex;flex-direction:column;gap:12px}
.hp .tile{width:52px;height:52px;border-radius:12px;background:var(--teal-tint);color:var(--teal-text);display:grid;place-items:center}
.hp .tile .i{width:26px;height:26px}
.hp .rent h3{font-size:1.3rem;font-weight:600;margin-top:8px}.hp .rent p{color:var(--muted);font-size:.98rem;flex:1}.hp .rent .link{margin-top:8px}
.hp .need{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.hp .need li{margin:0}
.hp .need a{display:flex;flex-direction:column;height:100%;text-decoration:none;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;position:relative;transition:box-shadow .25s,transform .25s}
.hp .need a:hover{box-shadow:0 14px 34px rgba(46,42,79,.12);transform:translateY(-3px)}
.hp .need-img{display:block;position:relative;aspect-ratio:4/3;background:#fff;border-bottom:1px solid var(--line);overflow:hidden}
.hp .need-img img{position:absolute;inset:14px;width:calc(100% - 28px);height:calc(100% - 28px);object-fit:contain}
.hp .need-img .i{position:absolute;left:50%;top:50%;margin:-24px 0 0 -24px;width:48px;height:48px;color:var(--teal-text)}
.hp .need-txt{padding:18px 56px 20px 22px;display:block}
.hp .need strong{display:block;font-size:1.15rem;font-weight:600;line-height:1.25}
.hp .need small{color:var(--muted);font-size:.9rem;display:block;margin-top:4px}
.hp .need a>.i{position:absolute;right:20px;bottom:24px;color:var(--brand)}
.hp .need a:hover strong{color:var(--teal-text)}
@media(max-width:900px){.hp .need{grid-template-columns:repeat(2,1fr)}}@media(max-width:560px){.hp .need{grid-template-columns:1fr}}
.hp .fund{background:var(--teal-tint);border-radius:20px;padding:clamp(28px,4vw,48px);display:flex;flex-wrap:wrap;gap:24px 40px;align-items:center;justify-content:space-between}
.hp .fund .txt{display:flex;gap:20px;align-items:flex-start;flex:1 1 420px}.hp .fund .tile{background:#fff}
.hp .fund h2{font-size:clamp(1.4rem,2.6vw,1.9rem);font-weight:600}.hp .fund p{color:var(--muted);margin-top:8px;max-width:58ch}
.hp .two{display:grid;grid-template-columns:1.1fr .9fr;gap:clamp(28px,5vw,80px);align-items:start}
.hp .two h2{margin-bottom:28px}
.hp details{border-top:1px solid var(--line)}.hp details:last-of-type{border-bottom:1px solid var(--line)}
.hp summary{cursor:pointer;list-style:none;padding:20px 4px;font-weight:600;display:flex;justify-content:space-between;gap:16px;align-items:center;font-size:1.02rem}
.hp summary::-webkit-details-marker{display:none}.hp summary .i{transition:transform .2s;color:var(--muted)}
.hp details[open] summary .i{transform:rotate(180deg)}
.hp details p{padding:0 4px 22px;color:var(--muted);max-width:62ch}
.hp .map{aspect-ratio:16/9;border-radius:16px;overflow:hidden;border:1px solid var(--line)}
.hp .map iframe{width:100%;height:100%;border:0;display:block}
.hp .loc{margin-top:24px;display:grid;gap:14px}.hp .loc>div{display:flex;gap:14px;align-items:flex-start}
.hp .loc .i{color:var(--teal-text);margin-top:4px}.hp .loc address{font-style:normal}.hp .loc a{text-decoration:none;font-weight:600}
.hp .hours{border-collapse:collapse;font-size:.97rem}.hp .hours td{padding:2px 22px 2px 0}.hp .hours td:first-child{color:var(--muted)}
.hp .loc .cta{margin-top:10px}
@media(max-width:900px){.hp .two{grid-template-columns:1fr}}
.hp .res{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(20px,4vw,56px)}
.hp .res a{display:block;text-decoration:none;border-top:2px solid var(--ink);padding-top:18px}
.hp .res strong{font-size:1.2rem;font-weight:600;display:block;margin-bottom:8px}
.hp .res span{color:var(--teal-text);font-weight:600;display:inline-flex;gap:8px;align-items:center}
@media(max-width:760px){.hp .res{grid-template-columns:1fr}}
.hp .rent article{padding:0;gap:0;overflow:hidden;transition:box-shadow .25s,transform .25s}
.hp .rent article:hover{box-shadow:0 14px 34px rgba(46,42,79,.12);transform:translateY(-3px)}
.hp .rent-card{display:flex;flex-direction:column;height:100%;text-decoration:none;color:inherit}
.hp .rent-img{display:block;position:relative;aspect-ratio:4/3;background:#fff;border-bottom:1px solid var(--line)}
.hp .rent-img img{position:absolute;inset:14px;width:calc(100% - 28px);height:calc(100% - 28px);object-fit:contain}
.hp .rent-body{display:flex;flex-direction:column;gap:10px;padding:22px 22px 24px;flex:1}
.hp .rent-body h3{margin:0;font-size:1.3rem;font-weight:600}
.hp .rent-body p{color:var(--muted);font-size:.98rem;flex:1}
.hp .rent-body .link{margin-top:6px}
.hp .rent-card:hover .link{text-decoration:underline}
.hp .trust li img{width:42px;height:42px;object-fit:contain;flex:none}
.hp .stats{padding-block:0}
.hp .stats ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.hp .stats li{background:#fff;border:1px solid var(--line);border-radius:16px;padding:26px 16px;text-align:center}
.hp .stats b{display:block;font-size:clamp(2rem,4vw,3rem);font-weight:700;color:var(--brand);line-height:1.1}
.hp .stats span{color:var(--muted);font-size:.95rem}
@media(max-width:800px){.hp .stats ul{grid-template-columns:repeat(2,1fr)}}
.hp .about{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,72px);align-items:center}
.hp .about-img{position:relative;border-radius:20px;overflow:hidden;aspect-ratio:4/3.4;background:var(--surface)}
.hp .about-img img{width:100%;height:100%;object-fit:cover;display:block}
.hp .about-badge{position:absolute;left:18px;bottom:18px;background:var(--brand);color:#fff;border-radius:12px;padding:12px 18px;line-height:1.2}
.hp .about-badge strong{display:block;font-size:1.35rem}.hp .about-badge span{font-size:.85rem;opacity:.9}
.hp .about h2{font-size:clamp(1.7rem,3.2vw,2.4rem);font-weight:600;margin-bottom:18px}
.hp .about p{color:var(--muted);margin-bottom:14px;max-width:58ch}
.hp .about ul{list-style:none;margin:20px 0 26px;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:10px 20px}
.hp .about li{display:flex;gap:10px;align-items:center;font-weight:500}.hp .about li .i{color:var(--teal-text)}
@media(max-width:860px){.hp .about{grid-template-columns:1fr}.hp .about ul{grid-template-columns:1fr}}
.hp .brands{overflow:hidden;border-block:1px solid var(--line);padding-block:34px}
.hp .brands h2{text-align:center;font-size:1.4rem;font-weight:600;margin-bottom:24px}
.hp .brand-track{display:flex;gap:56px;width:max-content;animation:hpbrand 40s linear infinite}
.hp .brand-track img{height:54px;width:auto;max-width:170px;object-fit:contain;flex:none}
@keyframes hpbrand{to{transform:translateX(-50%)}}
.hp .brands:hover .brand-track{animation-play-state:paused}
</style>

<x-strickyHeaderThree />

<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="hp-phone" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></symbol>
<symbol id="hp-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></symbol>
<symbol id="hp-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
<symbol id="hp-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
<symbol id="hp-arrow" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
<symbol id="hp-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
<symbol id="hp-bed" viewBox="0 0 24 24"><path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4M12 4v6M2 18h20"/></symbol>
<symbol id="hp-chair" viewBox="0 0 24 24"><circle cx="16" cy="4" r="1"/><path d="m18 19 1-7-6 1M5 8l3-3 5.5 3-2.36 3.5M4.24 14.5a5 5 0 0 0 6.88 6M13.76 17.5a5 5 0 0 0-6.88-6"/></symbol>
<symbol id="hp-walker" viewBox="0 0 24 24"><path d="M4 5h16M6 5v13M18 5v13M6 11h12"/><circle cx="6" cy="20" r="1.6"/><circle cx="18" cy="20" r="1.6"/></symbol>
<symbol id="hp-drop" viewBox="0 0 24 24"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/></symbol>
<symbol id="hp-cane" viewBox="0 0 24 24"><path d="M9 22V8a4 4 0 1 1 8 0v1"/></symbol>
<symbol id="hp-armchair" viewBox="0 0 24 24"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V11a2 2 0 0 0-4 0zM5 18v2M19 18v2"/></symbol>
<symbol id="hp-pulse" viewBox="0 0 24 24"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7zM3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></symbol>
<symbol id="hp-bath" viewBox="0 0 24 24"><path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.7 3 4 3.7 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5M10 5 8 7M2 12h20M7 19v2M17 19v2"/></symbol>
<symbol id="hp-sock" viewBox="0 0 24 24"><path d="M8 3h7v9l5 4.5a3 3 0 0 1-2 5.5h-3.5a4 4 0 0 1-3-1.4L8 17z"/></symbol>
<symbol id="hp-clip" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2M9 14l2 2 4-4"/></symbol>
<symbol id="hp-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
<symbol id="hp-tag" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.2"/></symbol>
<symbol id="hp-check" viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></symbol>
<symbol id="hp-home" viewBox="0 0 24 24"><path d="m3 11 9-8 9 8M5 10v10h14V10"/></symbol>
</defs></svg>

<main class="hp" id="top">
@php
    $slides = [];
    foreach (($carousels ?? collect()) as $cs) {
        if (empty($cs->image_url)) { continue; }
        $label = strtolower(trim(($cs->title ?? '') . ' ' . ($cs->button_text ?? $cs->button ?? '')));
        $href = url('rental');
        if (preg_match('/bed/', $label)) { $href = url('rental/hospital-bed-rentals'); }
        elseif (preg_match('/wheelchair|transport chair/', $label)) { $href = url('rental/wheelchair-transport-chair-rentals'); }
        elseif (preg_match('/walker|rollator/', $label)) { $href = url('rental/walker-rollator-rentals'); }
        elseif (preg_match('/pump|medela|breast/', $label)) { $href = url('rental/hospital-grade-breast-pump-rentals'); }
        elseif (preg_match('/rental/', $label)) { $href = url('rental'); }
        elseif (preg_match('/shop|mobility|brace|compression|bath|cane|product/', $label)) { $href = route('collections'); }
        $slides[] = ['src' => asset($cs->image_url), 'href' => $href,
            'alt' => mb_strlen(trim($cs->title ?? '')) >= 10 ? $cs->title : 'Courtice Home Health Care rentals and mobility equipment in Courtice, Ontario'];
    }
    if (!count($slides)) {
        $slides[] = ['src' => $heroImg, 'href' => null, 'alt' => 'Inside the Courtice Home Health Care medical equipment and mobility store'];
    }
  @endphp
@php
    $hsImg = function ($n, $fallback) {
        $rel = 'images/hero/slide-' . $n . '.jpg';
        return file_exists(public_path($rel)) ? asset($rel) : $fallback;
    };
    $hs = [
        ['eye' => 'Rentals in Courtice and Durham Region', 'title' => 'Comfort and support, right at home',
         'text' => 'Hospital bed packages with half rails and mattress, available to rent from our Courtice store.',
         'btn' => 'Explore bed rentals', 'href' => url('rental/hospital-bed-rentals'),
         'img' => $hsImg(1, $rentImgs[0] ?? $heroImg), 'alt' => 'Hospital bed available for rent in Courtice, Ontario'],
        ['eye' => 'Rentals in Courtice and Durham Region', 'title' => 'Move with comfort and confidence',
         'text' => 'Wheelchair and transport chair rentals for recovery, appointments or short-term needs.',
         'btn' => 'Explore wheelchair rentals', 'href' => url('rental/wheelchair-transport-chair-rentals'),
         'img' => $hsImg(2, $rentImgs[1] ?? $heroImg), 'alt' => 'Wheelchair available for rent in Courtice, Ontario'],
        ['eye' => 'Rentals in Courtice and Durham Region', 'title' => 'Everyday mobility, made easier',
         'text' => 'Walkers and rollators that add support and stability for everyday movement.',
         'btn' => 'Explore walker rentals', 'href' => url('rental/walker-rollator-rentals'),
         'img' => $hsImg(3, $rentImgs[2] ?? $heroImg), 'alt' => 'Rollator walker available for rent in Courtice, Ontario'],
        ['eye' => 'New parents', 'title' => 'Comfort and care, right at home',
         'text' => 'Hospital-grade Medela breast pumps available to rent.',
         'btn' => 'Explore pump rentals', 'href' => url('rental/hospital-grade-breast-pump-rentals'),
         'img' => $hsImg(4, $rentImgs[3] ?? $heroImg), 'alt' => 'Medela hospital-grade breast pump available for rent in Courtice, Ontario'],
    ];
    $heroSlides = \App\Models\Carousel::where('page', 'hero')->where('status', 1)->orderBy('id')->get();
    if ($heroSlides->count()) {
        $hs = [];
        foreach ($heroSlides as $hr) {
            if (empty($hr->image_url)) { continue; }
            $hs[] = ['eye' => 'Courtice Home Health Care', 'title' => $hr->title, 'text' => $hr->description,
                     'btn' => $hr->button_text, 'href' => $hr->button_link,
                     'img' => asset($hr->image_url), 'alt' => $hr->title . ' - Courtice Home Health Care'];
        }
    }
@endphp
<section class="hs" aria-label="Featured rentals"><div class="wrap">
  <div class="hs-box" data-hs>
    <div class="hs-stage">
      <div class="hs-slide t0 on">
        <svg class="hs-curve" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs><linearGradient id="hsg0" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color:var(--a)"/><stop offset="1" style="stop-color:var(--b)"/></linearGradient></defs><path d="M56 0C61 18 52 34 57.5 52C63 70 54 88 58 100" fill="none" stroke="#19d3e8" stroke-width="12" vector-effect="non-scaling-stroke"/><path d="M0 0H56C61 18 52 34 57.5 52C63 70 54 88 58 100H0Z" fill="url(#hsg0)"/></svg>
        <div class="hs-text">
          <div class="badge"><svg class="i"><use href="#hp-pin"/></svg> Your local home healthcare store in Oshawa, Courtice and Durham Region</div>
          <h1 class="hs-h1">Medical equipment, mobility aids and rentals <em>in Oshawa and Courtice</em></h1>
          <p class="hs-p">Hospital beds, wheelchairs, walkers, compression and bathroom safety. Visit our Courtice store for personal fittings and friendly advice.</p>
          <div class="cta hs-cta">
            <a class="btn primary" href="{{ $tel }}" tabindex="0"><svg class="i"><use href="#hp-phone"/></svg> Call (905) 721-0004</a>
            <a class="btn outline" href="#rentals" tabindex="0">Explore rentals</a>
            <a class="btn outline" href="{{ route('collections') }}" tabindex="0">Shop online</a>
          </div>
        </div>
        <div class="hs-img grid">
          @foreach ([[$shopImgs[0] ?? null, 'Rollator walker'], [$shopImgs[2] ?? null, 'Wheelchair'], [$rentImgs[0] ?? null, 'Hospital bed'], [$shopImgs[3] ?? null, 'Knee brace']] as $t)
            @if(!empty($t[0]))<span class="mos-t"><img src="{{ $t[0] }}" alt="{{ $t[1] }} available at Courtice Home Health Care"></span>@endif
          @endforeach
        </div>
      </div>
      @foreach ($hs as $k => $s)
        <div class="hs-slide t{{ ($k % 4) + 1 }}">
          <svg class="hs-curve" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs><linearGradient id="hsg{{ $k + 1 }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color:var(--a)"/><stop offset="1" style="stop-color:var(--b)"/></linearGradient></defs><path d="M56 0C61 18 52 34 57.5 52C63 70 54 88 58 100" fill="none" stroke="#19d3e8" stroke-width="12" vector-effect="non-scaling-stroke"/><path d="M0 0H56C61 18 52 34 57.5 52C63 70 54 88 58 100H0Z" fill="url(#hsg{{ $k + 1 }})"/></svg>
          <div class="hs-text">
            <p class="hs-eye">{{ $s['eye'] }}</p>
            <h2>{{ $s['title'] }}</h2>
            <p class="hs-p">{{ $s['text'] }}</p>
            <div class="cta hs-cta">
              <a class="btn primary" href="{{ $s['href'] }}" tabindex="-1">{{ $s['btn'] }} <svg class="i"><use href="#hp-arrow"/></svg></a>
              <a class="btn outline" href="{{ $tel }}" tabindex="-1"><svg class="i"><use href="#hp-phone"/></svg> Call (905) 721-0004</a>
              <a class="btn outline" href="{{ route('collections') }}" tabindex="-1">Shop online</a>
            </div>
          </div>
          <div class="hs-img {{ str_contains($s['img'], 'images/hero/') ? 'cover' : '' }}"><img src="{{ $s['img'] }}" alt="{{ $s['alt'] }}" loading="lazy"></div>
        </div>
      @endforeach
    </div>
    <div class="hs-ctl">
      <button type="button" class="hs-arrow hs-prev" aria-label="Previous slide"><svg class="i" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
      @for ($d = 0; $d <= count($hs); $d++)<button type="button" class="hs-dot {{ $d === 0 ? 'on' : '' }}" aria-label="Show slide {{ $d + 1 }}"></button>@endfor
      <button type="button" class="hs-arrow hs-next" aria-label="Next slide"><svg class="i" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
    </div>
  </div>
</div></section><script>(function(){var r=document.querySelector('[data-hs]');if(!r)return;var s=r.querySelectorAll('.hs-slide'),d=r.querySelectorAll('.hs-dot'),i=0,t;function go(n){s[i].classList.remove('on');d[i].classList.remove('on');s[i].querySelectorAll('a').forEach(function(a){a.tabIndex=-1});i=(n+s.length)%s.length;s[i].classList.add('on');d[i].classList.add('on');s[i].querySelectorAll('a').forEach(function(a){a.tabIndex=0})}function stop(){clearInterval(t)}function start(){stop();if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;t=setInterval(function(){go(i+1)},6000)}d.forEach(function(b,n){b.addEventListener('click',function(){go(n);start()})});r.querySelector('.hs-prev').addEventListener('click',function(){go(i-1);start()});r.querySelector('.hs-next').addEventListener('click',function(){go(i+1);start()});r.addEventListener('mouseenter',stop);r.addEventListener('mouseleave',start);r.addEventListener('focusin',stop);start()})();</script>

<section class="trust" aria-label="Why people choose us"><div class="wrap"><ul>
  <li><img src="{{ asset('assets/images/ontario-logo--desktop.png') }}" alt="Ontario ADP" width="42" height="42"> Assistive Devices Program Authorized Vendor</li>
  <li><img src="{{ asset('assets/images/greenshield.png') }}" alt="Green Shield Canada" width="42" height="42"> Direct Billing: Green Shield Canada</li>
  <li><img src="{{ asset('assets/images/wsib_favicon.png') }}" alt="WSIB" width="42" height="42"> WSIB &amp; Veterans Affairs Support</li>
  <li><img src="{{ asset('assets/images/canada.png') }}" alt="Canada" width="42" height="42"> Local Store &mdash; Same-Day Availability</li>
</ul></div></section>

<section class="sec tint" id="rentals"><div class="wrap">
  <div class="sec-head">
    <div><h2>Equipment rentals in Durham Region</h2><p>Short-term and long-term rentals for recovery at home. Call the store and we will help you pick the right equipment.</p></div>
    <a class="link" href="{{ url('rental') }}">View all rentals <svg class="i"><use href="#hp-arrow"/></svg></a>
  </div>
  <div class="rent">
    <article><a class="rent-card" href="{{ url('rental/hospital-bed-rentals') }}"><span class="rent-img">@if(!empty($rentImgs[0]))<img src="{{ $rentImgs[0] }}" alt="Hospital bed rental in Durham Region" loading="lazy">@endif</span><span class="rent-body"><h3>Hospital beds</h3><p>Comfort and support at home during recovery or long-term care.</p><span class="link">View bed rentals <svg class="i"><use href="#hp-arrow"/></svg></span></span></a></article>
    <article><a class="rent-card" href="{{ url('rental/wheelchair-transport-chair-rentals') }}"><span class="rent-img">@if(!empty($rentImgs[1]))<img src="{{ $rentImgs[1] }}" alt="Wheelchair rental in Durham Region" loading="lazy">@endif</span><span class="rent-body"><h3>Wheelchairs</h3><p>Reliable mobility and independence at home and out.</p><span class="link">View wheelchair rentals <svg class="i"><use href="#hp-arrow"/></svg></span></span></a></article>
    <article><a class="rent-card" href="{{ url('rental/walker-rollator-rentals') }}"><span class="rent-img">@if(!empty($rentImgs[2]))<img src="{{ $rentImgs[2] }}" alt="Walker and rollator rental in Durham Region" loading="lazy">@endif</span><span class="rent-body"><h3>Walkers and rollators</h3><p>Added support and stability for everyday movement.</p><span class="link">View walker rentals <svg class="i"><use href="#hp-arrow"/></svg></span></span></a></article>
    <article><a class="rent-card" href="{{ url('rental/hospital-grade-breast-pump-rentals') }}"><span class="rent-img">@if(!empty($rentImgs[3]))<img src="{{ $rentImgs[3] }}" alt="Medela hospital-grade breast pump rental" loading="lazy">@endif</span><span class="rent-body"><h3>Breast pumps (Medela)</h3><p>Hospital-grade breast pumps available to rent.</p><span class="link">View pump rentals <svg class="i"><use href="#hp-arrow"/></svg></span></span></a></article>
  </div>
</div></section>

<section class="sec" id="shop"><div class="wrap">
  <div class="sec-head"><div><h2>Shop by need</h2><p>Smaller items can be ordered online. Larger items such as wheelchairs and lift chairs are chosen in store so our team can fit them to you.</p></div></div>
  <ul class="need">
    <li><a href="{{ url('products/mobility-aids') }}">
      <span class="need-img">@if(!empty($shopImgs[0]))<img src="{{ $shopImgs[0] }}" alt="Walkers and rollators" loading="lazy">@else<svg class="i lead-i"><use href="#hp-walker"/></svg>@endif</span>
      <span class="need-txt"><strong>Walkers and rollators</strong><small>Two-wheeled and four-wheeled</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
    <li><a href="{{ url('products/mobility-aids') }}">
      <span class="need-img">@if(!empty($shopImgs[1]))<img src="{{ $shopImgs[1] }}" alt="Canes" loading="lazy">@else<svg class="i lead-i"><use href="#hp-cane"/></svg>@endif</span>
      <span class="need-txt"><strong>Canes</strong><small>Standard and folding</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
    <li><a href="{{ url('products/mobility-aids') }}">
      <span class="need-img">@if(!empty($shopImgs[2]))<img src="{{ $shopImgs[2] }}" alt="Wheelchairs and lift chairs" loading="lazy">@else<svg class="i lead-i"><use href="#hp-armchair"/></svg>@endif</span>
      <span class="need-txt"><strong>Wheelchairs and lift chairs</strong><small>Fitted in store</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
    <li><a href="{{ route('collections') }}">
      <span class="need-img">@if(!empty($shopImgs[3]))<img src="{{ $shopImgs[3] }}" alt="Knee, wrist and ankle braces" loading="lazy">@else<svg class="i lead-i"><use href="#hp-pulse"/></svg>@endif</span>
      <span class="need-txt"><strong>Knee, wrist and ankle braces</strong><small>Supports for recovery and daily use</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
    <li><a href="{{ route('collections') }}">
      <span class="need-img">@if(!empty($shopImgs[4]))<img src="{{ $shopImgs[4] }}" alt="Compression stockings and boots" loading="lazy">@else<svg class="i lead-i"><use href="#hp-sock"/></svg>@endif</span>
      <span class="need-txt"><strong>Compression stockings and boots</strong><small>Stockings and walker boots</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
    <li><a href="{{ route('collections') }}">
      <span class="need-img">@if(!empty($shopImgs[5]))<img src="{{ $shopImgs[5] }}" alt="Bath safety" loading="lazy">@else<svg class="i lead-i"><use href="#hp-bath"/></svg>@endif</span>
      <span class="need-txt"><strong>Bath safety</strong><small>Grab bars, raised toilet seats, shower benches</small></span><svg class="i"><use href="#hp-arrow"/></svg></a></li>
  </ul>
</div></section>

<section class="sec" id="funding" style="padding-top:0"><div class="wrap">
  <div class="fund">
    <div class="txt"><div class="tile"><svg class="i"><use href="#hp-clip"/></svg></div>
      <div><h2>Need help with funding or insurance?</h2><p>Our team can guide you through the paperwork for programs such as ADP and other eligible coverage.</p></div></div>
    <a class="btn primary" href="{{ url('blog/assistive-devices-program-adp-ontario-how-to-apply') }}">Learn about funding options <svg class="i"><use href="#hp-arrow"/></svg></a>
  </div>
</div></section>

<section class="sec" id="about"><div class="wrap about">
  <div class="about-img"><img src="{{ $aboutPhoto }}" alt="Courtice Home Health Care store in Courtice, Ontario" loading="lazy"><div class="about-badge"><strong>15+ Years</strong><span>serving Courtice</span></div></div>
  <div>
    <h2>Your local care partner in Courtice</h2>
    <p>Our knowledgeable team works closely with you to understand your needs and recommend the right products, from mobility and accessibility solutions to essential daily-living supports.</p>
    <p>More than a store, we are rooted in the community and committed to helping individuals and families live safely, comfortably and with confidence at home.</p>
    <ul>
      <li><svg class="i"><use href="#hp-check"/></svg> Mobility &amp; Accessibility Solutions</li>
      <li><svg class="i"><use href="#hp-check"/></svg> Daily Living Aids &amp; Supports</li>
      <li><svg class="i"><use href="#hp-check"/></svg> Home Safety Equipment</li>
      <li><svg class="i"><use href="#hp-check"/></svg> Personalized Product Guidance</li>
    </ul>
    <a class="btn primary" href="{{ url('about') }}">More about us <svg class="i"><use href="#hp-arrow"/></svg></a>
  </div>
</div></section>

<section class="sec stats" style="padding-top:0"><div class="wrap"><ul>
  <li><b>1,500+</b><span>Products Available</span></li>
  <li><b>4,000+</b><span>Customers Served</span></li>
  <li><b>15+</b><span>Mobility &amp; Home Care Categories</span></li>
  <li><b>100%</b><span>Local Courtice, Ontario Store</span></li>
</ul></div></section>

@if(isset($clientImages) && $clientImages->count())
<section class="brands" aria-label="Our suppliers"><h2>Our suppliers</h2>
  <div class="brand-track">
    @foreach([1,2,3,4] as $pass)
      @foreach($clientImages as $img)<img src="{{ asset($img->image_path) }}" alt="Supplier logo" @if($pass > 1) aria-hidden="true" @endif>@endforeach
    @endforeach
  </div>
</section>
@endif

@include('components.google-reviews')
@include('components.home-contact')

<section class="sec" id="faq"><div class="wrap split">
  <div>
    <h2>Frequently asked questions</h2>
    <p class="side-p">Quick answers about rentals, funding and visiting our store. Can't find yours? Give us a call.</p>
    <a class="btn primary small" href="{{ $tel }}"><svg class="i"><use href="#hp-phone"/></svg> Call (905) 721-0004</a>
  </div>
  <div>
    @foreach ($faqs as $i => $f)
      <details @if($i === 0) open @endif><summary>{{ $f[0] }} <svg class="i"><use href="#hp-down"/></svg></summary><p>{{ $f[1] }}</p></details>
    @endforeach
  </div>
</div></section>
<section class="sec visit-sec" id="visit"><div class="wrap split">
  <div>
    <h2>Visit our Courtice store</h2>
    <p class="side-p">Drop in for personal fittings and friendly advice. We serve Courtice, Oshawa, Bowmanville, Whitby and the rest of Durham Region.</p>
    <div class="cta">
      <a class="btn primary small" href="{{ $tel }}">Call now</a>
      <a class="btn outline small" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&amp;destination=1423+King+St+E+Unit+5,+Courtice,+ON+L1E+2J6">Get directions</a>
    </div>
  </div>
  <div>
    <div class="map"><iframe title="Courtice Home Health Care on Google Maps" src="https://www.google.com/maps?q=1423+King+St+E+Unit+5,+Courtice,+ON+L1E+2J6&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    <div class="loc">
      <div><svg class="i"><use href="#hp-pin"/></svg><address>Courtice Home Health Care<br>1423 King St E, Unit 5<br>Courtice, ON L1E 2J6</address></div>
      <div><svg class="i"><use href="#hp-phone"/></svg><a href="{{ $tel }}">(905) 721-0004</a></div>
      <div><svg class="i"><use href="#hp-mail"/></svg><a href="mailto:info@courticehomehealthcare.com">info@courticehomehealthcare.com</a></div>
      <div><svg class="i"><use href="#hp-clock"/></svg><table class="hours"><tr><td>Mon-Fri</td><td>9 am - 5 pm</td></tr><tr><td>Saturday</td><td>11 am - 2 pm</td></tr><tr><td>Sunday</td><td>Closed</td></tr></table></div>
    </div>
  </div>
</div></section>

@if(isset($blogs) && $blogs->count())
<section class="sec tint" id="resources"><div class="wrap">
  <div class="sec-head"><div><h2>Helpful resources</h2></div><a class="link" href="{{ route('blog') }}">All articles <svg class="i"><use href="#hp-arrow"/></svg></a></div>
  <ul class="res">
    @foreach ($blogs as $blog)
      @php $bimg = $blog->image1 ? (str_contains($blog->image1, 'uploads/') ? asset($blog->image1) : asset('storage/' . $blog->image1)) : null; @endphp
      @php try { $bdate = \Carbon\Carbon::parse($blog->last_updated ?? $blog->created_at)->format('M j, Y'); } catch (\Throwable $e) { $bdate = null; } @endphp
      <li><a href="{{ route('blog.details', $blog->blogurl) }}">@if($bimg)<span class="res-img"><img src="{{ $bimg }}" alt="{{ $blog->name }}" loading="lazy"></span>@endif<em class="res-meta">By Courtice Home {!! $bdate ? '&middot; ' . e($bdate) : '' !!}</em><strong>{{ $blog->name }}</strong><span>Read <svg class="i"><use href="#hp-arrow"/></svg></span></a></li>
    @endforeach
  </ul>
</div></section>
@endif
</main>

<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<x-footerThree />
@endsection
