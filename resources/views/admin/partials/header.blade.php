
<x-admin-header
  :route="$route"
  :name="$name"
  :value="$value"
  :placeholder="$placeholder"
  :linktext="$linktext"
  :search-color="$searchColor"
  :border-color="$borderColor"
  :background-color="$backgroundColor"
  :subtitle="$subtitle"
>
  {{ $slot }}
</x-admin-header>
