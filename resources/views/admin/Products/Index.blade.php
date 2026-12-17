<x-backend>


    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <h3 class="mb-0">Всички продукти админ табло</h3>

        <a class="btn btn-info" href="{{ route('admin.products.index.inactive') }}">
            Виж неактивните продукти

        </a>

        <div class="product-search-bar d-flex gap-2">

            <div class="position-relative">
                <i class="fa-solid fa-magnifying-glass product-search-icon"></i>
                <input type="text" class="form-control product-search-input" placeholder="Търси по име">
            </div>

            <div class="position-relative">
                <i class="fa-solid fa-barcode product-search-icon"></i>
                <input type="text" class="form-control product-search-input" placeholder="Търси по каталожен номер">
            </div>

        </div>

        <a class="btn btn-secondary rounded-pill px-4" href="{{ route('admin.products.create') }}">
            <i class="fa-solid fa-plus me-2"></i>
            Създай продукт
        </a>

    </div>
    <hr>

    {{-- Flash messages --}}
    @if (session('successDelete'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('successDelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!--Product Start-->
    <section class="product">
        <div class="container">
            <div class="row">

                <div class="col-12">
                    <div class="product__items">

                        {{-- Results header --}}
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="product__showing-result">
                                    <div class="product__showing-text-box">
                                        <p class="product__showing-text">
                                            Показване на
                                            {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
                                            от {{ $products->total() }} общо
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Products grid --}}
                        <div class="product__all">
                            <div class="row">

                                @include('admin.components.admin-products', $products)

                            </div>
                        </div>

                        {{-- Pagination --}}
                        @if ($products->hasPages())
                            <div class="row mt-4">
                                <div class="col-12 d-flex justify-content-center">
                                    {{ $products->links() }}
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--Product End-->
    <dialog id="activate-product-modal" class="activate-product-modal">

        <div class="activate-modal-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <h4>Активиране на продукт</h4>

        <p>Сигурни ли сте, че искате да направите този продукт активен?</p>

        <input type="hidden" id="activate-product-id">
        <input type="hidden" id="activate-product-url">
        <input type="hidden" id="activate-product-token" value="{{ csrf_token() }}">

        <div id="activate-product-error" class="text-danger mb-3" role="alert"></div>

        <div class="activate-modal-actions">
            <button type="button" id="cancel-product-activation" class="activate-modal-cancel">
                Отказ
            </button>

            <button type="button" id="confirm-product-activation" class="activate-modal-confirm">
                Да, активирай
            </button>
        </div>

    </dialog>

    <script>
        $(document).ready(function() {

            const modal = $('#activate-product-modal')[0];

            $(document).on('click', '.activate-product-btn', function() {
                $('#activate-product-id').val($(this).data('product-id'));
                $('#activate-product-url').val($(this).data('url'));
                $('#activate-product-error').text('');

                modal.showModal();
            });

            $('#cancel-product-activation').on('click', function() {
                modal.close();
            });

            $('#confirm-product-activation').on('click', function() {

                const productId = $('#activate-product-id').val();
                const url = $('#activate-product-url').val();
                const button = $(this);

                button.prop('disabled', true).text('Активиране...');
                $('#cancel-product-activation').prop('disabled', true);
                $('#activate-product-error').text('');

                $.ajax({
                    url: url,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('#activate-product-token').val()
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            modal.close();

                            $('#product-' + productId).fadeOut(600, function() {
                                $(this).remove();
                            });
                        } else {
                            $('#activate-product-error').text(
                                'Възникна грешка при активирането.');
                        }
                    },
                    error: function() {
                        $('#activate-product-error').text(
                            'Възникна грешка. Моля, опитайте отново.');
                    },
                    complete: function() {
                        button.prop('disabled', false).text('Да, активирай');
                        $('#cancel-product-activation').prop('disabled', false);
                    }
                });

            });

            $(modal).on('cancel', function(event) {
                if ($('#confirm-product-activation').prop('disabled')) {
                    event.preventDefault();
                }
            });

        });
    </script>

</x-backend>
