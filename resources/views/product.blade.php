@extends('layouts.user')
@section('title', 'Product')
@section('content')
<div class="p-5">
    <div class="page-heading mb-0">
        <div class="page-title">
            <div class="row mb-3">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3 id="category-name">{{ $category->name }}</h3>
                    <p class="text-subtitle text-muted"></p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item" id="section-name">{{ $section->name }}</li>
                            <li class="breadcrumb-item"></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <!-- Loading Indicator -->
            <div id="loading" class="text-center my-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <!-- Products Container -->
            <div class="row" id="products-container">
                <!-- Products akan dimuat di sini via Ajax -->
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center" id="pagination-container">
                            <!-- Pagination akan dimuat di sini -->
                        </ul>
                    </nav>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
@push('script')
<script>
$(document).ready(function() {
    let currentPage = 1;
    const sectionSlug = '{{ $section->slug }}';
    const categorySlug = '{{ $category->slug }}';

    // Load products function
    function loadProducts(page = 1) {
        $('#loading').show();
        $('#products-container').hide();

        $.ajax({
            url: '{{ route("product", ["section" => $section->slug, "category" => $category->slug]) }}',
            type: 'GET',
            data: {
                page: page
            },
            dataType: 'json',
            success: function(response) {
                $('#loading').hide();
                $('#products-container').show();
                
                renderProducts(response.products);
                renderPagination(response.pagination);
                
                currentPage = page;
                
                // Scroll to top
                $('html, body').animate({
                    scrollTop: $('#products-container').offset().top - 100
                }, 500);
            },
            error: function(xhr, status, error) {
                $('#loading').hide();
                console.error('Error loading products:', error);
                $('#products-container').html(
                    '<div class="col-12 text-center"><p class="text-danger">Failed to load products. Please refresh the page.</p></div>'
                ).show();
            }
        });
    }

    // Render products
    function renderProducts(products) {
        let html = '';
        
        if (products.length === 0) {
            html = '<div class="col-12 text-center"><p class="text-muted">No products available.</p></div>';
        } else {
            products.forEach(function(product) {
                const imageUrl = product.images && product.images.length > 0 
                    ? `{{ asset("storage") }}/${product.images[0].image}`
                    : `{{ asset("images/no-image.png") }}`;
                
                const productUrl = `{{ url("/") }}/${product.category.section.slug}/${product.category.slug}/${product.slug}`;
                
                const summary = product.product_summary 
                    ? (product.product_summary.length > 70 
                        ? product.product_summary.substring(0, 70) + '...' 
                        : product.product_summary)
                    : '';

                html += `
                    <div class="col-xl-3 col-md-4 col-sm-12 d-flex">
                        <div class="card mb-0" title="${product.product_summary || ''}">
                            <div class="card-content d-flex flex-column h-100">
                                <div class="image-1x1">
                                    <img src="${imageUrl}" 
                                         alt="${product.name}" 
                                         class="img card-img-top">
                                </div>
                                <div class="card-body">
                                    <div class="card-title text-success mb-3 fw-bold">${product.name}</div>
                                    <div class="text-muted fw-light small">${summary}</div>
                                </div>
                                <a href="${productUrl}" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                `;
            });
        }
        
        $('#products-container').html(html);
    }

    // Render pagination
    function renderPagination(pagination) {
        let html = '';
        
        if (pagination.last_page > 1) {
            // Previous button
            html += `
                <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a>
                </li>
            `;
            
            // Page numbers
            for (let i = 1; i <= pagination.last_page; i++) {
                // Show first, last, current, and nearby pages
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
            
            // Next button
            html += `
                <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a>
                </li>
            `;
        }
        
        $('#pagination-container').html(html);
    }

    // Pagination click event
    $(document).on('click', '#pagination-container .page-link', function(e) {
        e.preventDefault();
        
        if (!$(this).parent().hasClass('disabled') && !$(this).parent().hasClass('active')) {
            const page = $(this).data('page');
            loadProducts(page);
        }
    });

    // Load initial products
    loadProducts(1);
});
</script>
@endpush