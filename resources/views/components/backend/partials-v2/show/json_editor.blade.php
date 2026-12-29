@php
    $displayValue = $value ?? '';
    if (is_string($displayValue) && $displayValue !== '') {
        $decoded = json_decode($displayValue, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $displayValue = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }
    }
@endphp
<div class="form-group mb-4">
    <label class="col-form-label font-weight-bold">{{ __($field['label']) }}</label>
    <pre class="bg-light border rounded p-3 mb-0" style="max-height: 360px; overflow: auto; font-size: 13px;">{{ $displayValue }}</pre>
</div>
