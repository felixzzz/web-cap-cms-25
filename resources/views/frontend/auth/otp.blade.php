@extends('layouts.auth')

@section('title', __('Verify Sign-In'))

@section('content')
<div class="auth-content">
  <div class="auth-box">
    <div class="auth-box-header login">
      <p>Chandra Asri</p>
      <h1>Verify Your Sign-In</h1>
    </div>

    <p class="text-muted fs-6 mb-6">
      @if ($reusedNotice)
        Enter the six-digit code from your previous email sent to <strong>{{ $maskedEmail }}</strong>.
      @else
        We sent a 6-digit code to <strong>{{ $maskedEmail }}</strong>.
      @endif
    </p>

    @if (session('status'))
      <div class="alert alert-info py-3 px-4 mb-5" role="alert">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger py-3 px-4 mb-5" role="alert">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
        @if ($isLocked)
          <div class="mt-2">
            <a href="{{ route('frontend.auth.password.request') }}" class="alert-link">Forgot Password?</a>
          </div>
        @endif
      </div>
    @endif

    @if ($isLocked)
      <div class="alert alert-warning py-3 px-4 mb-5" role="alert">
        Try again in {{ $lockMinutes }} minutes.
        <a href="{{ route('frontend.auth.password.request') }}" class="alert-link">Forgot Password?</a>
      </div>
    @endif

    <x-forms.post :action="route('frontend.auth.otp.verify')" class="form w-100">
      <div class="fv-row mb-5">
        <div class="form-group">
          <label for="otp">Verification Code</label>
          <input
            type="text"
            id="otp"
            name="otp"
            inputmode="numeric"
            pattern="[0-9]*"
            maxlength="{{ config('otp.digits', 6) }}"
            placeholder="000000"
            autocomplete="one-time-code"
            class="form-control bg-transparent text-center fs-2 fw-bold"
            style="letter-spacing: 0.4em;"
            {{ $isLocked ? 'disabled' : 'autofocus' }}
            required
          >
        </div>
        @error('otp')
          <div class="fv-plugins-message-container invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between text-muted fs-7 mb-4">
        <span>OTP Attempts Left <strong>{{ $attemptsLeft }} of {{ $maxAttempts }}</strong></span>
        <span>Resends Left <strong>{{ $resendsLeft }} of {{ $maxResends }}</strong></span>
      </div>

      @if ($showFinalResendWarning)
        <div class="text-warning fs-7 mb-4">
          Another code request will temporarily lock your account.
        </div>
      @endif

      <div class="d-grid mb-4">
        <button type="submit" class="btn btn-primary" {{ $isLocked ? 'disabled' : '' }}>
          <span class="indicator-label">Verify Code</span>
        </button>
      </div>
    </x-forms.post>

    <div class="d-flex justify-content-between align-items-center">
      <form method="POST" action="{{ route('frontend.auth.otp.resend') }}" class="m-0">
        @csrf
        <button
          type="submit"
          id="otp_resend_btn"
          class="btn btn-link p-0 link-primary"
          {{ ($isLocked || $cooldownRemaining > 0) ? 'disabled' : '' }}
        >
          @if ($cooldownRemaining > 0)
            Resend Code (<span id="otp_cooldown">{{ $cooldownRemaining }}</span>s)
          @else
            Resend Code
          @endif
        </button>
      </form>

      <form method="POST" action="{{ route('frontend.auth.otp.cancel') }}" class="m-0">
        @csrf
        <button type="submit" class="btn btn-link p-0 text-muted">
          Back to Sign In
        </button>
      </form>
    </div>
  </div>
  <div class="auth-footer">© {{ date('Y') }} <a href="https://antikode.com" target="_blank">Antikode</a></div>
</div>
@endsection

@push('scripts')
@if ($cooldownRemaining > 0 && ! $isLocked)
<script>
  (function () {
    var remaining = {{ (int) $cooldownRemaining }};
    var btn = document.getElementById('otp_resend_btn');
    var span = document.getElementById('otp_cooldown');
    if (!btn || !span) return;

    var timer = setInterval(function () {
      remaining -= 1;
      if (remaining <= 0) {
        clearInterval(timer);
        btn.disabled = false;
        btn.textContent = 'Resend Code';
      } else {
        span.textContent = remaining;
      }
    }, 1000);
  })();
</script>
@endif
@endpush
