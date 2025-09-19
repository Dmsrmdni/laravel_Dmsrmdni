<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.sections.head')

</head>

<body class="d-flex flex-column">
    {{-- <div id="loader" class="fixed inset-0 bg-black flex items-center justify-center z-[999] opacity-50">
        <div class="w-16 h-16 border-8 border-greyscale-0 border-t-primary-base rounded-full loader"></div>
    </div> --}}

    @include('layouts.sections.navbar')

    <main id="content" class="py-4 flex-grow-1">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="bg-light text-muted py-2 border-top">
        <div class="container">
            <small>&copy; {{ date('Y') }} dmsrmdni. All rights reserved.</small>
        </div>
    </footer>

    @include('layouts.sections.script')
</body>

</html>
