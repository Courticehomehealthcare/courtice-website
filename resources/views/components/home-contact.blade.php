@php
    $hcServices = \App\Models\Service::where('status', 1)
        ->whereIn('pagecategory', ['services', 'productrentals'])
        ->orderBy('ServicesTitle')->get();
@endphp
<style>
.hcc{padding:70px 0;background:#f6f4fc}
.hcc__in{max-width:1180px;margin:0 auto;padding:0 20px;display:grid;grid-template-columns:5fr 7fr;border-radius:22px;overflow:hidden;box-shadow:0 18px 50px rgba(73,49,116,.14);background:#fff}
.hcc__l{background:linear-gradient(135deg,#0d1e3b 0%,#493174 70%,#5b3d8f 100%);color:#fff;padding:44px 38px}
.hcc__tag{display:inline-block;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);border-radius:999px;padding:5px 14px;font-size:13px;font-weight:600;margin-bottom:14px}
.hcc__l h2{color:#fff;font-size:32px;line-height:1.2;font-weight:800;margin:0 0 12px}
.hcc__l h2 em{font-style:normal;color:#5ce6f7}
.hcc__l p{color:#e8e3f5;font-size:16px;line-height:1.6;margin:0 0 22px}
.hcc__l ul{list-style:none;padding:0;margin:0}
.hcc__l li{display:flex;gap:12px;margin-bottom:16px;font-size:16px;line-height:1.45}
.hcc__l li b{display:block;color:#5ce6f7;font-size:13px;letter-spacing:.04em;text-transform:uppercase}
.hcc__l a{color:#fff;text-decoration:none;font-weight:700}
.hcc__r{padding:40px 38px}
.hcc__r h3{font-size:22px;font-weight:800;color:#0d1e3b;margin:0 0 18px}
.hcc__g{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.hcc__g .full{grid-column:1/-1}
.hcc input,.hcc select,.hcc textarea{width:100%;border:1.5px solid #cfc6e6;border-radius:999px;padding:13px 20px;font-size:15px;font-family:inherit;color:#0d1e3b;background:#fff;outline:none}
.hcc textarea{border-radius:22px;min-height:110px;resize:vertical}
.hcc input:focus,.hcc select:focus,.hcc textarea:focus{border-color:#493174;box-shadow:0 0 0 3px rgba(73,49,116,.12)}
.hcc__btn{width:100%;border:0;border-radius:999px;background:#493174;color:#fff;font-weight:700;font-size:16px;padding:15px;cursor:pointer;transition:background .2s}
.hcc__btn:hover{background:#3a2660}
.hcc__btn[disabled]{opacity:.6;cursor:wait}
.hcc__msg{display:none;margin-top:14px;border-radius:12px;padding:12px 16px;font-size:15px}
.hcc__msg.ok{display:block;background:#e6f7ee;color:#14532d}
.hcc__msg.err{display:block;background:#fdecec;color:#7f1d1d}
@media(max-width:900px){.hcc__in{grid-template-columns:1fr}.hcc__l,.hcc__r{padding:30px 22px}.hcc__l h2{font-size:26px}}
@media(max-width:560px){.hcc__g{grid-template-columns:1fr}}
</style>
<section class="hcc" id="contact">
  <div class="hcc__in">
    <div class="hcc__l">
      <span class="hcc__tag">Get In Touch</span>
      <h2>Questions? <em>We're here to help.</em></h2>
      <p>Tell us what you need and our Courtice team will get back to you. Prefer to talk? Call or drop by the store.</p>
      <ul>
        <li><div><b>Phone</b><a href="tel:+19057210004">(905) 721-0004</a></div></li>
        <li><div><b>Email</b><a href="mailto:info@courticehomehealthcare.com">info@courticehomehealthcare.com</a></div></li>
        <li><div><b>Visit</b>1423 King St E Unit 5, Courtice, ON L1E 2J6</div></li>
        <li><div><b>Hours</b>Mon-Fri 9 am - 5 pm<br>Sat 11 am - 2 pm &middot; Sun closed</div></li>
      </ul>
    </div>
    <div class="hcc__r">
      <h3>Send us a message</h3>
      <form id="hccForm" action="{{ route('contact.submit') }}" method="POST" novalidate>
        @csrf
        <div class="hcc__g">
          <input type="text" name="first_name" placeholder="First Name" required>
          <input type="text" name="last_name" placeholder="Last Name">
          <input type="email" name="email" placeholder="Email Address" required>
          <input type="tel" name="phone" placeholder="Phone Number" required>
          <select name="service" class="full">
            <option value="">Select service you are interested in</option>
            @foreach($hcServices as $hs_)
              <option value="{{ $hs_->ServicesTitle }}">{{ $hs_->ServicesTitle }}</option>
            @endforeach
            <option value="Shop / Product question">Shop / Product question</option>
            <option value="Other">Other</option>
          </select>
          <textarea name="message" class="full" placeholder="How can we help?" maxlength="2000"></textarea>
          <button type="submit" class="hcc__btn full">Send Message</button>
        </div>
        <div class="hcc__msg" id="hccMsg" role="status"></div>
      </form>
    </div>
  </div>
</section>
<script>
(function(){
  var f=document.getElementById('hccForm'); if(!f) return;
  var m=document.getElementById('hccMsg'), b=f.querySelector('button');
  f.addEventListener('submit',function(e){
    e.preventDefault();
    m.className='hcc__msg';
    var fn=f.first_name.value.trim(), em=f.email.value.trim(), ph=f.phone.value.trim();
    if(!fn||!em||!ph){m.textContent='Please fill in your name, email and phone number.';m.className='hcc__msg err';return;}
    b.disabled=true; var t=b.textContent; b.textContent='Sending...';
    fetch(f.action,{method:'POST',body:new FormData(f),headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
      .then(function(r){return r.json().then(function(j){return {ok:r.ok,j:j};});})
      .then(function(x){
        if(x.ok&&x.j.success){f.reset();m.textContent='Thank you! We received your message and will get back to you shortly.';m.className='hcc__msg ok';}
        else{m.textContent='Please check your details and try again, or call (905) 721-0004.';m.className='hcc__msg err';}
      })
      .catch(function(){m.textContent='Something went wrong. Please call (905) 721-0004.';m.className='hcc__msg err';})
      .finally(function(){b.disabled=false;b.textContent=t;});
  });
})();
</script>