@extends('layouts.user')
@section('title', 'Equipments')
@section('meta_description', 'Discover professional-grade equipment supporting our interactive games and digital installations, including motion sensors, large displays, multimedia systems, and immersive technology solutions.')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Equipments</h3>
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

        <div class="row g-3 mb-5" id="equipments-container"></div>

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

    function loadEquipments(page = 1) {
        $('#loading').show();
        $('#equipments-container').hide();

        $.ajax({
            url: '{{ route("equipments") }}',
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
                $('#equipments-container').show();
                renderEquipments(response.equipments);
                renderPagination(response.pagination);
                currentPage = page;
                $('html, body').animate({ scrollTop: $('#equipments-container').offset().top - 100 }, 500);
            },
            error: function () {
                $('#loading').hide();
                $('#equipments-container').html(
                    '<div class="col-12 text-center"><p class="text-danger">Failed to load equipment. Please refresh the page.</p></div>'
                ).show();
            }
        });
    }

    function renderEquipments(equipments) {
        let html = '';

        if (equipments.length === 0) {
            html = '<div class="col-12 text-center"><p class="text-muted">No equipment available.</p></div>';
        } else {
            equipments.forEach(function (equipment) {
                const imageUrl = equipment.images && equipment.images.length > 0
                    ? `{{ asset("storage") }}/${equipment.images[0].image}`
                    : `{{ asset("img/question.png") }}`;

                const detailUrl = `{{ url("equipment") }}/${equipment.slug}`;

                const summary = equipment.summary
                    ? (equipment.summary.length > 70 ? equipment.summary.substring(0, 70) + '...' : equipment.summary)
                    : '';

                html += `
                    <div class="col-xl-3 col-md-4 col-sm-12 d-flex">
                        <div class="card w-100 mb-0" title="${equipment.summary || ''}">
                            <div class="card-content d-flex flex-column h-100">
                                <a href="${detailUrl}" class="">
                                    <div class="image-1x1">
                                        <img src="${imageUrl}" alt="${equipment.name}" class="img card-img-top">
                                    </div>
                                    <div class="card-body">
                                        <div class="card-title text-success mb-3 fw-bold">${equipment.name}</div>
                                        <div class="text-muted fw-light small">${summary}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        $('#equipments-container').html(html);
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
            loadEquipments(1);
        }
    });

    $('#sort-select').on('change', function () {
        currentSort = $(this).val();
        loadEquipments(1);
    });

    $(document).on('click', '#pagination-container .page-link', function (e) {
        e.preventDefault();
        if (!$(this).parent().hasClass('disabled') && !$(this).parent().hasClass('active')) {
            loadEquipments($(this).data('page'));
        }
    });

    loadEquipments(1);
});
</script>
@endpush