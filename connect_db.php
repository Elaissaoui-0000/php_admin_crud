<?php

$con = mysqli_connect('localhost','root','','admine_portfolio');

if(!$con){
    echo "connect failed" . mysqli_connect_error();
}