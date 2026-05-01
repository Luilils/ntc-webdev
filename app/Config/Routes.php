<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Route to display the list of students
$routes->get('student', 'Student::index');

// Routes for adding a new student
$routes->get('student/create', 'Student::create');
$routes->post('student/store', 'Student::store');

// Routes for editing an existing student
$routes->get('student/edit/(:num)', 'Student::edit/$1');
$routes->post('student/update/(:num)', 'Student::update/$1');

// Route for deleting a student
$routes->get('student/delete/(:num)', 'Student::delete/$1');


