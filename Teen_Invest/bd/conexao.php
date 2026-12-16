<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$con = mysqli_connect('localhost', 'root', '', 'edfinanceira');
mysqli_set_charset($con, 'utf8mb4');
