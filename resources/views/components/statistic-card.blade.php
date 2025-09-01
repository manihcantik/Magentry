<div class="card bg-white shadow-sm mb-4">
    <div class="card-body d-flex align-items-center">
        <div class="me-3">
            <span class="bg-{{ $color ?? 'primary' }} rounded-circle p-3 text-white d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="{{ $icon ?? 'bi bi-info-circle' }} fs-4"></i>
            </span>
        </div>
        <div>
            <h5 class="mb-1">{{ $title ?? 'Title' }}</h5>
            <p class="fs-4 fw-bold mb-0">{{ $value ?? '0' }}</p>
        </div>
    </div>
</div>