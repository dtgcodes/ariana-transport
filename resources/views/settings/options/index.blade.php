@extends('layouts.app')
@section('title','Dynamic Lists')
@section('page-title','Dynamic Lists Manager')
@section('content')
<div class="grid" style="grid-template-columns:260px 1fr;gap:20px;align-items:start;">

    <!-- Category sidebar -->
    <div class="card">
        <div class="card-header"><span class="card-title">List Categories</span></div>
        <div class="card-body" style="padding:8px;">
            @foreach($categories as $key => $info)
                <a href="{{ route('settings.options.index', ['category' => $key]) }}"
                   style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;text-decoration:none;margin-bottom:2px;
                          {{ $active === $key ? 'background:#1d4ed8;color:#fff;' : 'color:#334155;' }}">
                    <i class="fas {{ $info['icon'] }}" style="width:18px;text-align:center;{{ $active === $key ? '' : 'color:#64748b;' }}"></i>
                    <span style="font-size:13px;font-weight:600;">{{ $info['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Active category management -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas {{ $categories[$active]['icon'] }}"></i> {{ $categories[$active]['label'] }}</span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;color:#16a34a;font-weight:600;font-size:13px;"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;margin-bottom:16px;color:#dc2626;font-weight:600;font-size:13px;"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</div>
            @endif

            <p style="font-size:13px;color:#64748b;margin-bottom:16px;">{{ $categories[$active]['description'] }}</p>

            @if($isEmpty)
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:14px 16px;margin-bottom:20px;">
                    <div style="font-size:13px;color:#92400e;margin-bottom:10px;"><i class="fas fa-circle-info"></i> No custom options yet — the system is currently using built-in defaults for this list. You can add your own below, or load the defaults to start editing them.</div>
                    <form method="POST" action="{{ route('settings.options.seed') }}">
                        @csrf
                        <input type="hidden" name="category" value="{{ $active }}">
                        <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-download"></i> Load Default Options</button>
                    </form>
                </div>
            @endif

            <!-- Add new option -->
            <form method="POST" action="{{ route('settings.options.store') }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:24px;padding:16px;background:#f8fafc;border-radius:10px;">
                @csrf
                <input type="hidden" name="category" value="{{ $active }}">
                <div class="form-group" style="margin:0;flex:1;min-width:200px;">
                    <label class="form-label">{{ $categories[$active]['has_label'] ? 'Value (code)' : 'Value' }}</label>
                    <input type="text" name="value" class="form-control" placeholder="{{ $categories[$active]['has_label'] ? 'e.g. 3' : 'e.g. Los Angeles, CA (POLA)' }}" required>
                </div>
                @if($categories[$active]['has_label'])
                <div class="form-group" style="margin:0;flex:1;min-width:200px;">
                    <label class="form-label">Label (display text)</label>
                    <input type="text" name="label" class="form-control" placeholder="e.g. Class 3 – Flammable Liquid">
                </div>
                @endif
                <div class="form-group" style="margin:0;width:100px;">
                    <label class="form-label">Order</label>
                    <input type="number" name="sort_order" class="form-control" placeholder="auto">
                </div>
                <div class="form-group" style="margin:0;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add</button>
                </div>
            </form>

            <!-- List -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px;">Order</th>
                            <th>Value</th>
                            @if($categories[$active]['has_label'])<th>Label</th>@endif
                            <th style="width:90px;">Active</th>
                            <th style="width:140px;text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($options as $opt)
                        <tr>
                            <form method="POST" action="{{ route('settings.options.update',$opt) }}" id="form-{{ $opt->id }}">
                                @csrf @method('PUT')
                            <td><input type="number" name="sort_order" value="{{ $opt->sort_order }}" class="form-control" style="width:70px;padding:6px 8px;" form="form-{{ $opt->id }}"></td>
                            <td><input type="text" name="value" value="{{ $opt->value }}" class="form-control" style="padding:6px 8px;" form="form-{{ $opt->id }}" required></td>
                            @if($categories[$active]['has_label'])
                            <td><input type="text" name="label" value="{{ $opt->label }}" class="form-control" style="padding:6px 8px;" form="form-{{ $opt->id }}"></td>
                            @endif
                            <td>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="checkbox" name="is_active" value="1" {{ $opt->is_active ? 'checked' : '' }} form="form-{{ $opt->id }}">
                                    <span style="font-size:12px;color:#64748b;">{{ $opt->is_active ? 'Yes' : 'No' }}</span>
                                </label>
                            </td>
                            <td style="text-align:right;white-space:nowrap;">
                                <button type="submit" form="form-{{ $opt->id }}" class="btn btn-sm btn-primary" title="Save"><i class="fas fa-save"></i></button>
                            </td>
                            </form>
                            <td style="display:none;"></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:24px;">No options found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($options->isNotEmpty())
            <div style="margin-top:16px;">
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin-bottom:10px;">Delete Options</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                @foreach($options as $opt)
                    <form method="POST" action="{{ route('settings.options.destroy',$opt) }}" onsubmit="return confirm('Delete &quot;{{ $opt->value }}&quot;?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="font-size:11px;padding:4px 10px;">
                            <i class="fas fa-trash"></i> {{ $opt->label ?: $opt->value }}
                        </button>
                    </form>
                @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
