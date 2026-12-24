<!DOCTYPE html>
<html lang="en">

@push('vite')
  @vite('resources/js/notifications/notification.js')
@endpush

<head>
  <x-head />
</head>

<body @auth data-user-id="{{ auth()->id() }}" @endauth class="min-h-screen m-0 ">
  <x-header-blog /> <!-- navbar --> 

  <main @class([
    'pt-20 lg:pt-28' => Route::is(['blog', 'news', 'viewhashtag', 'viewcategory']),
  ])>
    {{$slot}}
  </main>

  <x-search-list /> <!-- search-list -->
  <x-undo-post-toast position="bottom-right" /> <!-- rescue deleted post -->

  <x-footer />
  {!! $footer_scripts ?? '' !!}  <!-- custom admin footer scripts -->

  @auth
    @include('partials.save-post-modal')
  @endauth

  <x-scripts />

</body>
</html>