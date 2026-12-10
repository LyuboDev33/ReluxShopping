@props([
    'products' => [],
])

@forelse ($products as $product)
    <!--Product All Single Start-->
    <div class="col-xl-3 col-lg-4 col-md-6" id="product-{{ $product->id }}">
        <div class="product__all-single shadow bg-white">
            <div class="product__all-img">
                @if ($product->main_image)
                    <img src="{{ asset('assets/images/products/' . $product->main_image) }}" alt="{{ $product->name }}" />
                    <img src="{{ asset('assets/images/products/' . $product->main_image) }}" alt="{{ $product->name }}" />
                @else
                    <img src="{{ asset('assets/images/shop/shop-product-1-1.jpg') }}" alt="{{ $product->name }}" />
                    <img src="{{ asset('assets/images/shop/shop-product-1-1.jpg') }}" alt="{{ $product->name }}" />
                @endif
            </div>

            <div class="product__all-content">

                <h4 class="product__all-title">
                    <a href="{{ route('admin.products.show', $product->slug) }}">
                        {{ $product->name }}
                    </a>
                </h4>

                <p class="product__all-price">
                    @if ($product->discount)
                        <del class="text-muted me-2">
                            {{ number_format($product->price, 2) }} €
                        </del>

                        <span class="text-danger">
                            {{ number_format($product->price - ($product->price * $product->discount) / 100, 2) }} €
                        </span>
                        (-{{ $product->discount }}%)
                    @else
                        {{ number_format($product->price, 2) }} €
                    @endif
                </p>

                {{-- Categories --}}
                @if ($product->categories->isNotEmpty())
                    <p class="small text-muted mb-1">
                        {{ $product->categories->pluck('name')->join(', ') }}
                    </p>
                @endif

                <div class="product__all-btn-box d-flex gap-2 flex-column pe-3 ps-3">

                    @if ($product->stock <= 0)
                        <button type="button"
                            class="btn btn-success text-white rounded-pill p-2 activate-product-btn"
                            data-product-id="{{ $product->id }}"
                            data-url="{{ route('admin.products.activate', $product->id) }}">
                            Направи активен
                        </button>
                    @endif

                    <a class="btn btn-info p-2 text-white rounded-pill"
                        href="{{ route('admin.products.show', $product->slug) }}">
                        Редактирай
                    </a>

                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                        onsubmit="return confirm('Сигурен ли си, че искаш да изтриеш този продукт?');" class="m-0">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="btn btn-danger text-white btn-outline-danger btn-sm rounded-5 p-2 w-100">
                            Изтрий
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!--Product All Single End-->
@empty
    <div class="col-12">
        <div class="alert alert-info">
            Все още няма създадени продукти.
            <a href="{{ route('admin.products.create') }}">Създай първия</a>.
        </div>
    </div>
@endforelse
