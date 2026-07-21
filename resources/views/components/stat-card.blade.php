@props([
    'title',
    'value',
    'icon'
])
<div class="card shadow-sm border-0 h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-muted">
                    {{ $title }}
                </h6>
                <h3 class="fw-bold">
                    {{ $value }}
                </h3>
            </div>
            <i class="bi {{ $icon }} fs-1 text-primary"></i>
        </div>
    </div>
</div>