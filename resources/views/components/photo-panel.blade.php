{{-- Usage: @include('components.photo-panel', ['model' => $exportJob, 'modelType' => 'App\\Models\\ExportContainerJob']) --}}
@php
    $photoTypes = ['general' => 'General', 'before' => 'Before', 'after' => 'After', 'damage' => 'Damage', 'container' => 'Container', 'delivery' => 'Delivery', 'vehicle' => 'Vehicle'];
    $photos = $model->photos()->orderBy('photo_type')->orderBy('created_at','desc')->get()->groupBy('photo_type');
@endphp

<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-images" style="color:#1d4ed8;"></i> Photos ({{ $model->photos()->count() }})</span>
        <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('photo-upload-panel').classList.toggle('hidden')">
            <i class="fas fa-upload"></i> Upload Photos
        </button>
    </div>

    {{-- Upload Panel --}}
    <div id="photo-upload-panel" class="hidden" style="padding:20px;border-bottom:1px solid #f1f5f9;background:#f8fafc;">
        <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="photoable_type" value="{{ $modelType }}">
            <input type="hidden" name="photoable_id" value="{{ $model->id }}">
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">Photo Type</label>
                    <select name="photo_type" class="form-control form-select" required>
                        @foreach($photoTypes as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Caption (Optional)</label>
                    <input type="text" name="caption" class="form-control" placeholder="Brief description...">
                </div>
                <div class="form-group">
                    <label class="form-label">Select Photos *</label>
                    <input type="file" name="photos[]" class="form-control" accept="image/*" multiple required>
                    <div class="form-text">JPEG, PNG, WebP. Max 8MB each. Multiple allowed.</div>
                </div>
            </div>
            <div id="photo-preview-grid" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;"></div>
            <button type="submit" class="btn btn-success"><i class="fas fa-cloud-upload-alt"></i> Upload</button>
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('photo-upload-panel').classList.add('hidden')">Cancel</button>
        </form>
    </div>

    {{-- Gallery --}}
    <div class="card-body">
        @if($model->photos()->count() === 0)
            <div class="empty-state" style="padding:30px;">
                <i class="fas fa-camera" style="font-size:36px;color:#cbd5e1;display:block;margin-bottom:12px;"></i>
                <p style="color:#94a3b8;">No photos uploaded yet. Click "Upload Photos" to add.</p>
            </div>
        @else
            @foreach($photoTypes as $typeKey => $typeLabel)
                @if(isset($photos[$typeKey]) && $photos[$typeKey]->count() > 0)
                    <div style="margin-bottom:24px;">
                        <h4 style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                            <i class="fas fa-tag"></i> {{ $typeLabel }} Photos ({{ $photos[$typeKey]->count() }})
                        </h4>
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;">
                            @foreach($photos[$typeKey] as $photo)
                                <div class="photo-card" style="border-radius:10px;overflow:hidden;border:1px solid #e2e8f0;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.06);">
                                    <a href="{{ Storage::url($photo->file_path) }}" target="_blank" style="display:block;">
                                        <img src="{{ Storage::url($photo->file_path) }}"
                                             alt="{{ $photo->caption ?? $photo->file_name }}"
                                             style="width:100%;height:130px;object-fit:cover;display:block;">
                                    </a>
                                    <div style="padding:8px;">
                                        @if($photo->caption)
                                            <div style="font-size:12px;color:#374151;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $photo->caption }}">{{ $photo->caption }}</div>
                                        @endif
                                        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ $photo->created_at->format('d M Y') }}</div>
                                        <div style="display:flex;gap:6px;margin-top:6px;">
                                            <a href="{{ Storage::url($photo->file_path) }}" target="_blank" class="btn btn-sm btn-info" style="padding:3px 8px;font-size:11px;flex:1;justify-content:center;">
                                                <i class="fas fa-expand"></i>
                                            </a>
                                            <form method="POST" action="{{ route('photos.destroy', $photo) }}" onsubmit="return confirm('Delete this photo?')" style="flex:1;">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger" style="padding:3px 8px;font-size:11px;width:100%;justify-content:center;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</div>

<style>
.hidden { display: none !important; }
.photo-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.12); transform: translateY(-2px); transition: all .15s; }
</style>
<script>
document.querySelector('input[name="photos[]"]')?.addEventListener('change', function(e) {
    const preview = document.getElementById('photo-preview-grid');
    preview.innerHTML = '';
    [...e.target.files].forEach(file => {
        const reader = new FileReader();
        reader.onload = ev => {
            const div = document.createElement('div');
            div.style.cssText = 'position:relative;width:100px;height:80px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;';
            div.innerHTML = `<img src="${ev.target.result}" style="width:100%;height:100%;object-fit:cover;">
                <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.5);color:#fff;font-size:10px;padding:2px 4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${file.name}</div>`;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});
</script>
