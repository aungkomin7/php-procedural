<?php

function index()
{

    $data = fetchAll("select * from courses");


    return page("courses", ["courses" => $data]);
}


function delete()
{
    $id = $_GET['id'];

    if (query("DELETE FROM courses WHERE id = $id")){
        redirect(url("/courses"));
    };
}
