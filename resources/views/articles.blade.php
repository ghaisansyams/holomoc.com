@extends('layouts.user')
@section('title', 'Articles')
@section('meta_description', 'Read our latest articles and insights.')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 id="category-name">Articles</h3>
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

    <div id="tag-filter-info" class="mb-4" style="display: none;">
        <span class="text-muted">Filtered by tag : </span>
        <span class="badge bg-secondary" id="active-tag-label"></span>
    </div>

    <section class="section">
        <div id="loading" class="text-center my-5" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <div class="row g-3 mb-5" id="articles-container"></div>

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
    var urlParams = new URLSearchParams(window.location.search);

    var currentPage = 1;
    var currentSearch = '';
    var currentSort = 'desc';
    var currentTag = urlParams.get('tag') || '';

    // Tampilkan indicator kalau ada tag aktif
    if (currentTag) {
        $('#active-tag-label').text(currentTag);
        $('#tag-filter-info').show();
    }

    function loadArticles(page) {
        page = page || 1;
        $('#loading').show();
        $('#articles-container').hide();

        $.ajax({
            url: '{{ route("articles") }}',
            type: 'GET',
            data: {
                page: page,
                search: currentSearch,
                sort: currentSort,
                tag: currentTag,
            },
            dataType: 'json',
            success: function (response) {
                $('#loading').hide();
                $('#articles-container').show();
                renderArticles(response.articles);
                renderPagination(response.pagination);
                currentPage = page;
                $('html, body').animate({ scrollTop: $('#articles-container').offset().top - 100 }, 500);
            },
            error: function (xhr, status, error) {
                $('#loading').hide();
                console.error('Error loading articles:', error);
                $('#articles-container').html(
                    '<div class="col-12 text-center"><p class="text-danger">Failed to load articles. Please refresh the page.</p></div>'
                ).show();
            }
        });
    }

    function renderArticles(articles) {
        var html = '';

        if (articles.length === 0) {
            html = '<div class="col-12 text-center"><p class="text-muted">No articles available.</p></div>';
        } else {
            articles.forEach(function (article) {
                var imageUrl = article.article_images && article.article_images.length > 0
                    ? '{{ asset("storage") }}/' + article.article_images[0].image
                    : '{{ asset("img/question.png") }}';

                var articleUrl = '{{ url("/") }}/article/' + article.slug;

                var summary = article.summary
                    ? (article.summary.length > 70 ? article.summary.substring(0, 70) + '...' : article.summary)
                    : '';

                html += '<div class="col-xl-3 col-md-4 col-sm-12 d-flex">' +
                    '<div class="card w-100 mb-0" title="' + (article.summary || '') + '">' +
                        '<div class="card-content d-flex flex-column h-100">' +
                            '<a href="' + articleUrl + '">' +
                                '<div class="image-1x1">' +
                                    '<img src="' + imageUrl + '" alt="' + article.name + '" class="img card-img-top">' +
                                '</div>' +
                                '<div class="card-body">' +
                                    '<div class="card-title text-success mb-3 fw-bold">' + article.name + '</div>' +
                                    '<div class="text-muted fw-light small">' + summary + '</div>' +
                                '</div>' +
                            '</a>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            });
        }

        $('#articles-container').html(html);
    }

    function renderPagination(pagination) {
        var html = '';

        if (pagination.last_page > 1) {
            html += '<li class="page-item ' + (pagination.current_page === 1 ? 'disabled' : '') + '">' +
                '<a class="page-link" href="#" data-page="' + (pagination.current_page - 1) + '">Previous</a>' +
                '</li>';

            for (var i = 1; i <= pagination.last_page; i++) {
                if (i === 1 || i === pagination.last_page ||
                    (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                    html += '<li class="page-item ' + (i === pagination.current_page ? 'active' : '') + '">' +
                        '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a>' +
                        '</li>';
                } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }

            html += '<li class="page-item ' + (pagination.current_page === pagination.last_page ? 'disabled' : '') + '">' +
                '<a class="page-link" href="#" data-page="' + (pagination.current_page + 1) + '">Next</a>' +
                '</li>';
        }

        $('#pagination-container').html(html);
    }

    $('#search-input').on('keydown', function (e) {
        if (e.key === 'Enter') {
            currentSearch = $(this).val().trim();
            loadArticles(1);
        }
    });

    $('#sort-select').on('change', function () {
        currentSort = $(this).val();
        loadArticles(1);
    });

    $(document).on('click', '#pagination-container .page-link', function (e) {
        e.preventDefault();
        if (!$(this).parent().hasClass('disabled') && !$(this).parent().hasClass('active')) {
            var page = $(this).data('page');
            loadArticles(page);
        }
    });

    loadArticles(1);
});
</script>
@endpush