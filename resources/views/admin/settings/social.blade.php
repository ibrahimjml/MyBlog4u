@extends('admin.partials.layout')
@section('title', 'Social Login | Dashboard')
@section('content')
  @include('admin.partials.header', [
      'linktext' => 'Social Login',
      'route' => 'admin.social.edit',
      'value' => request('search')
      ])

  @php
    $masterEnabled = filter_var(old('social_login_enable', $settings['social_login_enable'] ?? '0'), FILTER_VALIDATE_BOOLEAN);
    $currentStyle = old('social_login_style', $settings['social_login_style'] ?? \App\Enums\Socials\SocialLoginStyle::DEFAULT->value);
  @endphp

  <div class="md:ml-64 w-full mx-auto transform -translate-y-48">
    <div class="flex flex-wrap">
      <div class="w-full lg:w-10/12 px-4">
        <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-lg bg-blueGray-100 border-0">
          <div class="rounded-t bg-white mb-0 px-6 py-6">
            <div class="text-center flex justify-between">
              <h6 class="text-blueGray-700 text-xl font-bold">
                Social Login Settings
              </h6>
            </div>
          </div>

          <form id="socialForm" action="{{ route('admin.social.update') }}" method="POST"
            class="flex-auto px-4 lg:px-10 py-10 pt-0">
            @csrf
            @method('PUT')

            <div class="rounded-lg p-5 w-full mt-3 flex justify-between items-center border-2 border-gray-300 bg-white">
              <div>
                <p class="text-lg font-bold">Enable Social Login?</p>
                <p class="text-xs text-blueGray-400 mt-1">Allow users to sign in and register with configured social providers.</p>
              </div>
              <div>
                <input type="hidden" name="social_login_enable" value="0">
                <input id="socialLoginEnable" type="checkbox" name="social_login_enable" value="1"
                  data-social-master-toggle
                  class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                  @checked($masterEnabled)>
              </div>
            </div>

            <div id="socialSettingsPanel" class="{{ $masterEnabled ? '' : 'hidden' }} mt-4 rounded-lg border border-gray-200 bg-white p-5">
              <div class="space-y-4">
                @foreach($providers as $provider => $providerConfig)
                  @php
                    $meta = $providerMeta[$provider] ?? [
                        'label' => \Illuminate\Support\Str::headline($provider),
                        'icon' => 'link',
                        'color' => '#64748b',
                        'developer_url' => null,
                    ];
                    $enableKey = 'social_login_' . $provider . '_enable';
                    $appIdKey = 'social_login_' . $provider . '_app_id';
                    $appSecretKey = 'social_login_' . $provider . '_app_secret';
                    $providerEnabled = filter_var(old($enableKey, $settings[$enableKey] ?? '0'), FILTER_VALIDATE_BOOLEAN);
                  @endphp

                  <div class="rounded-lg border border-gray-200 p-4">
                    <div class="flex items-center gap-2">
                      <input type="hidden" name="{{ $enableKey }}" value="0">
                      <input id="{{ $enableKey }}" type="checkbox" name="{{ $enableKey }}" value="1"
                        data-provider-toggle="{{ $provider }}"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        @checked($providerEnabled)>
                      <label for="{{ $enableKey }}" class="text-sm font-semibold text-blueGray-700 cursor-pointer">
                        Enable {{ $meta['label'] }} login
                      </label>
                    </div>

                    <div data-provider-fields="{{ $provider }}"
                      class="{{ $providerEnabled ? '' : 'hidden' }} mt-4 rounded-lg border border-gray-200 p-4">
                      <div class="mb-3">
                        <label for="{{ $appIdKey }}" class="block text-sm font-medium text-blueGray-700 mb-1">App ID</label>
                        <input id="{{ $appIdKey }}" type="text" name="{{ $appIdKey }}"
                          value="{{ old($appIdKey, $settings[$appIdKey] ?? '') }}"
                          autocomplete="off"
                          class="border border-gray-300 rounded-lg px-3 py-2 w-full">
                      </div>

                      <div class="mb-3">
                        <label for="{{ $appSecretKey }}" class="block text-sm font-medium text-blueGray-700 mb-1">App Secret</label>
                        <input id="{{ $appSecretKey }}" type="text" name="{{ $appSecretKey }}"
                          value="{{ old($appSecretKey, $settings[$appSecretKey] ?? '') }}"
                          autocomplete="off"
                          class="border border-gray-300 rounded-lg px-3 py-2 w-full">
                      </div>

                      <div class="rounded-md border border-blue-200 bg-blue-50 p-3 text-xs text-blue-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        @if(! empty($meta['developer_url']))
                          Please go to
                          <a href="{{ $meta['developer_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="underline">{{ $meta['developer_url'] }}</a>
                          to create a new app and update App ID and App Secret.
                        @endif
                        Callback URL is
                        <code class="rounded bg-white px-1 py-0.5 text-red-500">{{ url('/auth/callback/' . $provider) }}</code>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

              <hr class="my-6">

              <h6 class="text-blueGray-400 text-sm mb-2 font-bold uppercase">Style</h6>
              <div class="grid gap-4 md:grid-cols-3">
                @foreach($styles as $style)
                  <label class="cursor-pointer rounded-lg border-2 p-3 transition {{ $currentStyle === $style->value ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white' }}"
                    data-style-option="{{ $style->value }}">
                    <input type="radio" name="social_login_style" value="{{ $style->value }}" class="sr-only"
                      @checked($currentStyle === $style->value)>
                    <div class="rounded-md border border-gray-100 bg-gray-50 p-3 min-h-[120px] flex flex-col justify-center gap-2">
                      @foreach(array_slice($providerMeta, 0, 3, true) as $key => $meta)
                        @if($style === \App\Enums\Socials\SocialLoginStyle::DEFAULT)
                          <div class="flex items-center justify-center gap-2 rounded px-3 py-1.5 text-[10px] font-semibold text-white"
                            style="background-color: {{ $meta['color'] }}">
                            <i class="fab fa-{{ $meta['icon'] }}"></i>
                            Sign in with {{ $meta['label'] }}
                          </div>
                        @elseif($style === \App\Enums\Socials\SocialLoginStyle::STANDARD)
                          <div class="flex items-center gap-2 rounded border border-gray-200 bg-white px-3 py-1.5 text-[10px] font-semibold text-gray-700">
                            <i class="fab fa-{{ $meta['icon'] }}" style="color: {{ $meta['color'] }}"></i>
                            Sign in with {{ $meta['label'] }}
                          </div>
                        @else
                          <div class="mx-auto flex items-center justify-center gap-2">
                            @foreach(array_slice($providerMeta, 0, 3, true) as $iconKey => $iconMeta)
                              <span class="flex h-6 w-6 items-center justify-center rounded text-white text-[10px]"
                                style="background-color: {{ $iconMeta['color'] }}">
                                <i class="fab fa-{{ $iconMeta['icon'] }}"></i>
                              </span>
                            @endforeach
                          </div>
                          @break
                        @endif
                      @endforeach
                    </div>
                    <p class="mt-3 text-center text-sm font-semibold text-blueGray-700">{{ $style->label() }}</p>
                    <p class="mt-1 text-center text-xs text-blueGray-400">{{ $style->description() }}</p>
                  </label>
                @endforeach
              </div>
            </div>

            @can('social.update')
              <button
                class="block bg-green-500 ml-auto mt-4 w-fit text-white active:bg-gray-600 font-bold uppercase text-xs px-4 py-2 rounded shadow hover:shadow-md outline-none focus:outline-none mr-1 ease-linear transition-all duration-150"
                type="submit">
                <i class="fas fa-save mr-2"></i>
                Save settings
              </button>
            @endcan
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const masterToggle = document.querySelector('[data-social-master-toggle]');
      const settingsPanel = document.getElementById('socialSettingsPanel');

      if (masterToggle && settingsPanel) {
        masterToggle.addEventListener('change', function () {
          settingsPanel.classList.toggle('hidden', !this.checked);
        });
      }

      document.querySelectorAll('[data-provider-toggle]').forEach(function (toggle) {
        const provider = toggle.dataset.providerToggle;
        const fields = document.querySelector('[data-provider-fields="' + provider + '"]');

        if (!fields) {
          return;
        }

        const sync = function () {
          fields.classList.toggle('hidden', !toggle.checked);
        };

        toggle.addEventListener('change', sync);
        sync();
      });

      document.querySelectorAll('[data-style-option]').forEach(function (option) {
        const radio = option.querySelector('input[type="radio"]');

        if (!radio) {
          return;
        }

        radio.addEventListener('change', function () {
          document.querySelectorAll('[data-style-option]').forEach(function (item) {
            const active = item.querySelector('input[type="radio"]')?.checked;
            item.classList.toggle('border-blue-500', active);
            item.classList.toggle('bg-blue-50', active);
            item.classList.toggle('border-gray-200', !active);
            item.classList.toggle('bg-white', !active);
          });
        });
      });
    })();
  </script>
@endpush
