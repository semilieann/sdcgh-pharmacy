{{--
    One labelled field of an admin form, with its saved or last typed value and its error.
    Parameters: $name, $label, $value. Optional: $type (an input type, "textarea" or "select"),
    $options (value => label, for a select), $required, $placeholder, $hint, $full (whole row), $attributes.
--}}
@php
  $type = $type ?? 'text';
  $current = old($name, $value ?? '');
@endphp
<label @class(['buy-field', 'buy-full' => $full ?? false])>
  <span>{{ $label }}{{ ($required ?? false) ? ' *' : '' }}</span>
  @if ($type === 'select')
  <select name="{{ $name }}" @class(['is-wrong' => $errors->has($name)]) @required($required ?? false)>
    @foreach ($options as $key => $text)
    <option value="{{ $key }}" @selected((string) $key === (string) $current)>{{ $text }}</option>
    @endforeach
  </select>
  @elseif ($type === 'textarea')
  <textarea name="{{ $name }}" rows="3" placeholder="{{ $placeholder ?? '' }}" @class(['is-wrong' => $errors->has($name)]) @required($required ?? false)>{{ $current }}</textarea>
  @else
  <input type="{{ $type }}" name="{{ $name }}" @if ($type !== 'file') value="{{ $current }}" @endif placeholder="{{ $placeholder ?? '' }}"
    @class(['is-wrong' => $errors->has($name)]) @required($required ?? false) @foreach ($attributes ?? [] as $key => $text) {{ $key }}="{{ $text }}" @endforeach>
  @endif
  @isset($hint)
  <small>{{ $hint }}</small>
  @endisset
  @error($name)
  <small class="buy-error">{{ $message }}</small>
  @enderror
</label>
