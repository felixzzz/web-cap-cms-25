<hr>
<div class="form-group row {{ $component['keyName'] }}">
    <label class="col-md-2 col-form-label">{{ $component['label'] }}</label>
    <div class="col-md-10">
        @foreach($component['fields'] as $field)
            @php
                $value = '';
                $fieldName = $component['keyName'] .'['. $field['name'] .']';
                $aliasComponent = $component['keyName'] .'_'. $field['name'];
                $options = $field['options'] ?? [];

                if (isset($meta[$component['keyName']])) {
                    if (isset($meta[$component['keyName']]->{$field['name']})) {
                        $value = $meta[$component['keyName']]->{$field['name']};
                    } else {
                        $value = '';
                    }
                }

            @endphp
            @php
                $showFieldView = View::exists('components.backend.partials-v2.show.' . $field['type'])
                    ? 'components.backend.partials-v2.show.' . $field['type']
                    : (View::exists('components.backend.component-base.show.' . $field['type'])
                        ? 'components.backend.component-base.show.' . $field['type']
                        : null);
            @endphp
            @if($showFieldView)
                @include($showFieldView,
                    [
                        'field' => $field,
                        'component' => $fieldName,
                        'nameComponent' => $fieldName,
                        'value' => $value ?? '',
                        'aliasComponent' => $aliasComponent,
                        'loopIndex' => $loopIndex,
                        'section' =>  $component['keyName'],
                        'postId' =>  $postId,
                        'options' => $options,
                    ]
                )
            @elseif(config('app.env') != 'production')
                <pre>{!! print_r($field,1) !!}</pre>
            @endif
        @endforeach
    </div>
</div>
