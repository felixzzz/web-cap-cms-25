@php
    $oldDotKey = rtrim(str_replace(['[', ']'], ['.', ''], $component), '.');
    $oldValue = old($oldDotKey);
    $rawValue = $oldValue !== null ? $oldValue : ($value ?? '[]');

    $decodedBlocks = [];
    if (is_string($rawValue) && trim($rawValue) !== '') {
        $parsed = json_decode($rawValue, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
            $decodedBlocks = $parsed;
        }
    } elseif (is_array($rawValue)) {
        $decodedBlocks = $rawValue;
    }

    $disk = config('filesystems.default');
    $storageUrl = config("filesystems.disks.$disk.url") ?: '';
    if (!$storageUrl) {
        try {
            $storageUrl = \Illuminate\Support\Facades\Storage::disk($disk)->url('');
        } catch (\Throwable $e) {
            $storageUrl = '';
        }
    }
    $frontendUrl = rtrim(config('app.frontend_url', env('FRONTEND_URL', '')), '/');
@endphp

<div class="form-group mb-4">
    <block-manager-component
        label="{{ __($field['label']) }}"
        component="{{ $component }}"
        :initial-value="{{ json_encode($decodedBlocks, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
        upload-url="{{ url(config('app.admin_prefix', 'antiadmin') . '/page/image') }}"
        storage-url="{{ rtrim($storageUrl, '/') }}"
        frontend-url="{{ $frontendUrl }}"
    ></block-manager-component>
</div>
