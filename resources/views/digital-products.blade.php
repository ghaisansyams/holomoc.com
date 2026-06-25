@extends('layouts.user')
@section('title', 'Digital Products')
@section('meta_description', 'Explore digital products and interactive media solutions including immersive content, real-time visuals, and multimedia systems for experiential projects.')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 id="category-name">Digital Products</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first"></div>
        </div>
    </div>
    <div class="row justify-content-end g-2 mb-4">
        <div class="col-12 col-md-3 order-last order-md-first">
            <select class="form-select" id="sort-select">
                <option value="desc">Latest</option>
                <option value="asc">Oldest</option>
            </select>
        </div>
        <div class="col-12 col-md-3 order-first order-md-last">
            <input type="text" class="form-control" id="search-input" placeholder="Search">
        </div>
    </div>
    <section class="section">
        <div id="loading" class="text-center my-5" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <div class="row g-3 mb-5" id="digital-products-container"></div>

        <div class="row">
            <div class="col-12">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0" id="pagination-container"></ul>
                </nav>
            </div>
        </div>
    </section>
</div>
@endsection
@push('script')
<script>
$(document).ready(function () {
    let currentPage = 1;
    let currentSearch = '';
    let currentSort = 'desc';

    function loadDigitalProducts(page = 1) {
        $('#loading').show();
        $('#digital-products-container').hide();

        $.ajax({
            url: '{{ route("digital-products") }}',
            type: 'GET',
            headers: { 'Accept': 'application/json' },
            data: {
                page: page,
                search: currentSearch,
                sort: currentSort,
            },
            dataType: 'json',
            success: function (response) {
                $('#loading').hide();
                $('#digital-products-container').show();
                renderDigitalProducts(response.digitalProducts);
                renderPagination(response.pagination);
                currentPage = page;
                $('html, body').animate({ scrollTop: $('#digital-products-container').offset().top - 100 }, 500);
            },
            error: function (xhr, status, error) {
                $('#loading').hide();
                console.error('Error loading digital products:', error);
                $('#digital-products-container').html(
                    '<div class="col-12 text-center"><p class="text-danger">Failed to load digital products. Please refresh the page.</p></div>'
                ).show();
            }
        });
    }

    function renderDigitalProducts(digitalProducts) {
        let html = '';

        if (digitalProducts.length === 0) {
            html = '<div class="col-12 text-center"><p class="text-muted">No digital products available.</p></div>';
        } else {
            digitalProducts.forEach(function (digitalProduct) {
                const imageUrl = digitalProduct.images && digitalProduct.images.length > 0
                    ? `{{ asset("storage") }}/${digitalProduct.images[0].image}`
                    : `{{ asset("img/question.png") }}`;

                const digitalProductUrl = `{{ url("/") }}/digital-product/${digitalProduct.slug}`;

                const summary = digitalProduct.summary
                    ? (digitalProduct.summary.length > 70 ? digitalProduct.summary.substring(0, 70) + '...' : digitalProduct.summary)
                    : '';

                html += `
                    <div class="col-xl-3 col-md-4 col-sm-12 d-flex">
                        <div class="card w-100 mb-0" title="${digitalProduct.summary || ''}">
                            <div class="card-content d-flex flex-column h-100">
                                <a href="${digitalProductUrl}" class="">
                                    <div class="image-1x1">
                                        <img src="${imageUrl}" alt="${digitalProduct.name}" class="img card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <div class="card-title text-success mb-3 fw-bold">${digitalProduct.name}</div>
                                        <div class="text-muted fw-light small">${summary}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        $('#digital-products-container').html(html);
    }

    function renderPagination(pagination) {
        let html = '';

        if (pagination.last_page > 1) {
            html += `
                <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a>
                </li>
            `;

            for (let i = 1; i <= pagination.last_page; i++) {
                if (i === 1 || i === pagination.last_page ||
                    (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                    html += `
                        <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>
                    `;
                } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }

            html += `
                <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a>
                </li>
            `;
        }

        $('#pagination-container').html(html);
    }

    $('#search-input').on('keydown', function (e) {
        if (e.key === 'Enter') {
            currentSearch = $(this).val().trim();
            loadDigitalProducts(1);
        }
    });

    $('#sort-select').on('change', function () {
        currentSort = $(this).val();
        loadDigitalProducts(1);
    });

    $(document).on('click', '#pagination-container .page-link', function (e) {
        e.preventDefault();
        if (!$(this).parent().hasClass('disabled') && !$(this).parent().hasClass('active')) {
            const page = $(this).data('page');
            loadDigitalProducts(page);
        }
    });

    loadDigitalProducts(1);
});
</script>
@endpush