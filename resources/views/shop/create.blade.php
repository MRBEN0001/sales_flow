<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Your Shop | SalesFlow</title>
<style>
:root{--orange:#f97316;}
*{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;}
body{background:#fff;color:#1f2937;}
.hero{background:linear-gradient(135deg,#fff7ed,#ffedd5);padding:40px 20px;text-align:center;}
.logo{font-size:2rem;font-weight:800;color:var(--orange);}
.hero h1{margin:15px 0 8px;font-size:1.8rem;}
.hero p{color:#4b5563;}
.container{max-width:500px;margin:40px auto;padding:0 20px;}
h2{color:var(--orange);margin-bottom:20px;}
.form-group{margin-bottom:16px;}
label{display:block;margin-bottom:6px;font-weight:600;}
input{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:1rem;}
.btn{width:100%;padding:12px;background:var(--orange);color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:600;cursor:pointer;}
.btn:hover{opacity:.95;}
.link{text-align:center;margin-top:16px;}
.link a{color:var(--orange);text-decoration:none;}
</style>
</head>
<body>
<div class="hero">
  <div class="logo">SalesFlow</div>
  <h1>Create Your Shop</h1>
  <p>Start your free 30-day trial</p>
</div>
<div class="container">
  @if(session('success'))
    <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:16px;">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:16px;">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:16px;">
      <ul style="margin:0;">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  <form method="POST" action="{{ route('shop.store') }}">
    @csrf
    @php
    $plans = \App\Models\Plan::where('is_free', false)->where('name', '!=', 'Custom Plan')->get();
@endphp
@php
    $plans = \App\Models\Plan::where('is_free', false)->where('name', '!=', 'Custom Plan')->get();
@endphp
<div class="form-group">
      <label>Plan</label>
      <select name="plan" id="plan" required>
        <option value="free">Free (30-day trial)</option>
        @foreach($plans as $p)
          <option value="{{ $p->name }}">{{ $p->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group" id="billing-group" style="display:none;">
      <label>Billing</label>
      <select name="billing" id="billing">
        <option value="monthly">Monthly</option>
        <option value="yearly">Yearly</option>
      </select>
    </div>
    <div class="form-group">
      <label>Shop Name</label>
      <input type="text" name="shop_name" required>
    </div>
    <div class="form-group">
      <label>Shop Phone</label>
      <input type="text" name="phone" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
<input type="password" name="password" required value="{{ old('password') }}">
    </div>
    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="password_confirmation" required value="{{ old('password_confirmation') }}">
      @error('password')
        <p style="color:#b91c1c;font-size:.85rem;margin-top:6px;">The password confirmation does not match.</p>
      @enderror
    </div>
    <button type="submit" class="btn">Create Shop</button>
  </form>
  <div class="link">Already have an account? <a href="{{ route('login') }}">Login</a></div>
</div>
<script>
    document.getElementById('plan').addEventListener('change', function () {
        document.getElementById('billing-group').style.display = this.value === 'free' ? 'none' : 'block';
    });
</script>
</body>
</html>