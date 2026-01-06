<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>ROLE | Telcovantage Philippines</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
    <meta content="Coderthemes" name="author">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Icons css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <!-- Theme Config Js -->
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body>

    <!-- Begin page -->
    <div class="flex wrapper">

        <!-- Sidenav Menu -->
        @include('partials._sidenav')
        <!-- Sidenav Menu End  -->

        <div class="page-content">

            @include('partials._header')

            <main class="flex-grow p-6">

                @php
                    use Illuminate\Support\Str;

                    // Asia/Manila greeting
                    $now = \Carbon\Carbon::now('Asia/Manila');
                    $hour = (int) $now->format('H');

                    if ($hour < 12) $greet = 'Good Morning';
                    elseif ($hour < 18) $greet = 'Good Afternoon';
                    else $greet = 'Good Evening';

                    $userName = auth()->check() ? auth()->user()->name : 'Employee';

                    // Breadcrumbs from URL segments
                    $segments = request()->segments();
                    $crumbs = [];
                    $path = '';

                    foreach ($segments as $seg) {
                        $path .= '/' . $seg;

                        $label = Str::of($seg)->replace(['-', '_'], ' ')->title()->toString();

                        if (is_numeric($seg)) {
                            $label = '#' . $seg;
                        }

                        $crumbs[] = [
                            'label' => $label,
                            'url' => url($path),
                        ];
                    }

                    $pageTitle = $title ?? ($crumbs[count($crumbs)-1]['label'] ?? 'Dashboard');
                @endphp

                <!-- Page Title Start -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h4 class="text-slate-900 dark:text-slate-200 text-lg font-medium">
                            {{ $greet }}, {{ $userName }}
                        </h4>
                        <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ $pageTitle }}
                        </p>
                    </div>

                    <div class="md:flex hidden items-center gap-2.5 text-sm font-semibold">
                        <!-- Root crumb -->
                        <div class="flex items-center gap-2">
                            <a href="{{ url('/') }}" class="text-sm font-medium text-slate-700 dark:text-slate-400">
                                Telcovantage
                            </a>
                        </div>

                        @foreach($crumbs as $i => $c)
                            <div class="flex items-center gap-2">
                                <i class="mgc_right_line text-lg flex-shrink-0 text-slate-400 rtl:rotate-180"></i>

                                @if($i < count($crumbs) - 1)
                                    <a href="{{ $c['url'] }}" class="text-sm font-medium text-slate-700 dark:text-slate-400">
                                        {{ $c['label'] }}
                                    </a>
                                @else
                                    <span class="text-sm font-medium text-slate-900 dark:text-slate-200" aria-current="page">
                                        {{ $c['label'] }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <!-- Page Title End -->

                {{ $slot }}

            </main>

            @include('partials._footer')

        </div>
    </div>

    <!-- Back to Top Button -->
    <button data-toggle="back-to-top"
        class="fixed hidden h-10 w-10 items-center justify-center rounded-full z-10 bottom-20 end-14 p-2.5 bg-primary cursor-pointer shadow-lg text-white">
        <i class="mgc_arrow_up_line text-lg"></i>
    </button>

    <!-- Plugin Js -->
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/libs/@frostui/tailwindcss/frostui.js') }}"></script>

    <!-- App Js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>

    {{-- ✅ For page-specific scripts (para hindi ka mag duplicate import sa mga pages) --}}
    @stack('scripts')

    {{-- uncommend this if its already in production  --}}
    {{-- <script>

  // Disable right-click
  document.addEventListener('contextmenu', e => e.preventDefault());

  // Block some key shortcuts
  document.addEventListener('keydown', e => {
    if (
      e.ctrlKey && ['u', 's', 'p', 'c'].includes(e.key.toLowerCase()) || // Ctrl+U, Ctrl+S, etc.
      e.key === 'F12'
    ) {
      e.preventDefault();
    }
  });
</script> --}}

</body>
</html>
