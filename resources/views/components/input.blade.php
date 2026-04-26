 @props(['label' => '', 'type' => 'text', 'name', 'value' => old($name), 'placeholder' => ''])
 <div class="m-3">
     @if ($label)
         <label>{{ $label }}</label>
     @endif
     <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror"
         placeholder="{{ $placeholder }}" name="{{ $name }}" value="{{ $value }}">
     @if ($type == 'file' && $value)
         @php $previewSrc = str_starts_with($value, 'http') ? $value : asset('storage/' . $value); @endphp
         <img class="img-thumbnail" width="80" src="{{ $previewSrc }}" alt="">
     @endif
     @error($name)
         <span class="invalid-feedback">{{ $message }}</span>
     @enderror
 </div>
