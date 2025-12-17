<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/public/assets/backend/images/favicon.png') }}">
    <title> H. S. Scientific & Chemical Co. :: Admin Home</title>
    <!-- Custom CSS -->
    <link href="{{ asset('/public/backend/assets/backend/libs/flot/css/float-chart.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('/public/backend/assets/backend/dist/css/style.min.css') }}" rel="stylesheet">

    <!-- For Form -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/public/backend/assets/backend/libs/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/public/backend/assets/backend/libs/jquery-minicolors/jquery.minicolors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/public/backend/assets/backend/libs/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/public/backend/assets/backend/libs/quill/dist/quill.snow.css') }}">
    <link href="{{ asset('/public/backend/assets/backend/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- For Form -->

    <!-- For Table -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/public/backend/assets/backend/extra-libs/multicheck/multicheck.css') }}">
    <link rel="stylesheet" href="{{ asset('/public/backend/assets/backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">

    <!-- For print page -->
    <script language="javascript" type="text/javascript">
        function goto(str) {
            window.open(str, 'Registration', 'status=1,width=900,height=600,toolbar=no,scrollbars=yes,menubar=yes');
        }

        function goto1(str) {
            //alert(str);
            window.open(str, 'Product Pop View', 'status=1,width=900,height=400,toolbar=no,scrollbars=yes,menubar=yes');
        }

        function goto2(str) {
            //alert(str);
            window.open(str, 'Product Size Add', 'status=1,width=800,height=300,toolbar=no,scrollbars=yes,menubar=yes');
        }

        function goto3(str) {
            //alert(str);
            window.open(str, 'Product Color Add', 'status=1,width=900,height=400,toolbar=no,scrollbars=yes,menubar=yes');
        }
    </script>
    <!-- For print page -->

    <!-- For Table -->

    <!-- For include style file in blade -->
    @yield('style')
    <!-- For include style file in blade -->

    <!-- For include js file in blade -->
    @yield('scripts')
    <!-- For include style file in blade -->

    <script type="text/javascript" src="{{ asset('/public/backend/ckeditor/ckeditor.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include('backend.layouts.header')
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include('backend.layouts.left_bar')
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            @yield('content')
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            @include('backend.layouts.footer')
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('/public/backend/assets/backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('/public/backend/assets/backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('/public/backend/assets/backend/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('/public/backend/assets/backend/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('/public/backend/assets/backend/dist/js/custom.min.js') }}"></script>
    <!--This page JavaScript -->
    <!-- <script src="{{ asset('/public/assets/backend/dist/js/pages/dashboards/dashboard1.js') }}"></script> -->
    <!-- Charts js Files -->
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/excanvas.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/dist/js/pages/chart/chart-page-init.js') }}"></script>

    <!-- For Form -->
    <script src="{{ asset('/public/backend/assets/backend/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/dist/js/pages/mask/mask.init.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/jquery-asColor/dist/jquery-asColor.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/jquery-asGradient/dist/jquery-asGradient.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/jquery-asColorPicker/dist/jquery-asColorPicker.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/jquery-minicolors/jquery.minicolors.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/libs/quill/dist/quill.min.js') }}"></script>
    <script>
        //***********************************//
        // For select 2
        //***********************************//
        $(".select2").select2();

        /*colorpicker*/
        $('.demo').each(function() {
            //
            // Dear reader, it's actually very easy to initialize MiniColors. For example:
            //
            //  $(selector).minicolors();
            //
            // The way I've done it below is just for the demo, so don't get confused
            // by it. Also, data- attributes aren't supported at this time...they're
            // only used for this demo.
            //
            $(this).minicolors({
                control: $(this).attr('data-control') || 'hue',
                position: $(this).attr('data-position') || 'bottom left',

                change: function(value, opacity) {
                    if (!value) return;
                    if (opacity) value += ', ' + opacity;
                    if (typeof console === 'object') {
                        console.log(value);
                    }
                },
                theme: 'bootstrap'
            });

        });
        /*datwpicker*/
        jQuery('.mydatepicker').datepicker();
        jQuery('#datepicker-autoclose').datepicker({
            autoclose: true,
            todayHighlight: true
        });
        var quill = new Quill('#editor', {
            theme: 'snow'
        });
    </script>
    <!-- For Form -->

    <!-- For Table -->
    <script src="{{ asset('/public/backend/assets/backend/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/backend/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#zero_config').DataTable();
    </script>
    <!-- For Table -->
    <script>
        function getsubcategory() {
            var cata_id = $("#cata_id").val();
            // alert(cata_id);

            $.ajax({
                type: "get",
                url: "{{URL::to('get-sub')}}",
                data: {
                    cata_id: cata_id
                },
                success: function(data) {
                    //      alert(data);
                    $("#subcata_id").html(data);
                }
            })
        }
    </script>

    <script>
        function getchildcategory() {
            var subcata_id = $("#subcata_id").val();
            // alert(subcata_id);

            $.ajax({
                type: "get",
                url: "{{URL::to('get-child')}}",
                data: {
                    subcata_id: subcata_id
                },
                success: function(data) {
                    //      alert(data);
                    $("#childcata_id").html(data);
                }
            })
        }
    </script>
    @if(Session::has('success'))
    <script>
        swal({
            title: "Success",
            text: "{{ Session::get('success') }}",
            icon: "success",
            button: "OK"
        });
    </script>
    @endif
    @if(Session::has('error'))
    <script>
        swal({
            title: "Error",
            text: "{{ Session::get('error') }}",
            icon: "error",
            button: "OK"
        });
    </script>
    @endif
    @if(Session::has('warning'))
    <script>
        swal({
            title: "Warning",
            text: "{{ Session::get('warning') }}",
            icon: "warning",
            button: "OK"
        });
    </script>
    @endif

    @stack('js')
</body>

</html>