<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

<title>@yield('title') - {{ config('app.name') }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

<!-- Sweet Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

<style>
    html,
    body {
        height: 100%;
    }

    .dataTables_info {
        color: #6c757d;
    }

    .paginate_button.page-item .page-link {
        border: none;
        border-radius: 4px;
        margin: 4px 2px 0px;
        color: #212529;
    }

    .paginate_button.page-item.active .page-link {
        background-color: #212529;
        color: white;
    }

    .paginate_button.page-item.disabled .page-link {
        color: #6c757d;
    }

</style>
