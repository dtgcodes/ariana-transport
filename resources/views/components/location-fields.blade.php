@php
    $cityVal   = old($prefix.'_city',   optional($model)->{$prefix.'_city'} ?? '');
    $countyVal = old($prefix.'_county', optional($model)->{$prefix.'_county'} ?? '');
    $stateVal  = old($prefix.'_state',  optional($model)->{$prefix.'_state'} ?? '');
    $addrVal   = old($addressField,     optional($model)->{$addressField} ?? '');
@endphp
<div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">{{ $sectionLabel }}</div>
<div class="grid grid-3">
    <div class="form-group">
        <label class="form-label">State</label>
        <select name="{{ $prefix }}_state" class="form-control form-select">
            <option value="">Select State</option>
            @foreach($states as $abbr => $name)
                <option value="{{ $abbr }}" {{ $stateVal==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group"><label class="form-label">County</label><input type="text" name="{{ $prefix }}_county" class="form-control" value="{{ $countyVal }}" placeholder="e.g. Harris"></div>
    <div class="form-group"><label class="form-label">City</label><input type="text" name="{{ $prefix }}_city" class="form-control" value="{{ $cityVal }}"></div>
    <div class="form-group" style="grid-column:span 3;"><label class="form-label">{{ $addressLabel }}</label><input type="text" name="{{ $addressField }}" class="form-control" value="{{ $addrVal }}" placeholder="{{ $addressPlaceholder ?? 'Street address' }}"></div>
</div>
