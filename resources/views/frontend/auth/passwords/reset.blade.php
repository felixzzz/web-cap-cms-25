@extends('layouts.auth')

@section('title', __('Reset Password'))

@section('content')
<div class="auth-content">
  <div class="auth-box">
    <x-forms.post :action="route('frontend.auth.password.update')" class="form w-100">
      <input type="hidden" name="token" value="{{ $token }}" />
      <div class="auth-box-header">
        <h1>@lang('Reset Password')</h1>
        <p>Enter new password</p>
      </div>

      <div class="fv-row mb-8 fv-plugins-icon-container fv-plugins-bootstrap5-row-valid">
        <input type="text" placeholder="Enter email" name="email" value="{{ $email ?? old('email') }}" class="form-control bg-transparent" required autofocus autocomplete="email">
        @error('email')
        <div class="fv-plugins-message-container invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>
      <div class="fv-row mb-8">
        <div class="mb-1">
          <div class="position-relative mb-3">
            <input class="form-control bg-transparent @error('password') is-invalid @enderror" type="password" placeholder="Enter new password" name="password" autocomplete="new-password" required />
            <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-password-toggle>
              <i class="bi bi-eye-slash fs-2"></i>
              <i class="bi bi-eye fs-2 d-none"></i>
            </span>
          </div>
          <x-forms.password-strength />
        </div>
        @error('password')
        <div class="fv-plugins-message-container invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>
      <div class="fv-row mb-8">
        <input placeholder="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" class="form-control bg-transparent mb-1 @error('password') is-invalid @enderror" required />
      </div>
      <div class="d-grid">
        <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
          <span class="indicator-label">@lang('Reset Password')</span>
        </button>
      </div>
    </x-forms.post>
  </div>
</div>
@endsection