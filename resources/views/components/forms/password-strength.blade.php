@props([
    'inputSelector' => 'input[name="password"]',
    'submitSelector' => '',
])

<div
    class="password-strength-meter mt-3"
    data-password-strength-meter
    data-input-selector="{{ $inputSelector }}"
    data-submit-selector="{{ $submitSelector }}"
>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fs-7 fw-semibold text-gray-600">@lang('Password strength')</span>
        <span class="fs-7 fw-bold text-muted" data-strength-label></span>
    </div>

    <div class="d-flex align-items-center gap-2 mb-3" data-strength-bars>
        <div class="flex-grow-1 rounded h-5px bg-secondary bg-opacity-25" data-bar="1"></div>
        <div class="flex-grow-1 rounded h-5px bg-secondary bg-opacity-25" data-bar="2"></div>
        <div class="flex-grow-1 rounded h-5px bg-secondary bg-opacity-25" data-bar="3"></div>
        <div class="flex-grow-1 rounded h-5px bg-secondary bg-opacity-25" data-bar="4"></div>
    </div>

    <ul class="list-unstyled mb-0 fs-7 text-gray-600" data-strength-checklist>
        <li class="d-flex align-items-center mb-1" data-rule="length">
            <i class="bi bi-circle me-2 fs-7 text-muted" data-rule-icon></i>
            <span>@lang('Minimum 8 characters')</span>
        </li>
        <li class="d-flex align-items-center mb-1" data-rule="uppercase">
            <i class="bi bi-circle me-2 fs-7 text-muted" data-rule-icon></i>
            <span>@lang('At least 1 uppercase letter (A-Z)')</span>
        </li>
        <li class="d-flex align-items-center mb-1" data-rule="lowercase">
            <i class="bi bi-circle me-2 fs-7 text-muted" data-rule-icon></i>
            <span>@lang('At least 1 lowercase letter (a-z)')</span>
        </li>
        <li class="d-flex align-items-center mb-1" data-rule="number">
            <i class="bi bi-circle me-2 fs-7 text-muted" data-rule-icon></i>
            <span>@lang('At least 1 number (0-9)')</span>
        </li>
        <li class="d-flex align-items-center" data-rule="special">
            <i class="bi bi-circle me-2 fs-7 text-muted" data-rule-icon></i>
            <span>@lang('At least 1 special character (!@#$%^&*)')</span>
        </li>
    </ul>
</div>

@once
    @push('scripts')
        <script>
            (function () {
                var STRENGTH_LEVELS = {
                    0: { label: '', barClass: '', labelClass: 'text-muted', bars: 0 },
                    1: { label: 'Weak', barClass: 'bg-danger', labelClass: 'text-danger', bars: 1 },
                    2: { label: 'Weak', barClass: 'bg-danger', labelClass: 'text-danger', bars: 1 },
                    3: { label: 'Fair', barClass: 'bg-warning', labelClass: 'text-warning', bars: 2 },
                    4: { label: 'Good', barClass: 'bg-info', labelClass: 'text-info', bars: 3 },
                    5: { label: 'Strong', barClass: 'bg-success', labelClass: 'text-success', bars: 4 }
                };

                var ALL_BAR_CLASSES = ['bg-danger', 'bg-warning', 'bg-info', 'bg-success', 'bg-secondary', 'bg-opacity-25'];
                var ALL_LABEL_CLASSES = ['text-muted', 'text-danger', 'text-warning', 'text-info', 'text-success'];

                function evaluatePassword(value) {
                    return {
                        length: value.length >= 8,
                        uppercase: /[A-Z]/.test(value),
                        lowercase: /[a-z]/.test(value),
                        number: /[0-9]/.test(value),
                        special: /[^A-Za-z0-9\s]/.test(value)
                    };
                }

                function initPasswordToggle(button) {
                    if (button.dataset.passwordToggleInitialized === 'true') {
                        return;
                    }
                    button.dataset.passwordToggleInitialized = 'true';

                    button.addEventListener('click', function () {
                        var wrapper = button.closest('.position-relative') || button.parentElement;
                        var input = wrapper ? wrapper.querySelector('input[type="password"], input[type="text"]') : null;
                        if (!input) {
                            return;
                        }

                        var isPassword = input.getAttribute('type') === 'password';
                        input.setAttribute('type', isPassword ? 'text' : 'password');

                        var icons = button.querySelectorAll('i');
                        icons.forEach(function (icon) {
                            icon.classList.toggle('d-none');
                        });
                    });
                }

                function initPasswordStrengthMeter(container) {
                    if (container.dataset.passwordStrengthInitialized === 'true') {
                        return;
                    }
                    container.dataset.passwordStrengthInitialized = 'true';

                    var form = container.closest('form');
                    if (!form) {
                        return;
                    }

                    var inputSelector = container.getAttribute('data-input-selector') || 'input[name="password"]';
                    var submitSelector = container.getAttribute('data-submit-selector');
                    var input = form.querySelector(inputSelector);
                    var submitBtn = submitSelector
                        ? form.querySelector(submitSelector)
                        : form.querySelector('button[type="submit"], input[type="submit"]');

                    if (!input) {
                        return;
                    }

                    var labelEl = container.querySelector('[data-strength-label]');
                    var bars = container.querySelectorAll('[data-strength-bars] [data-bar]');
                    var ruleItems = container.querySelectorAll('[data-strength-checklist] [data-rule]');

                    function update() {
                        var value = input.value || '';
                        var results = evaluatePassword(value);
                        var score = 0;

                        Object.keys(results).forEach(function (key) {
                            if (results[key]) {
                                score++;
                            }
                        });

                        var allMet = score === 5;
                        var level = value.length === 0 ? STRENGTH_LEVELS[0] : STRENGTH_LEVELS[score];

                        if (labelEl) {
                            ALL_LABEL_CLASSES.forEach(function (cls) {
                                labelEl.classList.remove(cls);
                            });
                            labelEl.classList.add(level.labelClass);
                            labelEl.textContent = level.label;
                        }

                        bars.forEach(function (bar, index) {
                            ALL_BAR_CLASSES.forEach(function (cls) {
                                bar.classList.remove(cls);
                            });
                            if (index < level.bars && level.barClass) {
                                bar.classList.add(level.barClass);
                            } else {
                                bar.classList.add('bg-secondary', 'bg-opacity-25');
                            }
                        });

                        ruleItems.forEach(function (item) {
                            var ruleName = item.getAttribute('data-rule');
                            var passed = Boolean(results[ruleName]);
                            var icon = item.querySelector('[data-rule-icon]');

                            item.classList.toggle('text-success', passed);
                            item.classList.toggle('fw-semibold', passed);
                            item.classList.toggle('text-gray-600', !passed);

                            if (icon) {
                                icon.classList.toggle('bi-check-circle-fill', passed);
                                icon.classList.toggle('text-success', passed);
                                icon.classList.toggle('bi-circle', !passed);
                                icon.classList.toggle('text-muted', !passed);
                            }
                        });

                        if (submitBtn) {
                            submitBtn.disabled = !allMet;
                        }

                        return allMet;
                    }

                    input.addEventListener('input', update);
                    input.addEventListener('change', update);

                    form.addEventListener('submit', function (event) {
                        if (!update()) {
                            event.preventDefault();
                            input.focus();
                        }
                    });

                    update();
                }

                function initAll() {
                    document.querySelectorAll('[data-password-toggle]').forEach(initPasswordToggle);
                    document.querySelectorAll('[data-password-strength-meter]').forEach(initPasswordStrengthMeter);
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initAll);
                } else {
                    initAll();
                }
            })();
        </script>
    @endpush
@endonce
