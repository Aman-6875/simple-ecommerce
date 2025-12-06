@if($image)
    <div style="margin-top: 8px;">
        <img src="{{ Storage::url($image) }}" alt="Preview" style="width: {{ $size }}px; height: {{ $size }}px; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 4px; padding: 4px; background: white;">
    </div>
@endif
