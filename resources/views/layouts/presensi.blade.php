<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Web Presensi')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>

        * { font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            min-height: 100vh;
        }

        .header-section {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border-radius: 16px;
            padding: 20px 24px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(46,125,50,0.3);
        }

        .header-section h2 {
            color: white;
            font-weight: 700;
            margin: 0;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            background: white;
            margin-bottom: 20px;
        }

        .card-body { padding: 24px; }

        .section-title {
            font-weight: 700;
            color: #2e7d32;
            font-size: 18px;
        }

        .table-section-title {
            font-weight: 600;
            font-size: 18px;
            color: #2e7d32;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .table-section-title::after { display: none; }

        .table-section-title .left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-section-title.internal { color: #2e7d32; }
        .table-section-title.eksternal { color: #1565c0; }

        .info-label { color: #555; font-weight: 600; }
        .info-value { color: #222; }


        .thead-internal tr,
.thead-eksternal tr {
    background: none !important;
    color: #333 !important;
}

        .thead-internal th,
.thead-eksternal th {
    color: #333 !important;
    border: 1px solid #dee2e6 !important; /* ← ganti dari none ke border */
    font-weight: 700 !important;
    padding: 12px 16px !important;
    text-align: center !important;
    background: transparent !important;
}

        .toggle-btn {
            background: none;
            border: none;
            outline: none;
            box-shadow: none;
            cursor: pointer;
            color: #2e7d32;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0;
        }
        .toggle-btn:hover  { color: #1b5e20; }
        .toggle-btn:focus  { outline: none !important; box-shadow: none !important; }
        .toggle-btn:active { outline: none !important; box-shadow: none !important; }

        .btn-primary {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-success {
            background: linear-gradient(135deg, #388e3c, #66bb6a);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-secondary {
            border-radius: 10px;
            font-weight: 500;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .page-link {
            color: #2e7d32;
            border-radius: 8px !important;
            margin: 0 2px;
        }

        .page-item.active .page-link {
            background-color: #2e7d32;
            border-color: #2e7d32;
        }

        div.small.text-muted { display: none !important; }

        .select2-container .select2-selection--single {
            height: 38px;
            border-radius: 10px !important;
            border: 1px solid #ced4da;
            padding: 4px 8px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
            color: #222;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default .select2-results__option--highlighted {
            background-color: #2e7d32 !important;
        }

        .select2-dropdown {
            border-radius: 10px !important;
            border: 1px solid #ced4da;
        }

        .print-area { display: none; }

        /* ================= PRINT ================= */
 @media print {

    @page {
        margin: 1.5cm;
    }

    body * {
        visibility: hidden;
    }

    .print-area,
    .print-area * {
        visibility: visible;
    }

    .print-area {
        display: block !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
        background: white;
        font-family: 'Tahoma', sans-serif !important;
    }

    head,
    header {
        display: none !important;
    }

    /* ================= HEADER ================= */

 .print-header {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    padding-bottom: 10px;
    border-bottom: 2px solid black;
    min-height: 90px;
}

.print-title {
    font-weight: 700;
    font-size: 22px;
    letter-spacing: 1px;
    margin: 0;
    font-family: 'Tahoma', sans-serif;
    line-height: normal;
}

.print-logo {
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 90px;
    object-fit: contain;
}

    /* ================= INFO ================= */

    .print-info table {
        width: 100%;
        border: none !important;
        margin-bottom: 15px;
    }

    .print-info td {
        border: none !important;
        padding: 4px 6px;
        font-size: 13px;
        color: black !important;
    }

    .print-info td:first-child {
        width: 120px;
        font-weight: 700;
    }

    .print-info td:nth-child(2) {
        width: 10px;
    }

    /* ================= JUDUL SECTION ================= */

    .print-section-title {
        font-weight: 700;
        font-size: 15px;
        margin-top: 20px;
        margin-bottom: 8px;
    }

    .print-section-title.internal {
        color: #2e7d32 !important;
    }

    .print-section-title.eksternal {
        color: #1565c0 !important;
    }

    /* ================= TABEL ================= */

    .print-table {
        width: 100% !important;
        table-layout: fixed;
        border-collapse: collapse;
        margin-top: 8px;
        margin-bottom: 15px;
        font-size: 12px;
    }

    .print-table th,
    .print-table td {
        border: 1px solid black !important;
        padding: 8px;
        color: black !important;
        word-wrap: break-word;
    }

    .print-table th {
        background: white !important;
        color: black !important;
        text-align: center;
        font-weight: 700;

    }

    .print-table.internal,
    .print-table.eksternal {
        width: 100% !important;
    }

    /* ================= FOOTER ================= */

    .print-footer {
        display: flex !important;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .qr-box {
        text-align: center;
    }

    .qr-box div {
        font-size: 11px;
        margin-top: 4px;
    }

    /* ================= HIDE ================= */

    .btn,
    .pagination,
    .select2,
    .header-section,
    form {
        display: none !important;
    }
}
    </style>

    @stack('styles')

</head>
<body>

<div class="container mt-4 pb-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $('#filterDivisi').select2({
        placeholder: 'Cari Divisi',
        allowClear: true,
        width: 'resolve'
    });

    $('#filterDivisi').on('change', function () {
        $(this).closest('form').submit();
    });
</script>

@stack('scripts')

</body>
</html>
