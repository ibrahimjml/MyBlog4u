@extends('layouts.admin')
@section('title', 'Categories Page | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Categories Table" route="admin.categories.index" :value="request('search')">
    <x-slot:filters>
      <div class="flex flex-wrap justify-between gap-3">
        @include('admin.categories.partials.filter')
        @can('category.create')
          <button id="openCatModel"
            class="text-center h-10 bg-slate-900 text-white py-2 px-5 rounded-xl text-sm font-bold capitalize">
            create category
          </button>
        @endcan
      </div>
    </x-slot:filters>
  </x-admin-header>
   <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl mx-4 mt-6">
      <x-tables.table id="tablecategories" :headers="['#', 'Category', 'Related Posts', 'CreatedAt', 'UpdatedAt', 'Actions']"
        title="Categories Table">
        @forelse ($categories as $category)
          <tr >
            <td class="p-2">{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
            <td class=" p-2">
              <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">

                {{$category->name}}
            </td>
            </span>
            <td class="p-2"> {{$category->allPosts->count()}}</td>

            <td class="p-2">{{$category->created_at->diffForHumans()}}</td>
            <td class="p-2">{{$category->updated_at->diffForHumans()}}</td>
            <td class="p-2">
              @include('admin.categories.partials.actions', ['category' => $category])
            </td>
          </tr>
        @empty
          <h4 class="text-center font-bold">Sorry, column not found</h4>
        @endforelse
      </x-tables.table>
      <div class="relative">
        {!! $categories->links() !!}
      </div>
    </div>
</div>
  {{-- create category model --}}
  @include('admin.categories.partials.create-category-model')
  {{-- edit category model --}}
  @include('admin.categories.partials.edit-category-model')
  @push('scripts')
    <script>
      const showmenu = document.getElementById('openCatModel');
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
      // delete category
      const categories = document.querySelectorAll('.catsdelete');
      categories.forEach(cat => {
        cat.addEventListener('submit', (eo) => {
          eo.preventDefault();
          let options = {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': cat.querySelector('input[name="_token"]').value,
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
          };
          fetch(cat.action, options)
            .then(response => response.json())
            .then(data => {
              if (data.deleted === true) {
                toastr.success(data.message);
                cat.closest('tr').remove();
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
