@extends('layouts.admin')
@section('title', 'Media library')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
@section('content')
<div class="page-title mb-3"><h3>Media library</h3><p class="text-subtitle text-muted">Every image and video used on the site lives here. Identical files are stored once. Click a file to edit alt text, replace it or delete it.</p></div>
<section class="section"><div class="card"><div class="card-body"><div id="lib"></div></div></div></section>
@endsection
@push('script')
<script src="{{ asset('admin-cms/media.js') }}"></script>
<script>CmsMedia.mount(document.getElementById('lib'));</script>
@endpush
