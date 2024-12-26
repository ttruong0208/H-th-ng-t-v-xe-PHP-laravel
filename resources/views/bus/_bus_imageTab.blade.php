<div class="d-flex flex-column w-100 h-100 m-2">
    <div id="carousel-img-{{ $key }}" class="carousel slide" data-bs-ride="true">
        <div class="carousel-inner">
            @foreach ($imgCompany as $i => $image)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <img src="{{ reset($image['files']) }}" class="img-child"
                        alt="{{ $image['alt']['vi'] }}">
                    <div class="carousel-caption d-none d-md-block p-0 m-0">
                        {{ $image['caption']['vi'] }}
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button"
            data-bs-target="#carousel-img-{{ $key }}" data-bs-slide="prev">
            <div class="carousel-icon">
                <i class="fa-solid fa-chevron-left"></i>
                <span class="visually-hidden">Tiếp theo</span>
            </div>
        </button>
        <button class="carousel-control-next" type="button"
            data-bs-target="#carousel-img-{{ $key }}" data-bs-slide="next">
            <div class="carousel-icon">
                <i class="fa-solid fa-chevron-right"></i>
                <span class="visually-hidden">Lùi lại</span>
            </div>
        </button>
    </div>
</div>
