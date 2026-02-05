@extends('layouts.user')
@section('title', $section->name)
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ $section->name }}</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item">{{ $section->slug }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div id="loading" class="text-center my-5" style="display:none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <div class="row g-3 mb-5" id="sections-container"></div>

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

    function loadProducts(page = 1) {
        $('#loading').show();
        $('#sections-container').hide();

        $.ajax({
            url: '{{ route("section", $section->slug) }}',
            type: 'GET',
            data: { page: page },
            dataType: 'json',
            success: function (response) {
                $('#loading').hide();
                $('#sections-container').show();

                renderProducts(response.products);
                renderPagination(response.pagination);

                currentPage = page;

                $('html, body').animate({
                    scrollTop: $('#sections-container').offset().top - 100
                }, 500);
            },
            error: function () {
                $('#loading').hide();
                $('#sections-container').html(`
                    <div class="col-12 text-center">
                        <p class="text-danger">Failed to load products.</p>
                    </div>
                `).show();
            }
        });
    }

    function renderProducts(products) {
        let html = '';

        if (products.length === 0) {
            html = `
                <div class="col-12 text-center">
                    <p class="text-muted">No products available.</p>
                </div>
            `;
        } else {
            products.forEach(product => {
                const imageUrl = product.images?.length
                    ? `{{ asset('storage') }}/${product.images[0].image}`
                    : `{{ asset('images/no-image.png') }}`;

                const productUrl = `{{ url('/') }}/${product.category.section.slug}/${product.category.slug}/${product.slug}`;

                const summary = product.summary
                    ? (product.summary.length > 70
                        ? product.summary.substring(0, 70) + '...'
                        : product.summary)
                    : '';

                html += `
                    <div class="col-xl-3 col-md-4 col-sm-12 d-flex">
                        <div class="card mb-0 w-100" title="${product.summary || ''}">
                            <div class="card-content d-flex flex-column h-100">
                              <a href="${productUrl}" class="">
                                <div class="image-1x1">
                                    <img src="${imageUrl}" alt="${product.name}" class="img card-img-top">
                                </div>
                                <div class="card-body">
                                    <div class="card-title text-success mb-3 fw-bold">${product.name}</div>
                                    <div class="text-muted fw-light small">${summary}</div>
                                </div>
                              </a>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        $('#sections-container').html(html);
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
                if (
                    i === 1 ||
                    i === pagination.last_page ||
                    (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)
                ) {
                    html += `
                        <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>
                    `;
                } else if (
                    i === pagination.current_page - 3 ||
                    i === pagination.current_page + 3
                ) {
                    html += `
                        <li class="page-item disabled">
                            <span class="page-link">…</span>
                        </li>
                    `;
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

    $(document).on('click', '#pagination-container .page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (!$(this).parent().hasClass('disabled') && !$(this).parent().hasClass('active')) {
            loadProducts(page);
        }
    });

    loadProducts(1);
});
</script>
@endpush
