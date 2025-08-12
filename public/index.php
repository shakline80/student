<?php
/**
 * Driving School Management System - Main Entry Point
 * 
 * This file serves as the front controller for the MVC application.
 * All requests are routed through this file.
 */

// Start session
session_start();

// Load configuration
require_once "../config/config.php";

// Load core classes
require_once "../core/Router.php";
require_once "../core/Controller.php";
require_once "../core/Model.php";
require_once "../core/Auth.php";

// Load helper functions
require_once "../helpers/functions.php";

// Initialize router
$router = new Router();

// Define routes
$router->addRoute("GET", "/", "DashboardController@index");
$router->addRoute("GET", "/login", "AuthController@showLogin");
$router->addRoute("POST", "/login", "AuthController@login");
$router->addRoute("GET", "/logout", "AuthController@logout");

// Dashboard routes
$router->addRoute("GET", "/dashboard", "DashboardController@index");

// Student routes
$router->addRoute("GET", "/students", "StudentController@index");
$router->addRoute("GET", "/students/create", "StudentController@create");
$router->addRoute("POST", "/students", "StudentController@store");
$router->addRoute("GET", "/students/{id}", "StudentController@show");
$router->addRoute("GET", "/students/{id}/edit", "StudentController@edit");
$router->addRoute("POST", "/students/{id}", "StudentController@update");
$router->addRoute("POST", "/students/{id}/delete", "StudentController@delete");

// Instructor routes
$router->addRoute("GET", "/instructors", "InstructorController@index");
$router->addRoute("GET", "/instructors/create", "InstructorController@create");
$router->addRoute("POST", "/instructors", "InstructorController@store");
$router->addRoute("GET", "/instructors/{id}", "InstructorController@show");
$router->addRoute("GET", "/instructors/{id}/edit", "InstructorController@edit");
$router->addRoute("POST", "/instructors/{id}", "InstructorController@update");
$router->addRoute("POST", "/instructors/{id}/delete", "InstructorController@delete");

// Lesson routes
$router->addRoute("GET", "/lessons", "LessonController@index");
$router->addRoute("GET", "/lessons/create", "LessonController@create");
$router->addRoute("POST", "/lessons", "LessonController@store");
$router->addRoute("GET", "/lessons/{id}", "LessonController@show");
$router->addRoute("GET", "/lessons/{id}/edit", "LessonController@edit");
$router->addRoute("POST", "/lessons/{id}", "LessonController@update");
$router->addRoute("POST", "/lessons/{id}/delete", "LessonController@delete");

// Invoice routes
$router->addRoute("GET", "/invoices", "InvoiceController@index");
$router->addRoute("GET", "/invoices/create", "InvoiceController@create");
$router->addRoute("POST", "/invoices", "InvoiceController@store");
$router->addRoute("GET", "/invoices/{id}", "InvoiceController@show");
$router->addRoute("GET", "/invoices/{id}/edit", "InvoiceController@edit");
$router->addRoute("POST", "/invoices/{id}", "InvoiceController@update");
$router->addRoute("POST", "/invoices/{id}/delete", "InvoiceController@delete");

// Handle the request
$router->dispatch();
