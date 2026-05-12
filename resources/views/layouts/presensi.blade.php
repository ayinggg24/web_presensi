<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Web Presensi')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background: linear-gradient(135deg,#e8f5e9,#f1f8e9);
            min-height:100vh;
        }

        .header-section{
            background: linear-gradient(135deg,#2e7d32,#43a047);
            border-radius:16px;
            padding:20px 24px;
            color:white;
            margin-bottom:20px;
            box-shadow:0 4px 15px rgba(46,125,50,0.3);
        }

        .header-section h2{
            color:white;
            font-weight:700;
            margin:0;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 4px 20px rgba(0,0,0,0.05);
            background:white;
            margin-bottom:20px;
        }

        .card-body{
            padding:24px;
        }

        .section-title{
            font-weight:700;
            color:#2e7d32;
            font-size:18px;
        }

        .table-section-title{
            font-weight:600;
            font-size:18px;
            color:#2e7d32;
            display:flex;
            align-items:center;
            gap:8px;
            margin-bottom:10px;
        }

        .table-section-title::after{
            content:"";
            flex:1;
            height:1px;
            background:#ddd;
            margin-left:10px;
        }

        .table-section-title.internal{
            color:#2e7d32;
        }

        .table-section-title.eksternal{
            color:#1565c0;
        }

        .info-label{
            color:#555;
            font-weight:600;
        }

        .info-value{
            color:#222;
        }

        .table thead tr{
            background: linear-gradient(135deg,#2e7d32,#43a047);
            color:white;
        }

        .table thead th{
            border:none;
            font-weight:600;
            padding:12px 16px;
        }

        .table tbody tr:hover{
            background-color:#f1f8e9;
        }

        .table tbody td{
            padding:12px 16px;
            vertical-align:middle;
        }

        .thead-internal tr,
        .thead-eksternal tr{
            background:transparent !important;
            color:#333 !important;
        }

        .thead-internal th,
        .thead-eksternal th{
            border:none !important;
            font-weight:700;
            font-size:16px;
        }

        .btn-primary{
            background: linear-gradient(135deg,#2e7d32,#43a047);
            border:none;
            border-radius:10px;
            font-weight:600;
        }

        .btn-success{
            background: linear-gradient(135deg,#388e3c,#66bb6a);
            border:none;
            border-radius:10px;
            font-weight:600;
        }

        .btn-secondary{
            border-radius:10px;
            font-weight:500;
        }

        .badge{
            padding:6px 12px;
            border-radius:50px;
            font-weight:500;
        }

        .page-link{
            color:#2e7d32;
            border-radius:8px !important;
            margin:0 2px;
        }

        .page-item.active .page-link{
            background-color:#2e7d32;
            border-color:#2e7d32;
        }

        div.small.text-muted{
            display:none !important;
        }

        .select2-container .select2-selection--single{
            height:38px;
            border-radius:10px !important;
            border:1px solid #ced4da;
            padding:4px 8px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height:28px;
            color:#222;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow{
            height:36px;
        }

        .select2-container--default .select2-results__option--highlighted{
            background-color:#2e7d32 !important;
        }

        .select2-dropdown{
            border-radius:10px !important;
            border:1px solid #ced4da;
        }

        .print-area{
            display:none;
        }



        /* ================= PRINT ================= */

.print-area{
    display:none;
}

@media print {

    @page{
        margin:1.5cm;
    }

    body *{
        visibility:hidden;
    }

    .print-area,
    .print-area *{
        visibility:visible;
    }

    .print-area{
        display:block !important;
        position:absolute;
        left:0;
        top:0;
        width:100%;
        padding:20px;
        background:white;
        font-family:'Tahoma',sans-serif !important;
    }

    /* sembunyikan header browser */
    head,
    header{
        display:none !important;
    }

    .print-title{
        text-align:center;
        font-weight:700;
        font-size:20px;
        letter-spacing:1px;
        margin-bottom:12px;
        border-bottom:2px solid black;
        padding-bottom:6px;
        font-family:'Tahoma',sans-serif;
    }

    .print-info table{
        width:100%;
        border:none !important;
        margin-bottom:10px;
    }

    .print-info td{
        border:none !important;
        padding:3px 6px;
        font-family:'Tahoma',sans-serif;
        font-size:13px;
    }

    .print-info td:first-child{
        width:100px;
        font-weight:600;
    }

    .print-info td:nth-child(2){
        width:10px;
    }

    .print-table{
        width:100%;
        border-collapse:collapse;
        margin-top:10px;
        font-family:'Tahoma',sans-serif;
        font-size:12px;
    }

    .print-table th,
    .print-table td{
        border:1px solid black !important;
        padding:6px 8px;
        color:black !important;
    }

    .print-table th{
        background:#f0f0f0 !important;
        font-weight:700;
    }

    .print-section-title{
        font-weight:700;
        font-size:14px;
        margin-top:18px;
        margin-bottom:6px;
        font-family:'Tahoma',sans-serif;
    }

    .print-footer{
        display:flex !important;
        justify-content:flex-end;
        margin-top:30px;
    }

    .qr-box{
        text-align:center;
    }

    .qr-box div{
        font-size:11px;
        font-family:'Tahoma',sans-serif;
        margin-top:4px;
    }

    /* sembunyikan element website */
    .btn,
    .pagination,
    .select2,
    .header-section,
    form{
        display:none !important;
    }
    .info-table td{
    padding: 14px 8px;
    vertical-align: top;
}

.info-label{
    width: 140px;
    white-space: nowrap;
    font-weight: 600;
    color: #222;
}

.colon{
    width: 10px;
    text-align: center;
    font-weight: 600;
}

.info-value{
    color: #222;
    padding-left: 8px !important;
    word-break: break-word;
}

}

        @yield('styles')

    </style>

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
        placeholder:'Cari Divisi',
        allowClear:true,
        width:'resolve'
    });

    $('#filterDivisi').on('change',function(){
        $(this).closest('form').submit();
    });

</script>

@yield('scripts')

</body>
</html>
