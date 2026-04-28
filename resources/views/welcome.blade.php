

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
    <link rel="stylesheet" href="{{asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css')}}">
    <!-- end plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{asset('assets/fonts/feather-font/css/iconfont.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('assets/css/demo_1/style.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" />
</head>

<!-- <body>
    <style>
        body{
            background: url('{{ asset("assets/images/logo.png") }}') no-repeat center center fixed;
        background-size: 50%;
        opacity: 0.80;
        }
        
    </style> -->
    <div class="main-wrapper" style="width: 100%; margin: 0; padding: 10px;">
        <div class="page-wrapper" style="width: 100%; margin: 0; padding: 0;">
            <div class="page-content" style="width: 100%; padding: 0;">

                <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin" style="width: 100%; padding: 0;">
                    
                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                        
                        <!-- <div class="input-group date datepicker dashboard-date mb-2 mb-md-0 d-md-none d-xl-flex" id="dashboardDate">
                            <span class="input-group-addon bg-transparent"><i data-feather="calendar" class=" text-primary"></i></span>
                            <input type="text" class="form-control">
                        </div>
                        <button type="button" class="btn btn-outline-info btn-icon-text mr-2 d-none d-md-block">
                            <i class="btn-icon-prepend" data-feather="download"></i>
                            Import
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-icon-text mr-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="printer"></i>
                            Print
                        </button>
                        <button type="button" class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2">
                            <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                            Download Report
                        </button> -->

                        <a 
                            href="{{ route('login') }}"
                            class="btn btn-success btn-icon-text mb-2 mb-md-0 mr-2 ">
                            ورود به سیستم
                        </a>

                        @if (Route::has('register'))
                        <!-- <a 
                            href="{{ route('register') }}"
                            class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2">
                            ثبت نام
                        </a> -->
                        @endif

                    </div>
                    <div>
                        <button class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2" id="clock"> </button>
                        <!-- <h4 class="mb-3 mb-md-0" id="clock"></h4> -->
                        <!-- <a class="nav-link search-toggler" href="javascript:void(0);">
                                    <i id="clock" class="ri-time-line ri-22px scaleX-n1-rtl me-2"></i>
                                </a> -->

                    </div>
                </div>


                <div class="row no-gutters" style="width: 100%; padding: 0; margin: 0;">
                    <div class="col-lg-7 col-xl-8 grid-margin stretch-card" style="padding: 0;">
                        <div class="card" style="width: 100%;">
                            <div class="card-body">
                                
                                <!-- <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <h6 class="card-title mb-0">Monthly sales</h6>
                                    <div class="dropdown mb-2">
                                        <button class="btn p-0" type="button" id="dropdownMenuButton4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton4">
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm ml-2"></i> <span class="">View</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="edit-2" class="icon-sm ml-2"></i> <span class="">Edit</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="trash" class="icon-sm ml-2"></i> <span class="">Delete</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="printer" class="icon-sm ml-2"></i> <span class="">Print</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="download" class="icon-sm ml-2"></i> <span class="">Download</span></a>
                                        </div>
                                    </div>
                                </div> -->
                                
                                <p class=" mb-4" style="text-align: right; font-size:22px; font-weight:bold;color:#727cf5;">{{($message)?$message->content:null}}</p>
                                <p class=" mb-4" style="text-align: right; font-size:25px;color:#a705edff;">دانــش امــــروز فــــردای بهــــتر</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-xl-4 grid-margin stretch-card" style="padding: 0;">
                        <div class="card" style="width: 100%;">
                            <div class="card-body">
                                <!-- <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <h6 class="card-title mb-0">Cloud storage</h6>
                                    <div class="dropdown mb-2">
                                        <button class="btn p-0" type="button" id="dropdownMenuButton5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton5">
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm ml-2"></i> <span class="">View</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="edit-2" class="icon-sm ml-2"></i> <span class="">Edit</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="trash" class="icon-sm ml-2"></i> <span class="">Delete</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="printer" class="icon-sm ml-2"></i> <span class="">Print</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="download" class="icon-sm ml-2"></i> <span class="">Download</span></a>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- <div id="progressbar1" class="mx-auto"></div> -->
                                <div class="row mt-4 mb-3">
                                    <div class="col-6 d-flex justify-content-end">
                                        
                                        <div>
                                            
                                            <!-- <label class="d-flex align-items-center justify-content-end tx-10 text-uppercase font-weight-medium font-weight-bold" style="font-size: 16px;"> {{($message)?$message->author:null}} <span class="p-1 mr-1 rounded-circle bg-primary-muted"></span></label> -->
                                             <!-- <img src="{{ asset("assets/images/logo.png") }}" alt="" style=""> -->
                                              
                                            <h3 class= "font-weight-bold mb-0 text-left" style="color: #a705edff;" >پوهنتون هـــــریوا </h3>
                                        </div>
                                        
                                        <div>

                                        <!-- <img src="{{ asset("assets/images/logo.png") }}" alt="" ,style="size: width: 50px hight: 20px;"> -->
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div> 
                                            <!-- <label class="d-flex align-items-center tx-10 text-uppercase font-weight-medium font-weight-bold" style="font-size: 16px;"> {{($message)?$message->source:null}} <span class="p-1 ml-1 rounded-circle bg-primary "></span></label> -->
                                            <!-- <h5 class="font-weight-bold mb-0">6TB</h5> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- <button class="btn btn-primary btn-block">Upgrade storage</button> -->
                            </div>
                        </div>
                    </div>
                </div> <!-- row -->
            </div>
        </div>
    </div>

    <!-- core:js -->
    <script src="{{asset('assets/vendors/core/core.js')}}"></script>
    <!-- endinject -->
    <!-- plugin js for this page -->
    <script src="{{asset('assets/vendors/chartjs/Chart.min.js')}}"></script>
    <script src="{{asset('assets/vendors/jquery.flot/jquery.flot.js')}}"></script>
    <script src="{{asset('assets/vendors/jquery.flot/jquery.flot.resize.js')}}"></script>
    <script src="{{asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{asset('assets/vendors/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{asset('assets/vendors/progressbar.js/progressbar.min.js')}}"></script>
    <!-- end plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('assets/vendors/feather-icons/feather.min.js')}}"></script>
    <script src="{{asset('assets/js/template.js')}}"></script>
    <!-- endinject -->
    <!-- custom js for this page -->
    <script src="{{asset('assets/js/dashboard.js')}}"></script>
    <script src="{{asset('assets/js/datepicker.js')}}"></script>

    <script>
                /**
         * Fuction for creating clock
         */

         function myClock() {
            thelement = document.getElementById('clock');


            var Digital = new Date();
            var hours = Digital.getHours();
            var minutes = Digital.getMinutes();
            var seconds = Digital.getSeconds();

            var dn = "بعد از ظهر";
            if (hours < 12) {
                dn = "قبل از ظهر";
            }
            if (hours > 12) {
                hours = hours - 12;
            }
            if (hours == 0) {
                hours = 12
            }


            if (minutes <= 9) {
                minutes = "0" + minutes;
            }

            if (seconds <= 9) {
                seconds = "0" + seconds;
            }

            var ctime = hours + ":" + minutes + ":" + seconds + " " + dn;
            thelement.innerHTML = ctime;

            setTimeout("myClock()", 1000)
        }

        window.onload = myClock
    </script>
    <!-- end custom js for this page -->
</body> 

</html> 