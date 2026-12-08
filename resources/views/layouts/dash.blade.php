<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <script type="text/javascript" src="https://js.stripe.com/v3/"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name }} | @yield('title')</title>
    @section('styles')
        <link rel="icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/png" />
        <!-- Font Awesome 5 -->
        <link rel="stylesheet" href="{{ asset('dash2/libs/%40fortawesome/fontawesome-pro/css/all.min.css') }}">
        <!-- Page CSS -->
        <link rel="stylesheet" href="{{ asset('dash2/libs/fullcalendar/dist/fullcalendar.min.css') }}">
        <!-- Purpose CSS -->
        <link rel="stylesheet" href="{{ asset('dash2/css/' . $settings->website_theme) }}" id="stylesheet">
        <link rel="stylesheet" href="{{ asset('dash2/libs/animate.css/animate.min.css') }}">
        <link rel="stylesheet" href="{{ asset('dash2/libs/sweetalert2/dist/sweetalert2.min.css') }}">
        <script src="{{ asset('dash2/libs/sweetalert/sweetalert.min.js') }} "></script>
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/v/bs4/dt-1.10.21/af-2.3.5/b-1.6.3/b-flash-1.6.3/b-html5-1.6.3/b-print-1.6.3/r-2.2.5/datatables.min.css" />
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">

        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.1/dist/alpine.min.js" defer></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('dash2/libs/flatpickr/dist/flatpickr.min.css') }}">

    {{-- Orange theme layer, loaded last so it overrides the base palette. --}}
    <link rel="stylesheet" href="{{ asset('temp/custom/site/dash-theme.css') }}">
    @show
    @livewireStyles

    <script>
      // Apply the stored theme before paint so there is no flash on load.
      (function () {
        try {
          var saved = localStorage.getItem('gg-theme');
          var param = new URLSearchParams(location.search).get('theme');
          var theme = param === 'dark' || param === 'light'
            ? param
            : (saved || document.documentElement.dataset.theme || 'dark');
          document.documentElement.dataset.theme = theme;
        } catch (e) {}
      })();
    </script>
</head>

<body class="application application-offset">
    @php
        $all_notifications = auth()->check() ? \App\Models\Notification::where('user_id', auth()->id())->where('status', 'active')->orderByDesc('id')->get() : collect();
        $latest_notification = count($all_notifications) > 0 ? $all_notifications->first() : null;
    @endphp
    <script>
        {!! $settings->tawk_to !!}
    </script>
    <!-- Application container -->
    <div class="container-fluid container-application">
        {{-- Side Bar --}}
        @include('user.sidebar')
        <!-- Content -->
        <div class="main-content position-relative">
            <!-- Main nav -->
            @include('user.topmenu')

            <!-- Page content -->
            <div class="page-content">
                @yield('content')
            </div>
            <!-- Footer -->
            <div class="pt-5 pb-4 footer footer-light sticky-bottom" id="footer-main">
                <div class="text-center row text-sm-left align-items-sm-center">
                    <div class="col-sm-6">
                        <p class="mb-0 text-sm">All Rights Reserved &copy; {{ $settings->site_name }}
                            {{ date('Y') }}</p>
                    </div>
                    @if ($settings->google_translate == 'on')
                        <div class="text-right col-sm-6 text-md-center">
                            <div id="google_translate_element"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            // Theme toggle: sets html[data-theme], remembers it, and keeps the
            // label in sync across every toggle on the page.
            (function () {
                var root = document.documentElement;
                var buttons = document.querySelectorAll('[data-theme-toggle]');
                function sync() {
                    var dark = root.dataset.theme === 'dark';
                    buttons.forEach(function (b) {
                        b.setAttribute('aria-pressed', dark ? 'true' : 'false');
                        var label = b.querySelector('[data-theme-label]');
                        if (label) label.textContent = dark ? 'Light mode' : 'Dark mode';
                    });
                }
                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
                        root.dataset.theme = next;
                        try { localStorage.setItem('gg-theme', next); } catch (e) {}
                        sync();
                    });
                });
                sync();
            })();
        </script>

        <!-- Scripts -->
        <!-- Core JS - includes jquery, bootstrap, popper, in-view and sticky-kit -->
        <script src="{{ asset('dash2/js/purpose.core.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
        <!-- Bootstrap Notify -->
        <script src="{{ asset('dash2/libs/bootstrap-notify/bootstrap-notify.min.js') }} "></script>
        <!-- Page JS -->
        <script src="{{ asset('dash2/libs/progressbar.js/dist/progressbar.min.js') }}"></script>
        <script src="{{ asset('dash2/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
        <script src="{{ asset('dash2/libs/moment/min/moment.min.js') }}"></script>
        <script src="{{ asset('dash2/libs/fullcalendar/dist/fullcalendar.min.js') }}"></script>
        <script src="{{ asset('dash2/libs/sweetalert/sweetalert.min.js') }} "></script>
        <!-- Purpose JS -->
        <script src="{{ asset('dash2/js/purpose.js') }}"></script>
        <script type="text/javascript"
            src="https://cdn.datatables.net/v/bs4/dt-1.10.21/af-2.3.5/b-1.6.3/b-flash-1.6.3/b-html5-1.6.3/b-print-1.6.3/r-2.2.5/datatables.min.js">
        </script>
        {{-- my custom javascript file --}}
        <script src="{{ asset('dash2/libs/flatpickr/dist/flatpickr.min.js') }}"></script>

    @show
