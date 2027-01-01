@extends('layouts.auth')

@section('login')
<style>
    body.login-page {
        background: linear-gradient(135deg, #fff7ed, #ffedd5);
    }
    .login-box {
        width: 380px;
        max-width: 92%;
        margin: 4% auto;
    }
    .login-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(249, 115, 22, 0.18);
        padding: 24px 32px 40px;
        border: 1px solid #fde68a;
    }
    .login-card .logo {
        text-align: center;
        margin-bottom: 6px;
    }
    .login-card .logo img {
        height: 96px;
        width: auto;
    }
    .login-card h2 {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 6px;
    }
    .login-card p.sub {
        text-align: center;
        color: #6b7280;
        font-size: 0.9rem;
        margin: 0 0 24px;
    }
    .login-card .form-control {
        height: 46px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding-left: 14px;
        padding-right: 44px;
        box-shadow: none;
    }
    .login-card .form-control:focus {
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
    }
    .login-card .input-group {
        width: 100%;
        position: relative;
    }
    .login-card .input-group .input-group-btn {
        position: absolute;
        right: 32px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
    }
    .login-card .input-group .input-group-btn {
        position: absolute;
        right: 32px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
    }
    .login-card .input-group .btn-eye {
        border: none;
        background: #fff7ed;
        color: #f97316;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 1rem;
        box-shadow: 0 0 0 1px #fde68a;
    }
    .login-card .input-group .btn-eye:hover {
        color: #f97316;
    }
    .login-card .btn-login {
        background: #f97316;
        border: none;
        color: #fff;
        height: 46px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 6px;
        transition: background 0.2s ease;
    }
    .login-card .btn-login:hover,
    .login-card .btn-login:focus {
        background: #ea580c;
        color: #fff;
    }
    .login-card .remember {
        margin: 12px 0 18px;
        color: #6b7280;
        font-size: 0.9rem;
    }
    .login-card .help-block {
        margin-top: 6px;
        font-size: 0.85rem;
    }
</style>

<div class="login-box">
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:16px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom:16px;">{{ session('error') }}</div>
    @endif
    <div class="login-card">
        <div class="logo">
            <a href="{{ url('/') }}">
                <img src="{{ url($setting->path_logo) }}" alt="logo">
            </a>
        </div>
        <h2>Welcome Back</h2>
        <p class="sub">Sign in to your SalesFlow account</p>

        <form action="{{ route('login') }}" method="post" class="form-login">
            @csrf

            <div class="form-group @error('email') has-error @enderror">
                <input type="email" name="email" class="form-control" placeholder="Email address" required value="{{ old('email') }}" autofocus>
                @error('email')
                    <span class="help-block text-danger">{{ $message }}</span>
                @else
                    <span class="help-block with-errors"></span>
                @enderror
            </div>

            <div class="form-group @error('password') has-error @enderror">
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-btn">
                        <button type="button" class="btn-eye" id="toggle-password" tabindex="-1">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
                @error('password')
                    <span class="help-block text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="remember">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-login btn-block">Log In</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        var input = document.getElementById('password');
        var icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>
@endsection