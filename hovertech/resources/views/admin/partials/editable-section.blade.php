<section class="ht-admin-panel">
    <h2 class="h4 mb-3">{{ $title }}</h2>
    <div class="ht-admin-grid">
        @foreach ($items as $item)
            <div class="ht-admin-row">
                <h3 class="h5">Item {{ $loop->iteration }}</h3>
                @foreach ($fields as $field => $label)
                    <div class="ht-admin-field">
                        <label>{{ $label }}</label>
                        @if (in_array($field, ['description', 'answer', 'quote', 'excerpt', 'features'], true))
                            <textarea name="{{ $name }}[{{ $item->id }}][{{ $field }}]">@if ($field === 'features'){{ implode("\n", $item->features ?? []) }}@else{{ $item->{$field} }}@endif</textarea>
                        @elseif ($field === 'image')
                            <input name="{{ $name }}[{{ $item->id }}][{{ $field }}]" value="{{ $item->{$field} }}" placeholder="https://drive.google.com/file/d/FILE_ID/view atau https://...">
                            <small class="ht-admin-help">Gunakan link Google Drive dengan akses "Anyone with the link", atau URL gambar langsung. Path lokal lama tetap bisa dipakai.</small>
                        @else
                            <input name="{{ $name }}[{{ $item->id }}][{{ $field }}]" value="{{ $item->{$field} }}">
                        @endif
                    </div>
                @endforeach
                <label>
                    <input type="checkbox" name="{{ $name }}[{{ $item->id }}][is_active]" value="1" @checked($item->is_active)>
                    Aktif
                </label>
                @if (($hasFeatured ?? false) && array_key_exists('is_featured', $item->getAttributes()))
                    <label class="ms-3">
                        <input type="checkbox" name="{{ $name }}[{{ $item->id }}][is_featured]" value="1" @checked($item->is_featured)>
                        Featured
                    </label>
                @endif
            </div>
        @endforeach
    </div>
</section>
