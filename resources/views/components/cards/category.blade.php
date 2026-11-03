<div class="col-12 col-sm-6 col-md-4 mb-4">
    <a href="/category/{{ $category->slug }}" wire:navigate class="text-decoration-none">
        <div class="card border-0 rounded-4 shadow-sm text-center p-4 hover-shadow transition">
            <div class="d-flex flex-column align-items-center">
                <img src="{{ asset('/storage/' . $category->image) }}"
                    class="img-fluid rounded-circle border border-3 border-light shadow-sm" width="100" height="100">
                <h5 class="mt-3 fw-bold text-dark">{{ $category->name }}</h5>
            </div>
        </div>
    </a>
</div>