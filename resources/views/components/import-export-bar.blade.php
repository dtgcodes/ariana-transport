{{--
  Props:
  $exportRoute   - route name for Excel export (e.g. 'excel.export.export_jobs')
  $importRoute   - route name for import POST (e.g. 'excel.import.export_jobs')
  $templateType  - template key (e.g. 'export_jobs')
  $exportParams  - array of query params to pass to export (optional)
--}}
<div class="import-export-bar" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
    {{-- Export Button --}}
    <a href="{{ route($exportRoute, $exportParams ?? []) }}"
       class="btn btn-success btn-sm">
        <i class="fas fa-file-excel"></i> Export Excel
    </a>

    {{-- Template Download --}}
    <a href="{{ route('excel.template', $templateType) }}"
       class="btn btn-secondary btn-sm">
        <i class="fas fa-download"></i> Template
    </a>

    {{-- Import Toggle --}}
    <button type="button" class="btn btn-info btn-sm" onclick="document.getElementById('import-panel-{{ $templateType }}').classList.toggle('hidden')">
        <i class="fas fa-file-upload"></i> Import Excel
    </button>
</div>

<div id="import-panel-{{ $templateType }}" class="hidden" style="margin-top:12px;padding:16px;background:#f0f9ff;border:1px solid #bfdbfe;border-radius:10px;">
    <form method="POST" action="{{ route($importRoute) }}" enctype="multipart/form-data">
        @csrf
        <div style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap;">
            <div class="form-group" style="margin-bottom:0;flex:1;min-width:200px;">
                <label class="form-label" style="color:#1d4ed8;"><i class="fas fa-file-excel"></i> Select Excel / CSV File</label>
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                <div class="form-text">Accepted: .xlsx .xls .csv — <a href="{{ route('excel.template', $templateType) }}" style="color:#1d4ed8;">Download template</a> first</div>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('import-panel-{{ $templateType }}').classList.add('hidden')">Cancel</button>
            </div>
        </div>
    </form>
</div>