@if($settings->tido)
    <script src="//code.tidio.co/{{$settings->tido}}.js" async></script>
    @endif
    
    
    <!-- GetButton.io widget -->
    @if($settings->whatsapp)
<script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "{{$settings->whatsapp}}", // WhatsApp number
            call_to_action: "Message us", // Call to action
            button_color: "#FF6550", // Color of button
            position: "left", // Position may be 'right' or 'left'
        };
        var proto = 'https:', host = "getbutton.io", url = proto + '//static.' + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>
  @endif
<!-- /GetButton.io widget -->
    <script src="{{ asset('dash2/js/scriptfile.js') }}"></script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.5/dist/umd/popper.min.js"
        integrity="sha384-Xe+8cL9oJa6tN/veChSP7q+mnSPaj5Bcu9mPX5F5xIGE0DVittaqT5lorf0EI7Vk" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.min.js"
        integrity="sha384-ODmDIVzN+pFdexxHEHFBQH3/9/vQ9uori45z4JjnFsRydbmQbmL5t1tQ0culUzyK" crossorigin="anonymous">
    </script>
    @livewireScripts

    @if ($latest_notification)
        <div class="modal fade" id="notificationPopup" tabindex="-1" role="dialog"
            aria-labelledby="notificationPopupLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="notificationPopupLabel">
                            <i class="fa fa-bell mr-2"></i>{{ $latest_notification->type == 'critical' ? 'Important' : ucfirst($latest_notification->type) }} Notification
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="p-3 rounded {{ $latest_notification->type == 'critical' ? 'bg-light border-left border-danger' : 'bg-light' }}">
                            <div class="d-flex align-items-start">
                                <i class="fa {{ $latest_notification->icon }} mt-1 mr-3"></i>
                                <div>
                                    <span class="badge {{ $latest_notification->badge }} mb-1">{{ ucfirst($latest_notification->type) }}</span>
                                    <p class="mb-0 font-weight-bold">{{ $latest_notification->message }}</p>
                                    <small class="text-muted">{{ $latest_notification->created_at->toDayDateTimeString() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            (function() {
                function showPopup() {
                    if (typeof window.jQuery !== 'undefined' && typeof window.jQuery.fn.modal === 'function') {
                        window.jQuery('#notificationPopup').modal('show');
                    } else {
                        setTimeout(showPopup, 300);
                    }
                }
                window.setTimeout(showPopup, 500);
            })();
        </script>
    @endif
 
</body>

</html>
