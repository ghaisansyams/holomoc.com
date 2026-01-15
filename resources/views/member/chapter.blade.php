@extends('templates.pages')
@section('title', 'Program & Kurikulum')
@push('styles')
<style>
  .toggle-icon {
    font-size: 20px;
    text-decoration: none !important;
  }
  .card-header i {
    text-decoration: none !important;
  }

  .zoom-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .zoom-card:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .image-wrapper {
    height: 270px;
    width: 100%;
    overflow: hidden;
    border-top-left-radius: 13px;
    border-top-right-radius: 13px;
    position: relative;
  }

  .image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.4s ease;
  }

  .image-wrapper img:hover {
    transform: scale(1.1);
  }

  .image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.5), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
    border-top-left-radius: 13px;
    border-top-right-radius: 13px;
    pointer-events: none;
  }

  .zoom-card:hover .image-overlay {
    opacity: 1;
  }
</style>
@endpush
@section('content')
<div class="row d-flex justify-content-between mb-0 mb-md-3">
  <div class="col-md-6 px-2 d-flex align-items-center" style="gap: 13px;">
    <a href="{{ route('member.course') }}" class="text-darcoration-none text-dark"><i class="fas fa-arrow-left" style="font-size: 20px;"></i></a>
    <div class="h3 font-weight-bold text-dark mb-0">{{ $course->title }}</div>
  </div>
  <div class="col-md-6 px-2">
    <nav class="d-flex justify-content-start justify-content-md-end">
      <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item small"><a href="{{ route('member.dashboard') }}">Member</a></li>
        <li class="breadcrumb-item small"><a href="{{ route('member.course') }}">Program & Kurikulum</a></li>
        <li class="breadcrumb-item small active">Rincian Materi</li>
      </ol>
    </nav>
  </div>
</div>
<div class="row">
    <div class="col-lg-8 px-2">
        <ul class="nav nav-pills mb-2" id="myTab3" role="tablist">
            <li class="nav-item w-50 text-center">
                <a class="nav-link p-1 active" id="isi-materi" data-toggle="tab" href="#isiMateri" role="tab" aria-controls="home" aria-selected="true">Isi Materi</a>
            </li>
            <li class="nav-item w-50 text-center">
                <a class="nav-link p-1" id="deskripsi-materi" data-toggle="tab" href="#deskripsiMateri" role="tab" aria-controls="profile" aria-selected="false">Deskripsi Materi</a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent2">
          <div class="tab-pane fade show active" id="isiMateri" role="tabpanel" aria-labelledby="isi-materi">
            <div id="accordion" style="gap: 10px;">
              @foreach ($course->chapters as $index => $chapter)
                @php
                    $collapseId = 'collapse' . $index;
                    $headingId = 'heading' . $index;
                @endphp
                <div class="card mb-2">
                  <div
                    class="bg-light btn btn-link py-2 px-3 w-100 m-0 p-0 text-left collapsed text-dark d-flex justify-content-between align-items-center"
                    id="{{ $headingId }}"
                    data-toggle="collapse"
                    data-target="#{{ $collapseId }}"
                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                    aria-controls="{{ $collapseId }}"
                  >
                    <span style="font-size: 15px; text-wrap: wrap;">{{ $chapter->title }} - {{ $chapter->lessons->count() }} Lessons</span>
                    <i class="fas fa-chevron-down toggle-icon ml-2"></i>
                  </div>
                  <div id="{{ $collapseId }}" class="collapse" aria-labelledby="{{ $headingId }}">
                    <div class="bg-light rounded-bottom pt-0 pb-3 px-3">
                      <div class="list-group">
                        @foreach ($chapter->lessons as $lesson)
                          <a href="{{ route('member.lesson', [
                              'course_slug' => $course->slug,
                              'chapter_slug' => $chapter->slug,
                              'lesson_slug' => $lesson->slug
                          ]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center mb-2" style="border-radius: 7px;">
                            {{ $lesson->title }}
                            @if ($lesson->selesai)
                              <i class="far fa-check-circle text-success" style="font-size: 25px;"></i>
                            @else
                              <i class="far fa-circle text-dark" style="font-size: 25px;"></i>
                            @endif
                          </a>
                        @endforeach
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="tab-pane fade" id="deskripsiMateri" role="tabpanel" aria-labelledby="deskripsi-materi">
            <div class="card border" style="border-radius: 13px;">
              <div class="card-body">{{ $course->description ?? '' }}</div>
            </div>
          </div>
        </div>
      </div>
    <div class="col-lg-4 px-2">
      @foreach ($sidebarCourse as $course)
        @php
            $chapters = $course->chapters;
            $lessons = $chapters->flatMap->lessons;
            $totalSeconds = $lessons->sum('duration');
            $totalMinutes = floor($totalSeconds / 60);
            $totalSecondsLeft = $totalSeconds % 60;
        @endphp
        <div class="card border zoom-card" style="border-radius: 13px;">
            <div class="image-wrapper position-relative">
              <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top zoom-hover" alt="">
              <div class="image-overlay"></div>
            </div>
            <div class="card-body d-flex flex-column">
                <div>
                    <span class="badge bg-light text-primary">{{ $course->category->name }}</span>
                </div>
                <div class="mt-3 mb-3">
                  <a href="{{ route('member.course.start', ['course_slug' => $course->slug]) }}"
                    class="btn btn-primary btn-block d-flex justify-content-between align-items-center">
                    Mulai dari Awal <i class="fas fa-chevron-right"></i>
                  </a>
                  <a href="{{ route('member.course.continue', ['course_slug' => $course->slug]) }}"
                    class="btn border btn-block d-flex justify-content-between align-items-center">
                    Lanjutkan Belajar <i class="fas fa-chevron-right"></i>
                  </a>
                </div>
                <div class="border-bottom"></div>
                <div class="text-dark mt-3 mb-3 h6">Materi ini mencakup :</div>
                <div class="text-dark h6">
                    <i class="fas fa-book text-primary" style="font-size: 15px;"></i> {{ $chapters->count() }} Chapter
                </div>
                <div class="text-dark h6">
                    <i class="far fa-clipboard text-primary" style="font-size: 15px;"></i> {{ $lessons->count() }} Video materi
                </div>
                <div class="text-dark h6">
                    <i class="far fa-clock text-primary" style="font-size: 15px;"></i> 
                    {{ $totalMinutes }} Menit video materi
                </div>
                <div class="text-dark h6">
                    <i class="fas fa-check text-primary" style="font-size: 15px;"></i> Full akses, bisa ditonton ulang 24 jam
                </div>
            </div>
        </div>
      @endforeach
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function () {
  $('.collapse').on('show.bs.collapse', function () {
    $(this).prev().find('.toggle-icon')
      .removeClass('fa-chevron-down')
      .addClass('fa-chevron-up');
  });

  $('.collapse').on('hide.bs.collapse', function () {
    $(this).prev().find('.toggle-icon')
      .removeClass('fa-chevron-up')
      .addClass('fa-chevron-down');
  });
});
</script>
@endpush
