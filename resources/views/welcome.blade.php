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
.navbar{display:flex;align-items:center;justify-content:space-between;padding:0.1px 40px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.06);position:sticky;top:0;z-index:10;}
.nav-logo img{height:120px;width:auto;display:block;}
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
.plan{background:#fff;border:2px solid #e5e7eb;border-radius:12px;padding:30px;text-align:center;}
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
      <li><a href="#home">Home</a></li>
      <li><a href="#features">Features</a></li>
      <li><a href="#how-it-works">How it works</a></li>
      <li><a href="#plans">Plans</a></li>
    </ul>
  </div>
  <a class="nav-cta" href="/shop/create">Create Your Shop</a>
</nav>
<div class="hero" id="home">
  <img src="{{ asset('img/logo.png') }}" alt="SalesFlow" style="height:200px;width:auto;margin:-40px 0 -40px 0;">
  <h1>Scan-to-Sell POS & Inventory System</h1>
  <p>Manage your shop's products, sales, inventory, and reports in one place. Start free for 30 days, no credit card required.</p>
  <a class="btn btn-primary" href="/shop/create">Create Your Shop</a>
  <a class="btn btn-outline" href="/login">Login</a>
</div>
<div class="features" id="features">
  <div class="feat"><h3>Barcode Scanning</h3><p>Fast checkout with barcode scanning.</p></div>
  <div class="feat"><h3>Inventory</h3><p>Track stock levels and purchases.</p></div>
  <div class="feat"><h3>Reports</h3><p>Daily, weekly and monthly sales reports.</p></div>
  <div class="feat"><h3>Multi-Section</h3><p>Sections, users and roles per shop.</p></div>
</div>
<div class="plans" id="plans">
  <h2>Choose Your Plan</h2>
  <div class="plan-grid">
    <div class="plan">
      <h3>Free</h3>
      <div class="price">Free</div>
      <p>30-day trial</p>
      <ul>
        <li>1 shop</li>
        <li>Basic POS</li>
        <li>Inventory tracking</li>
        <li>Email support</li>
      </ul>
      <a class="btn btn-outline" href="/shop/create">Start Free Trial</a>
    </div>
    <div class="plan featured">
      <h3>Pro</h3>
      <div class="price">Paid</div>
      <p>For growing shops</p>
      <ul>
        <li>Everything in Free</li>
        <li>Advanced reports</li>
        <li>Multi-user access</li>
        <li>Priority support</li>
      </ul>
      <a class="btn btn-primary" href="/shop/create">Choose Pro</a>
    </div>
    <div class="plan">
      <h3>Enterprise</h3>
      <div class="price">Paid</div>
      <p>For large operations</p>
      <ul>
        <li>Everything in Pro</li>
        <li>Multi-branch</li>
        <li>API access</li>
        <li>Dedicated support</li>
      </ul>
      <a class="btn btn-outline" href="/shop/create">Choose Enterprise</a>
    </div>
  </div>
</div>
<footer>SalesFlow &copy; 2026</footer>
</body>
</html>
