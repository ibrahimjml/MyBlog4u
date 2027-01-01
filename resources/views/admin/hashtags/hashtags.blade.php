@extends('layouts.admin')
@section('title','Tags Page | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Manage Tags" route="admin.tags.index" :value="request('search')">
    <x-slot:filters>
      <div class="flex flex-wrap justify-between gap-3">
        @include('admin.hashtags.partials.filter')
        @can('tag.create')
          <button id="openTagModel" class="text-center bg-slate-900 text-white h-10 px-5 rounded-xl text-sm font-bold capitalize">create tag</button>
        @endcan
      </div>
    </x-slot:filters>
  </x-admin-header>
 <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl mx-4 mt-6">
    <x-tables.table id="tablehashtags" :headers="['#','Hashtag','Related Posts','Status','CreatedAt','UpdatedAt','Actions']" title="Hashtags Table" >
        @forelse ($hashtags as $hashtag)
        <tr>
          <td class="p-2">{{ ($hashtags->currentPage() - 1) * $hashtags->perPage() + $loop->iteration }}</td>
          <td class=" p-2 ">
            <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">

              {{$hashtag->name}}
            </span>
            </td>
          <td class="p-2"> {{$hashtag->allPosts->count()}}</td>
          
          <td>
            <i @class([
                "fas fa-circle  mr-2 text-xs",
                'text-green-600' => $hashtag->status === \App\Enums\TagStatus::ACTIVE,
                'text-red-600' => $hashtag->status === \App\Enums\TagStatus::DISABLED,
          ])></i>
            {{$hashtag->status->value}}
          </td>
          <td class="p-2">{{$hashtag->created_at->diffForHumans()}}</td>
          <td class="p-2">{{$hashtag->updated_at->diffForHumans()}}</td>
          <td class="p-2">
            @include('admin.hashtags.partials.actions', ['hashtag' => $hashtag])
          </td>
        </tr>
        @empty
          <h4 class="text-center font-bold">Sorry, column not found</h4>
        @endforelse
      </x-tables.table>
        <div class="w-full overflow-auto">
        {!! $hashtags->links() !!}
       </div>
    </div>
</div>
  {{-- edit tag model --}}
  @include('admin.hashtags.partials.edit-tag-model')
{{-- tag model --}}
@include('admin.hashtags.partials.create-tag-model')

@push('scripts')
<script>
    const showmenu = document.getElementById('openTagModel');
    const closemenu = document.getElementById('closeModel');
    const menu = document.getElementById("Model");

  if (showmenu && closemenu && menu) {
    showmenu.addEventListener('click', () => {
      if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
      }
    });

    closemenu.addEventListener('click', () => {
      if (menu.classList.contains('fixed')) {
        menu.classList.add('hidden');
      }
    });
  }


// delete hashtag
const tags = document.querySelectorAll('.tagsdelete');
  tags.forEach(tag => {
    tag.addEventListener('submit', (eo) => {
      eo.preventDefault();
      let options = {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': tag.querySelector('input[name="_token"]').value,
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      };
      fetch(tag.action, options)
        .then(response => response.json())
        .then(data => {
          if (data.deleted === true) {
            toastr.success(data.message);
            tag.closest('tr').remove();
    }
        })
        .catch(error => {
          console.error('Error:', error);
        });
    });
  });
</script>
@endpush
@endsection
    




