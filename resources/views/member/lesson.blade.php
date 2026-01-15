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
</style>
@endpush

@section('content')
<div class="row d-flex justify-content-between mb-0 mb-md-3">
  <div class="col-md-6 px-2 d-flex align-items-center" style="gap: 13px;">
    <a href="{{ route('member.chapter', ['course_slug' => $course->slug]) }}" class="text-darcoration-none text-dark"><i class="fas fa-arrow-left" style="font-size: 20px;"></i></a>
    <div class="h3 font-weight-bold text-dark mb-0">{{ $lesson->title }}</div>
  </div>
  <div class="col-md-6 px-2">
    <nav class="d-flex justify-content-start justify-content-md-end">
      <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item small"><a href="{{ route('member.dashboard') }}">Member</a></li>
        <li class="breadcrumb-item small"><a href="{{ route('member.course') }}">Program & Kurikulum</a></li>
        <li class="breadcrumb-item small"><a href="{{ route('member.chapter', ['course_slug' => $course->slug]) }}">Rincian Materi</a></li>
        <li class="breadcrumb-item small active">Rincian Video Materi</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-md-8 px-2">
    <div class="card border" style="border-radius: 10px;">
      <div class="card-body">
        <div class="mb-3">
            @switch($lesson->type)
                @case('url')
                    <div><a href="{!! $lesson->content !!}" target="_blank">{!! $lesson->content !!}</a></div>
                @break

                @case('embed')
                    <div>{!! $lesson->content !!}</div>
                @break

                @case('image')
                    <img src="{{ asset('storage/' . $lesson->content) }}"
                        alt="{{ $lesson->title }}"
                        class="img-fluid rounded w-100">
                @break

                @case('pdf')
                    <div style="height: 600px;">
                        <iframe src="{{ asset('storage/' . $lesson->content) }}"
                                width="100%"
                                height="100%"
                                style="border:none;"
                                title="">
                        </iframe>
                    </div>
                @break

                @case('quiz')
                  <form action="{{ route('member.lesson.quiz', [$course->slug, $chapter->slug, $lesson->slug]) }}" method="POST">
                    @csrf

                    @foreach ($quizItems as $index => $item)
                      <div class="mb-2 p-3 border rounded">
                        <div class="mb-2"><strong>{{ $index + 1 }}. {{ $item['pertanyaan'] }}</strong></div>

                        @php
                          $jawabanUser = $results[$index]['jawaban_user'] ?? null;
                          $benar = $results[$index]['benar'] ?? null;
                          $isCorrect = $results[$index]['benar_gak'] ?? null;
                        @endphp

                        @foreach (['a', 'b', 'c', 'd'] as $opt)
                          <div class="form-check">
                            <input
                              class="form-check-input"
                              type="radio"
                              name="answers[{{ $index }}]"
                              id="q{{ $index }}_{{ $opt }}"
                              value="{{ $opt }}"
                              {{ $jawabanUser === $opt ? 'checked' : '' }}
                              {{ $results ? 'disabled' : '' }}
                              required
                            >
                            <label class="form-check-label" for="q{{ $index }}_{{ $opt }}">
                              {{ strtoupper($opt) }}. {{ $item[$opt] }}
                            </label>
                          </div>
                        @endforeach

                        @if ($results)
                          <div class="mt-2">
                            @if ($isCorrect)
                              <span class="text-success">Jawaban benar</span>
                            @else
                              <span class="text-danger">Salah. Jawaban benar: <strong>{{ strtoupper($benar) }}</strong></span>
                            @endif
                          </div>
                        @endif
                      </div>
                    @endforeach

                    @if (!$results)
                      <button type="submit" class="btn btn-primary">Submit Jawaban</button>
                    @else
                      @php
                        $benarCount = collect($results)->where('benar_gak', true)->count();
                        $totalSoal = count($results);
                      @endphp
                      <div class="mt-2 p-3 border rounded">
                        <div>Jawaban Benar: <strong>{{ $benarCount }}</strong></div>
                        <div>Salah: <strong>{{ $totalSoal - $benarCount }}</strong></div>
                        <div>Skor: <strong>{{ round($benarCount / $totalSoal * 100) }}%</strong></div>
                      </div>
                    @endif
                  </form>
                @break

                @case('audio')
                    <audio controls style="width: 100%;">
                        <source src="{{ asset('storage/' . $lesson->content) }}" type="audio/mpeg">
                        Browser Anda tidak mendukung audio tag.
                    </audio>
                @break

                @default
                    <p class="text-muted">Tidak ada konten untuk tipe ini.</p>
            @endswitch
        </div>

        <div class="mb-3">{{ $lesson->description ?? '' }}</div>

        <div class="btn-group d-flex" role="group" aria-label="Basic example">
          @if ($prevLesson ?? false)
            <a href="{{ route('member.lesson', [$course->slug, $prevLesson->chapter->slug, $prevLesson->slug]) }}" class="btn btn-outline-primary w-100">
              <i class="fas fa-chevron-left"></i> Sebelumnya
            </a>
          @else
            <button type="button" class="py-2 border w-100" disabled><i class="fas fa-chevron-left"></i> Sebelumnya</button>
          @endif

          <button @if ($selesai) disabled @endif
            type="button"
            class="@if ($selesai) py-2 border @else btn btn-outline-primary @endif w-100 complete"
            data-slug="{{ $lesson->slug }}">
            {{ $selesai ? 'Selesai' : 'Tandai Selesai' }}
          </button>

          @if ($nextLesson ?? false)
            <a href="{{ route('member.lesson', [$course->slug, $nextLesson->chapter->slug, $nextLesson->slug]) }}" class="btn btn-outline-primary w-100">
              Selanjutnya <i class="fas fa-chevron-right"></i>
            </a>
          @else
            <button type="button" class="py-2 border w-100" disabled>Selanjutnya <i class="fas fa-chevron-right"></i></button>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 px-2">
    <div class="card border" style="border-radius: 10px;">
      <div class="card-body">
        <div class="font-weight-bold text-dark h5 mb-3">{{ $course->title }}</div>
        <div id="accordion" style="gap: 10px;">
          @foreach ($course->chapters as $index => $ch)
            @php
              $collapseId = 'collapse' . $index;
              $headingId = 'heading' . $index;
            @endphp
            <div class="card mb-2">
              <button
                class="bg-light btn btn-link py-2 px-3 w-100 m-0 p-0 text-left collapsed text-dark d-flex justify-content-between align-items-center"
                id="{{ $headingId }}"
                data-toggle="collapse"
                data-target="#{{ $collapseId }}"
                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                aria-controls="{{ $collapseId }}"
              >
                <span style="font-size: 15px; text-wrap: wrap;">{{ $ch->title }} - {{ $ch->lessons->count() }} Lessons</span>
                <i class="fas fa-chevron-down toggle-icon ml-2"></i>
              </button>
              <div id="{{ $collapseId }}" class="collapse {{ $lesson->chapter_id === $ch->id ? 'show' : '' }}" aria-labelledby="{{ $headingId }}">
                <div class="bg-light rounded-bottom pt-0 pb-3 px-3">
                  <div class="list-group">
                    @foreach ($ch->lessons as $l)
                      <a href="{{ route('member.lesson', [$course->slug, $ch->slug, $l->slug]) }}"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center mb-2 {{ $l->id === $lesson->id ? 'border-dark' : '' }}"
                        style="border-radius: 7px;">
                        {{ $l->title }}
                        @if ($l->selesai)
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
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $(document).on('click', '.complete', function () {
    var slug = $(this).data('slug');
    var complete = "{{ route('member.complete', ':slug') }}".replace(':slug', slug);

    $.ajax({
      url: complete,
      method: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
      },
      success: function (response) {
        if (response.success) {
          $('.complete').prop('disabled', true).removeClass('btn btn-outline-primary').addClass('py-2 border').text('Selesai');
        } else {
          alert('Terjadi kesalahan saat menyimpan progres.');
        }
      },
      error: function (error) {
        console.error(error);
        alert('Terjadi kesalahan koneksi.');
      }
    });
  });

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
