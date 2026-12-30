@extends('layouts.auth')

@section('title', __('Reset Link Sent'))

@section('content')
<div class="auth-content">
  <div class="auth-box text-center">
    <div class="mb-6">
      <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light-success text-success" style="width: 64px; height: 64px;">
        <i class="bi bi-envelope-check fs-1 text-success"></i>
      </span>
    </div>

    <div class="auth-box-header">
      <h1>@lang('Check Your Email')</h1>
      @if (!empty($email))
        <p class="mb-2">
          We have sent a password reset link to <strong>{{ $email }}</strong>.
        </p>
      @else
        <p class="mb-2">{{ $status }}</p>
      @endif
    </div>

    <p class="text-muted fs-6 mb-8">
      @lang('Please check your inbox and spam folder, then follow the link in the email to reset your password.')
    </p>

    <div class="d-grid mb-5">
      <a href="{{ route('frontend.auth.login') }}" class="btn btn-primary">
        <span class="indicator-label">@lang('Back to Sign In')</span>
      </a>
    </div>

    <div class="text-muted fs-7">
      @lang("Didn't receive the email?")
      <a href="{{ route('frontend.auth.password.request') }}" class="link-primary fw-semibold">
        @lang('Try again')
      </a>
    </div>
  </div>
</div>
@endsection
