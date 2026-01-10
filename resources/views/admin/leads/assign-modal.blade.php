{{-- Assign Lead Modal Content --}}
@php
    // Existing assignments
    $ra_id = $lead->Further->first()?->assigned_user ?? 0;

    $main_assign_id =
        $lead->QC->first()?->qc_id ??
        $lead->CJ->first()?->cj_id ??
        $lead->Assigntob2b?->user_id ??
        0;
@endphp

<div class="row g-3">

    {{-- Assign Retail Associate --}}
    <div class="col-md-6">
        <label class="form-label">Assign Retail Associate</label>
        <select class="form-control"
            onchange="changestatus22('{{ $lead->id }}', this.value)">
            <option value="">Select RA</option>
            @foreach($retailers as $ra)
                <option value="{{ $ra->id }}"
                    {{ $ra_id == $ra->id ? 'selected' : '' }}>
                    {{ $ra->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Assign SRA / QC / CJ / B2B --}}
    <div class="col-md-6">
        <label class="form-label">Assign SRA / QC / CJ / B2B</label>
        <select class="form-control"
            onchange="changestatus('{{ $lead->id }}', this.value)">
            <option value="">Select User</option>
            @foreach($staff as $s)
                <option value="{{ $s->id }}"
                    {{ $main_assign_id == $s->id ? 'selected' : '' }}>
                    {{ $s->name }} - {{ $s->role }}
                </option>
            @endforeach
        </select>
        <span id="status_{{ $lead->id }}"></span>
    </div>

    {{-- Assign Customer Executive --}}
    <div class="col-md-6">
        <label class="form-label">Assign Customer Executive</label>
        <select class="form-control"
            onchange="changestatus('{{ $lead->id }}', this.value)">
            <option value="">Select CE</option>
            @foreach($staff1 as $ce)
                <option value="{{ $ce->id }}">
                    {{ $ce->name }} - {{ $ce->role }}
                </option>
            @endforeach
        </select>
        <span id="status11_{{ $lead->id }}"></span>
    </div>

    {{-- Assign DRM --}}
    <div class="col-md-6">
        <label class="form-label">Assign DRM</label>
        <select class="form-control"
            onchange="changedrmstatus('{{ $lead->id }}', this.value)">
            <option value="">Select DRM</option>
            @foreach($drms as $drm)
                <option value="{{ $drm->id }}">
                    {{ $drm->name }} - {{ $drm->role }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Assign CA --}}
    <div class="col-md-6">
        <label class="form-label">Assign CA</label>
        <select class="form-control"
            onchange="assignto_fbca(this.value,'{{ $lead->id }}')">
            <option value="">Select CA</option>
            @foreach($cas as $ca)
                <option value="{{ $ca->id }}">
                    {{ $ca->name }} - {{ $ca->role }}
                </option>
            @endforeach
        </select>
    </div>

</div>
