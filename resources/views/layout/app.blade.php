<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>مدیریت تدارکات</title>
    <!-- core:css -->
    <link rel="stylesheet" href="{{asset('assets/vendors/core/core.css')}}">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- end plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{asset('assets/fonts/feather-font/css/iconfont.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('assets/css/demo_1/style.css')}}" id="light-theme">
    <link rel="stylesheet" href="{{asset('assets/css/demo_2/style.css')}}" id="dark-theme">

    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" />

    <link rel="stylesheet" href="{{asset('datatable/dataTables.bootstrap5.min.css')}}">
    <link href="{{asset('toastr/toastr.css')}}" rel="stylesheet">
    <link href="{{asset('sweetalert2/sweetalert2.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('datepicker/persian-datepicker.css')}}">

 <link href="{{asset('bootstrap-fileinput/bootstrap-fileinput.css')}}" rel="stylesheet" type="text/css"/>





    <style>
        /* input {
        border: 1px solid #929ae3 !important;
        }
        textarea{
        border: 1px solid #929ae3 !important;

        } */

        /* .card{
            background-color: #d3e3fd;
        } */
    </style>


</head>

<body class="rtl">
    <div class="main-wrapper">

        <!-- partial:../../partials/_sidebar.html -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <a href="#" class="sidebar-brand">
                    <!-- @lang('layout.Letter')<span> @lang('layout.Archive')</span> -->
                    مدیریت<span> تدارکات</span>
                </a>
                <div class="sidebar-toggler not-active">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="sidebar-body">
                @include('layout.parts.sidebar')
            </div>
        </nav>
        @include('layout.parts.quicksidebar')
        <!-- partial -->

        <div class="page-wrapper">

            <!-- partial:../../partials/_navbar.html -->
           @include('layout.parts.navbar')
            <!-- partial -->

            <div class="page-content">

          

            @yield('content')

            </div>

            <!-- partial:../../partials/_footer.html -->
           @include('layout.parts.footer')
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{asset('assets/vendors/core/core.js')}}"></script>
    <!-- endinject -->
    <!-- plugin js for this page -->
    <!-- end plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('assets/vendors/feather-icons/feather.min.js')}}"></script>
    <script src="{{asset('assets/js/template.js')}}"></script>
    <script src="{{asset('assets/vendors/jquery-validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('assets/js/form-validation.js')}}"></script>


    <script src="{{asset('datatable/jquery-3.5.1.js')}}"></script>

    <script src="{{asset('datatable/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('datatable/dataTables.bootstrap5.min.js')}}"></script>
    <script src="{{asset('toastr/toastr.min.js')}}"></script>
    <!-- <script src="{{asset('sweetalert2/sweetalert2.js')}}"></script> -->
    <script src="{{asset('sweetalert2/sweetalert211.js')}}"></script>

    <script src="{{asset('datepicker/persian-date.js')}}"></script>
    <script src="{{asset('datepicker/persian-datepicker.js')}}"></script>

    <script src="{{ asset('vuejs/vue.min.v2.6.8.js') }}"></script>
    <script src="{{ asset('vuejs/vue_select.js') }}" type="text/javascript"></script>
    <script src="{{asset('bootstrap-fileinput/bootstrap-fileinput.js')}}" type="text/javascript"></script>


    


    <script>
                toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-bottom-right",
            // "preventDuplicates": false,
            // "onclick": null,
            // "showDuration": "300",
            // "hideDuration": "1000",
            // "timeOut": "60000",
            // "extendedTimeOut": "60000",
            // "showEasing": "swing",
            // "hideEasing": "linear",
            // "showMethod": "fadeIn",
            // "hideMethod": "fadeOut"
        };

    //    function deleteItemAjax(element, datatableId = null){
    //     Swal.fire("SweetAlert2 is working!");
    //    }

        function deleteItemAjax(element, datatableId = null) {
            $('.swal2-deny').css('display', 'none !important');

            console.log('delete')
            var e = $(element);
            var form = e.parent('form').get(0);
            var url = $(form).get(0).action;
            var table = $(datatableId).DataTable();

            Swal.fire({
                    //  icon: "warning",
                    title: "@lang('layout.DeleteTitle')",
                    text: "@lang('layout.DeleteMessage')",



                    // icon: "question",
                    iconHtml: "؟",
                    confirmButtonText: "@lang('layout.Delete')",
                    cancelButtonText: "@lang('layout.Cancel')",
                    // showCloseButton: true,

                    // dangerMode: true,

                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",

                })


                .then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'DELETE',
                            url: url,
                            headers: {
                                'X-CSRF-TOKEN': "{{csrf_token()}}"
                            },
                            success: function(result) {
                                // Swal.fire("{{__('message.DSuccess')}}",result.message);

                                toastr.success('', result.message);
                                table.ajax.reload();
                            },
                            error: function(error) {
                                Swal.fire("{{__('layout.Warning')}}", error.responseJSON.message);

                            }
                        });
                    }
                });

        }

        $(document).ready(function(){
        date = $(".date").persianDatepicker({
                    initialValue: false,
                    observer: true,
                    // autocomplete: true,
                    format: 'YYYY/MM/DD',
                    autoClose: true,
                    response:true,
                    initialValueType:'persian',
                    calendarType: 'persian',
                    calendar:{
                        persian:{
                            locale:'fa'
                        }
                    }
                });
        });


        function systemLogout(element) {

event.preventDefault();


var e = $(element);
Swal.fire({
        title: "@lang('layout.LogoutMessage')",
        // text: "@lang('layout.DeleteMessage')",



        // icon: "question",
        iconHtml: "؟",
        confirmButtonText: "@lang('layout.LogOut')",
        cancelButtonText: "@lang('layout.Cancel')",
        // showCloseButton: true,

        dangerMode: true,

        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
    })

    .then((result) => {
        if (result.isConfirmed) {

            document.getElementById('logout-form-menu').submit();
            return true
        } else {

        }
    });


}




    </script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
      document.getElementById('dark-theme').removeAttribute('disabled');
      document.getElementById('light-theme').setAttribute('disabled', true);
    } else {
      document.getElementById('light-theme').removeAttribute('disabled');
      document.getElementById('dark-theme').setAttribute('disabled', true);
    }
  });

  // Event listener to handle theme switch
  document.querySelectorAll('.theme-item').forEach(item => {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      
      const theme = item.getAttribute('data-theme');
      
      // Change the theme class on the body
      if (theme === 'dark') {
        document.getElementById('dark-theme').removeAttribute('disabled');
        document.getElementById('light-theme').setAttribute('disabled', true);
      } else {
        document.getElementById('light-theme').removeAttribute('disabled');
        document.getElementById('dark-theme').setAttribute('disabled', true);
      }

      // Save the theme in localStorage
      localStorage.setItem('theme', theme);
    });
  });
</script>




    @stack('scripts')



    <!-- endinject -->
    <!-- custom js for this page -->
    <!-- end custom js for this page -->
</body>

</html>