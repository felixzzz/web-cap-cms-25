@php
    $rawValue = $value ?? '[]';
    $blocks = [];
    $prettyJson = '';

    if (is_string($rawValue) && trim($rawValue) !== '') {
        $parsed = json_decode($rawValue, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
            $blocks = $parsed;
            $prettyJson = json_encode($parsed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $prettyJson = $rawValue;
        }
    } elseif (is_array($rawValue)) {
        $blocks = $rawValue;
        $prettyJson = json_encode($rawValue, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    $collapseId = 'rawJson_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $aliasComponent ?? 'blocks');
@endphp

<div class="form-group mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <label class="col-form-label fw-bold mb-0">{{ __($field['label']) }} ({{ count($blocks) }})</label>
        <button
            class="btn btn-sm btn-light-dark"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#{{ $collapseId }}"
            aria-expanded="false"
            aria-controls="{{ $collapseId }}"
        >
            <i class="fas fa-code me-1"></i> Toggle Raw JSON
        </button>
    </div>

    @if (count($blocks) === 0)
        <div class="alert alert-secondary mb-0">No blocks configured.</div>
    @else
        <div class="list-group mb-3">
            @foreach ($blocks as $index => $block)
                @php
                    $blockData = is_array($block['data'] ?? null) ? $block['data'] : [];
                    $summary = $blockData['title_en'] ?? $blockData['title_id'] ?? $blockData['section_title_en'] ?? $blockData['section_title_id'] ?? '';
                    $summary = trim(preg_replace('/\s+/', ' ', strip_tags((string) $summary)));
                @endphp
                <div class="list-group-item">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-secondary">#{{ $index + 1 }}</span>
                            <span class="badge badge-light-info">{{ $block['type'] ?? 'unknown' }}</span>
                            <span class="fw-semibold text-dark">{{ $summary ?: ($block['id'] ?? '-') }}</span>
                        </div>
                        <code class="text-muted fs-8">{{ $block['id'] ?? '-' }}</code>
                    </div>

                    @if (($block['type'] ?? '') === 'tab_switcher' && !empty($blockData['tabs']) && is_array($blockData['tabs']))
                        <div class="mt-2 ps-4 border-start">
                            @foreach ($blockData['tabs'] as $tab)
                                <div class="fs-8 text-muted mb-1">
                                    <strong>Tab:</strong> {{ $tab['label_en'] ?? ($tab['id'] ?? 'Tab') }}
                                    ({{ is_array($tab['blocks'] ?? null) ? count($tab['blocks']) : 0 }} blocks)
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="collapse" id="{{ $collapseId }}">
        <pre class="bg-light border rounded p-3 mb-0" style="max-height: 360px; overflow: auto; font-size: 13px;">{{ $prettyJson }}</pre>
    </div>
</div>
