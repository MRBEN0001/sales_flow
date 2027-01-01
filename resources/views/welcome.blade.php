<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SalesFlow - Scan to Sell POS & Inventory</title>
<style>
:root{--orange:#f97316;--dark:#1f2937;}
*{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;}
body{background:#fff;color:#1f2937;}
html{scroll-behavior:smooth;}
[id]{scroll-margin-top:80px;}
.navbar{display:flex;align-items:center;justify-content:space-between;padding:0.1px 40px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.06);position:sticky;top:0;z-index:10;}
.nav-logo img{height:150px;width:auto;display:block;margin:-35px}
.nav-links{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);display:flex;gap:24px;list-style:none;}
.nav-links a{text-decoration:none;color:#374151;font-weight:500;}
.nav-links a:hover{color:var(--orange);}
.nav-cta{background:var(--orange);color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;}
.nav-cta:hover{opacity:.9;}
.hero{background:linear-gradient(135deg,#fff7ed,#ffedd5);padding:60px 20px;text-align:center;}
.logo{font-size:2.5rem;font-weight:800;color:var(--orange);}
.hero h1{margin:20px 0 10px;font-size:2.2rem;}
.hero p{max-width:700px;margin:0 auto 30px;color:#4b5563;}
.btn{display:inline-block;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:600;margin:6px;}
.btn-primary{background:var(--orange);color:#fff;}
.btn-outline{border:2px solid var(--orange);color:var(--orange);}
.features{padding:50px 20px;max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;}
.feat{padding:20px;border:1px solid #e5e7eb;border-radius:12px;}
.feat h3{color:var(--orange);margin-bottom:8px;}
.plans{padding:50px 20px;background:#fafafa;}
.plans h2{text-align:center;margin-bottom:30px;}
.plan-grid{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;}
.plan{background:#fff;border:2px solid #e5e7eb;border-radius:12px;padding:30px;text-align:center;min-height:360px;display:flex;flex-direction:column;justify-content:space-between;}
.plan.featured{border-color:var(--orange);box-shadow:0 8px 30px rgba(249,115,22,.15);}
.plan h3{font-size:1.5rem;margin-bottom:6px;}
.price{font-size:2rem;font-weight:800;color:var(--orange);margin:12px 0;}
.plan ul{list-style:none;text-align:left;margin:20px 0;}
.plan li{padding:6px 0;border-bottom:1px solid #f3f4f6;}
.plan li::before{content:"✓ ";color:var(--orange);font-weight:700;}
footer{text-align:center;padding:30px;color:#9ca3af;}
</style>
</head>
<body>
<nav class="navbar">
  <div class="nav-left">
    <a class="nav-logo" href="/"><img src="{{ asset('img/logo.png') }}" alt="SalesFlow"></a>
    <ul class="nav-links">
      <li><a href="/">Home</a></li>
      <li><a href="#features">Features</a></li>
      <li><a href="#how-it-works">How it works</a></li>
      <li><a href="#plans">Plans</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </div>
  <a class="nav-cta" href="/shop/create">Create Your Shop</a>
</nav>
<div class="hero" id="home">
  <img src="{{ asset('img/logo.png') }}" alt="SalesFlow" style="height:200px;width:auto;margin:-90px 0 -40px 0;">
  <h1>Scan-to-Sell POS & Inventory System</h1>
  <p>Manage your shop's products, sales, inventory, and reports in one place. Start free for 30 days, no credit card required.</p>
  <a class="btn btn-primary" href="/shop/create">Create Your Shop</a>
  <a class="btn btn-outline" href="/login">Login</a>
</div>

<div class="features" id="features">
  <h2 style="text-align:center;grid-column:1/-1;margin-bottom:10px;">Features</h2>

  <div class="feat"><h3>Point of Sale</h3><p>Built-in POS system with receipts, and multiple payment methods..</p></div>

  <div class="feat"><h3>Barcode Scanning</h3><p>Fast checkout with barcode scanning.</p></div>
  <div class="feat"><h3>Inventory</h3><p>Track stock levels and purchases.</p></div>
  <div class="feat"><h3>Reports</h3><p>Daily, weekly and monthly sales reports.</p></div>
  <div class="feat"><h3>Multi-Section</h3><p>Create multiple sections(pharmacy, provision...).</p></div>

      <div class="feat"><h3> Track sales </h3><p> Remotely track sales, who sold them as well as  time they where sold . </p></div>

    <div class="feat"><h3> Multi-Cashier </h3><p> Create multiple cashiers.  </p></div>
    <div class="feat"><h3> Stock Tracking </h3><p> Take stock by clicking a button. </p></div>
    
  <div class="feat"><h3>Track Expired Product(s)</h3><p>Get notification on products before they expire.</p></div>
  {{-- <div class="feat"><h3>Reports</h3><p>Daily, weekly and monthly sales reports.</p></div> --}}
  {{-- <div class="feat"><h3>Multi-Section</h3><p>Sections, users and roles per shop.</p></div> --}}
</div>
<div class="plans" id="plans">
  <h2>Choose Your Plan</h2>
@php
    $paidPlans = \App\Models\Plan::where('is_free', false)->get();
@endphp
  <div class="plan-grid">
    <div class="plan">
      <h3>Free Plan</h3>
      <div class="price">Free</div>
      <p>30-day trial</p>
      <ul>
        <li>Free </li>
        <li>One user/cashier</li>
        <li>Unlimited Products</li>
      </ul>
      <a class="btn btn-outline" href="/shop/create">Start Free Trial</a>
    </div>
    @foreach($paidPlans as $plan)
    <div class="plan">
      <h3>{{ $plan->name }}</h3>
      <div class="price">
        <span class="plan-price" data-monthly="{{ $plan->price_monthly }}" data-yearly="{{ $plan->price_yearly }}">₦{{ number_format($plan->price_monthly) }}</span>
        <span class="plan-period">/month</span>
      </div>
      <select class="plan-billing" style="margin:8px 0;padding:6px;border-radius:6px;">
        <option value="monthly">Monthly</option>
        <option value="yearly">Yearly</option>
      </select>
      @if($plan->features)
      <ul>
        @foreach(explode("\n", $plan->features) as $f)
          @if(trim($f))<li>{{ trim($f) }}</li>@endif
        @endforeach
      </ul>
      @endif
      <a class="btn btn-primary" href="/shop/create">Choose {{ $plan->name }}</a>
    </div>
    @endforeach
    <div class="plan">
      <h3>Custom Plan</h3>
      <div class="price">Custom</div>
      <p>Tailored to your needs</p>
      <ul>
         <li>Paid</li>
         <li>One-off payment</li>
        <li>Price is negotiable </li>
        <li>Dedicated support</li>
        <li>All features</li>
        <li>Flexible features</li>
      </ul>
      <a class="btn btn-outline" href="https://wa.me/2348136323444" target="_blank">Contact Us</a>
    </div>
  </div>
  <script>
  document.querySelectorAll('.plan-billing').forEach(function(sel){
    sel.addEventListener('change', function(){
      var card = this.closest('.plan');
      var price = card.querySelector('.plan-price');
      var period = card.querySelector('.plan-period');
      if (this.value === 'monthly') {
        price.textContent = '₦' + Number(price.dataset.monthly).toLocaleString();
        period.textContent = '/month';
      } else {
        price.textContent = '₦' + Number(price.dataset.yearly).toLocaleString();
        period.textContent = '/year';
      }
    });
  });
  </script>
<section id="how-it-works" style="padding:50px 20px;max-width:1100px;margin:0 auto;">
  <h2 style="text-align:center;margin-bottom:30px;">How It Works</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;">
    <div class="feat"><h3>1. Click "Create your shop" button</h3><p>Use "create your shop button or any plan button"</p></div>
    <div class="feat"><h3>2. Create Your Shop</h3><p>Create your shop by filling the form</p></div>
    <div class="feat"><h3>3. Choose Plan</h3><p>You can decide to use free trial plan or paid plan.</p></div>
    <div class="feat"><h3>4. Login to your shop</h3><p>Login with your shop email and password</p></div>
        <div class="feat"><h3>1. Set your shop </h3><p>Got to setting to set up your shop name and other details</p></div>

    <div class="feat"><h3>5. Enjoy the system</h3><p> Start making sales , Monitor sales, inventory, and reports from your dashboard.</p></div>
      <div class="feat"><h3>6. Feel free to reach out to our support team, and we’ll be happy to walk you through it.</h3>

  </div>
</section>
<section id="contact" style="padding:40px 20px;text-align:center;background:#1f2937;color:#fff;">
  <h2 style="margin-bottom:16px;color:#fff;">Contact Us</h2>
  <p style="font-size:1rem;display:flex;align-items:center;justify-content:center;gap:10px;color:#fff;">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    +234 813 632 3444
  </p>
</section>
<footer style="text-align:center;padding:20px;color:#9ca3af;background:#1f2937;">SalesFlow &copy; 2026</footer>
<div class="wa-popup" id="wa-popup">
  <button class="wa-close" id="wa-close" aria-label="Close">&times;</button>
  <p>Feel free to reach out to our support team, and we’ll be happy to walk you through it.</p>
  <a href="https://wa.me/2348136323444" target="_blank">Chat on WhatsApp</a>
</div>
<a class="wa-float" href="https://wa.me/2348136323444" target="_blank" aria-label="WhatsApp Support">
  <span class="wa-dots"><span></span><span></span><span></span></span>
</a>
<style>
.wa-float{position:fixed;bottom:24px;right:24px;width:60px;height:60px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,.25);z-index:999;text-decoration:none;}
.wa-dots{display:flex;gap:4px;}
.wa-dots span{width:6px;height:6px;border-radius:50%;background:#fff;animation:wa-bounce 1.2s infinite ease-in-out;}
.wa-dots span:nth-child(2){animation-delay:.2s;}
.wa-dots span:nth-child(3){animation-delay:.4s;}
@keyframes wa-bounce{0%,80%,100%{transform:scale(.6);opacity:.6;}40%{transform:scale(1);opacity:1;}}
.wa-popup{position:fixed;bottom:96px;right:24px;max-width:320px;background:#fff;border-radius:12px;padding:18px 18px 16px;box-shadow:0 12px 30px rgba(0,0,0,.2);z-index:999;display:none;font-size:1rem;color:#1f2937;}
.wa-popup p{margin:0 0 8px;}
.wa-popup a{color:#25d366;font-weight:600;text-decoration:none;}
.wa-close{position:absolute;top:6px;right:10px;border:none;background:transparent;font-size:1.2rem;cursor:pointer;color:#9ca3af;}
.wa-close:hover{color:#1f2937;}
</style>
<script>
setTimeout(function(){ document.getElementById('wa-popup').style.display='block'; }, 5000);
document.getElementById('wa-close').addEventListener('click', function(){ document.getElementById('wa-popup').style.display='none'; });
</script>
</body>
</html>
