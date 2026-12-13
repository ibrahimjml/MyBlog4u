@extends('layouts.dashboard')
@use(\App\Enums\BookmarkList\LibraryTab)

@section('content')

  <x-library-header :tab="$tab" />

  @switch($tab)
    @case(LibraryTab::SAVED)
      @include('dashboard.library.saved-lists', ['savedLists' => $savedLists])
      @break
    @case(LibraryTab::OWNED)
      @include('dashboard.library.your-lists', ['lists' => $lists])
      @break
  @endswitch

  @include('partials.edit-bookmark-list-modal')
@endsection
