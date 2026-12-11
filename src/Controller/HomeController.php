<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\App\View;

class HomeController
{
    function home()
    {
        View::render('/home', [
            'title' => 'SI-TIK Attendace Generate'
        ]);
    }
}
