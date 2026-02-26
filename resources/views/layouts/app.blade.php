<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            @font-face {
              font-family: "Cairo";
              src: url("/fonts/Cairo-VariableFont_slnt,wght.ttf") format("truetype");
              font-weight: 100 900;
              font-style: normal;
            }

            button.languageButton {
                width: 64px;
                height: 28px;
                font-family: Cairo, Figtree, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
                font-size: 12px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-right: 4px;
            }

            button.languageButton.active {
                background-color: #105B47;
                color: #FFFFFF;
            }

            button.languageButton.inactive {
                color: #726F8C;
                background-color: transparent;
            }

            button.languageButton:hover {
                box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            }

            button.languageButton.inactive:hover {
                color: #105B47; 
                background-color: rgba(16, 91, 71, 0.1);
            }

            .navigationItem a {
                border-color: #105B47;
            }
        </style>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    </head>
    <body class="m-0 font-sans antialiased h-full overflow-x-hidden">
        <div class="h-full flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow flex-shrink flex-basis-auto">
                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function switchLanguage(isEnglish) {
                const arabicBtn = $("button#setArabicBtn");
                const englishBtn = $("button#setEnglishBtn");
                const iframeArabic = $("iframe#powerbi-report-arabic");
                const iframeEnglish = $("iframe#powerbi-report-english");

                arabicBtn.toggleClass("active", !isEnglish);
                arabicBtn.toggleClass("inactive", isEnglish);

                englishBtn.toggleClass("active", isEnglish);
                englishBtn.toggleClass("inactive", !isEnglish);
                    
                if (iframeArabic.length) {
                    if (isEnglish) {
                        iframeEnglish.css("display", "block");
                        iframeArabic.css("display", "none");

                        // iframe.attr("src", "https://app.powerbi.com/view?r=eyJrIjoiYTEzMGFmOGUtN2Y1ZC00MjM0LTg2N2ItYjc4NGNhZTEwYjZhIiwidCI6IjlkOWRmMmJkLWE2NTgtNDg1Ni05NzYzLWEyNTUyMWUwOTJkYSIsImMiOjl9");
                    } else {
                        iframeEnglish.css("display", "none");
                        iframeArabic.css("display", "block");

                        // iframe.attr("src", "https://app.powerbi.com/view?r=eyJrIjoiN2VlYzhmYzctMWZhYS00Yjc1LWIwNTktZGQ0YzQ1MGVmOTJhIiwidCI6IjlkOWRmMmJkLWE2NTgtNDg1Ni05NzYzLWEyNTUyMWUwOTJkYSIsImMiOjl9");
                    }
                }
            }

            $(document).ready(function() {
                const arabicBtn = $("button#setArabicBtn");
                const englishBtn = $("button#setEnglishBtn");

                arabicBtn.click(function(){
                    switchLanguage(false)
                });

                englishBtn.click(function(){
                    switchLanguage(true)
                });
            });
        </script>
    </body>
</html>
