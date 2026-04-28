<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\User;
// use App\Models\People;

function welcome(){
    return "Welcome";
}

function userInfo(){
    return auth()->user();
}

function getusers(){
    return User::all();
}




function convert($string)
{
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

    $num = range(0, 9);
    $convertedPersianNums = str_replace($persian, $num, $string);
    $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

    return $englishNumbersOnly;
}

function changeDateFormat($date = '', $type = 0, $report = '')
{

    $is_persian = false;

    if ($date && $date != '') {
        $dateArray = explode('/', $date);
        if (count($dateArray) < 3) {
            return Carbon::now();
        }
        $current_date = date('Y');
        $year = convert($dateArray[0]);
        $month = convert($dateArray[1]);
        $day = convert($dateArray[2]);
        $temp = '';
        if (($dateArray[0] != convert($dateArray[0])) || ($current_date - $year) > 500) {
            $is_persian = true;
        }
        if ($is_persian) {
            $temp = \Morilog\Jalali\CalendarUtils::createCarbonFromFormat(
                'Y/m/d',
                $year . '/' . $month . '/' . $day
            );
            $mydate = Carbon::now();
            $mydate->year = 1;
            $mydate->month = 1;
            $mydate->day = 1;

            $mydate->year = $temp->year;
            $mydate->month = $temp->month;
            $mydate->day = $temp->day;


            $temp = $mydate;
        } else {

            //$temp=Carbon::create($year,$month,$day,1);
            $mydate = Carbon::now();
            $mydate->year = 1;
            $mydate->month = 1;
            $mydate->day = 1;

            $mydate->year  = $year;
            $mydate->month = $month;
            $mydate->day   = $day;
            $temp          = $mydate;
        }
        if ($type) {
        }
        if ($report != '' && $report) {
            return $temp->format('Y-m-d');
        } else {
            return $temp;
        }

        //return strtotime($temp->addDay(1));
    } else {
        return $date;
    }
}

function convertDate($date = '',$time = '')
{
    $temp_date = $date;

    if ($date && $date != '') {


        // if ($date_type == 'jalali') {

            if ($time && $time != 0) {
                $temp_date = \Morilog\Jalali\CalendarUtils::strftime('Y/m/d H:i:s', strtotime($date));
            } else {
                $temp_date = \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($date));
            }
        // } 
        // elseif ($date_type == 'gregorian') {
        //     $temp = $date;

        //     if ($time && $time != 0) {
        //         $v = date('Y/m/d', strtotime($temp));
        //         $temp = $v;
        //     } else {
        //         $v = date('Y/m/d', strtotime($temp));
        //         $temp = $v;
        //     }
        // } 
        // else {
        //         if ($time && $time != 0) {
        //             $temp = \Morilog\Jalali\CalendarUtils::strftime('Y/m/d H:i:s', strtotime($date));
        //         } else {
        //             $temp = \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($date));
        //         }
        // }
    }
    return $temp_date;
}

function humanDate($dob){
    $ageDetail = null;
    if ($dob) {
        $ageDetail = Carbon::parse($dob)->diffInYears();
    }


    return ($ageDetail!=null)? round($ageDetail).' '.__('layout.Year'):null;
}

function formatSizeUnits($bytes)
{
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }

    return $bytes;
}


?>