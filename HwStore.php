<?php


//echo $_REQUEST

//print_r(value: $_REQUEST)

$student_name = $_REQUEST['student_name']
$error = []

echo strlen(string: $student_name)
    exit()
    
    if(empty($student_name)){
    /*echo*/ $errors[]= "name koi"
        }else if (strlen(string: $student_name) < 3){
    /*echo*/ $errors[]= "puro"
        }else if (strlen(string: $student_name) > 30){
    /*echo*/ $errors[]= "ar koto"
        }

//print_r(value: $errors)

if(count(value: $errors) > 0){
header(header: "Location:index.php")
    }else{
    }