@extends('templates.pages')
@section('title', 'Program & Kurikulum')
@push('styles')
<style>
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
  <div class="col-md-6 px-2">
    <div class="h3 font-weight-bold text-dark mb-0">Program & Kurikulum</div>
  </div>
  <div class="col-md-6 px-2">
    <nav class="d-flex justify-content-start justify-content-md-end">
      <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item small"><a href="{{ route('member.dashboard') }}">Member</a></li>
        <li class="breadcrumb-item small active">Program & Kurikulum</li>
      </ol>
    </nav>
  </div>
</div>
<div class="row">
    @foreach ($courses as $course)
        @php
            $chapters = $course->chapters;
            $lessons = $chapters->flatMap->lessons;
            $totalSeconds = $lessons->sum('duration');
            $totalMinutes = floor($totalSeconds / 60);
            $totalSecondsLeft = $totalSeconds % 60;
        @endphp
        <div class="col-lg-3 p-2">
            <div class="card border h-100 zoom-card" style="border-radius: 13px;">
                <div class="image-wrapper position-relative">
                  <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top zoom-hover" alt="">
                  <div class="image-overlay"></div>
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <div><span class="badge bg-light text-primary">{{ $course->category->name }}</span></div>
                    <div class="font-weight-bold text-dark h5 mt-3">{{ $course->title }}</div>
                    <div class="d-flex justify-content-between mb-3 mt-auto">
                        <div class="text-dark" style="font-size: 13px;">
                            <i class="fas fa-book text-primary"></i> {{ $chapters->count() }} Chapter
                        </div>
                        <div class="text-dark" style="font-size: 13px;">
                            <i class="far fa-clipboard text-primary"></i> {{ $lessons->count() }} Lesson
                        </div>
                        <div class="text-dark" style="font-size: 13px;">
                            <i class="far fa-clock text-primary"></i> 
                            {{ $totalMinutes }} Menit{{ $totalSecondsLeft > 0 ? ' ' . $totalSecondsLeft . ' Detik' : '' }}
                        </div>
                    </div>
                    <a href="{{ route('member.chapter', ['course_slug' => $course->slug]) }}" class="btn btn-primary btn-block d-flex justify-content-between align-items-center">Buka Materi <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </div>
    @endforeach

    <div class="col-12 mt-4 d-flex justify-content-center">
      {{ $courses->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection