<x-forms.patch :action="route('frontend.auth.password.change')">
    <div class="mb-3 row">
        <label for="current_password" class="col-md-3 col-form-label text-md-right">@lang('Current Password')</label>

        <div class="col-md-9">
            <input type="password" name="current_password" class="form-control" placeholder="{{ __('Current Password') }}" maxlength="100" required autofocus />
        </div>
    </div><!--form-group-->

    <div class="mb-3 row">
        <label for="password" class="col-md-3 col-form-label text-md-right">@lang('New Password')</label>

        <div class="col-md-9">
            <div class="position-relative">
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('New Password') }}" maxlength="100" autocomplete="new-password" required />
                <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-password-toggle>
                    <i class="bi bi-eye-slash fs-2"></i>
                    <i class="bi bi-eye fs-2 d-none"></i>
                </span>
            </div>
            <x-forms.password-strength />
            @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div><!--form-group-->

    <div class="mb-3 row">
        <label for="password_confirmation" class="col-md-3 col-form-label text-md-right">@lang('New Password Confirmation')</label>

        <div class="col-md-9">
            <input type="password" name="password_confirmation" class="form-control" placeholder="{{ __('New Password Confirmation') }}" maxlength="100" required />
        </div>
    </div><!--form-group-->

    <div class="mb-3 row mb-0">
        <div class="col-md-12 text-right">
            <button class="btn btn-sm btn-primary float-right" type="submit">@lang('Update Password')</button>
        </div>
    </div><!--form-group-->
</x-forms.patch>
