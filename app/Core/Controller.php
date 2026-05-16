<?php

namespace App\Core;

class Controller
{
    // Load model
    public function model($model)
    {
        // Require model file
        require_once '../app/Models/' . $model . '.php';

        // Instantiate model
        $class = '\\App\\Models\\' . $model;
        return new $class();
    }

    // Load view
    public function view($view, $data = [])
    {
        // Check for view file
        if (file_exists('../resources/views/' . $view . '.php')) {
            require_once '../resources/views/' . $view . '.php';
        } else {
            // View does not exist
            die('View does not exist');
        }
    }
}
