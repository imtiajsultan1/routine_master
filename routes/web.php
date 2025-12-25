<?php

declare(strict_types=1);

return [
    ['GET', '/', 'PublicController@home'],
    ['GET', '/section', 'PublicController@sectionRoutine'],
    ['GET', '/teacher', 'PublicController@teacherRoutine'],

    ['GET', '/admin/login', 'AuthController@showLogin'],
    ['POST', '/admin/login', 'AuthController@login'],
    ['GET', '/admin/logout', 'AuthController@logout'],

    ['GET', '/admin', 'AdminController@dashboard'],

    ['GET', '/admin/teachers', 'TeachersController@index'],
    ['GET', '/admin/teachers/create', 'TeachersController@create'],
    ['POST', '/admin/teachers/store', 'TeachersController@store'],
    ['GET', '/admin/teachers/edit', 'TeachersController@edit'],
    ['POST', '/admin/teachers/update', 'TeachersController@update'],
    ['POST', '/admin/teachers/delete', 'TeachersController@delete'],

    ['GET', '/admin/courses', 'CoursesController@index'],
    ['GET', '/admin/courses/create', 'CoursesController@create'],
    ['POST', '/admin/courses/store', 'CoursesController@store'],
    ['GET', '/admin/courses/edit', 'CoursesController@edit'],
    ['POST', '/admin/courses/update', 'CoursesController@update'],
    ['POST', '/admin/courses/delete', 'CoursesController@delete'],

    ['GET', '/admin/rooms', 'RoomsController@index'],
    ['GET', '/admin/rooms/create', 'RoomsController@create'],
    ['POST', '/admin/rooms/store', 'RoomsController@store'],
    ['GET', '/admin/rooms/edit', 'RoomsController@edit'],
    ['POST', '/admin/rooms/update', 'RoomsController@update'],
    ['POST', '/admin/rooms/delete', 'RoomsController@delete'],

    ['GET', '/admin/sections', 'SectionsController@index'],
    ['GET', '/admin/sections/create', 'SectionsController@create'],
    ['POST', '/admin/sections/store', 'SectionsController@store'],
    ['GET', '/admin/sections/edit', 'SectionsController@edit'],
    ['POST', '/admin/sections/update', 'SectionsController@update'],
    ['POST', '/admin/sections/delete', 'SectionsController@delete'],

    ['GET', '/admin/time-slots', 'TimeSlotsController@index'],
    ['GET', '/admin/time-slots/create', 'TimeSlotsController@create'],
    ['POST', '/admin/time-slots/store', 'TimeSlotsController@store'],
    ['GET', '/admin/time-slots/edit', 'TimeSlotsController@edit'],
    ['POST', '/admin/time-slots/update', 'TimeSlotsController@update'],
    ['POST', '/admin/time-slots/delete', 'TimeSlotsController@delete'],

    ['GET', '/admin/schedule', 'ScheduleController@index'],
    ['GET', '/admin/schedule/create', 'ScheduleController@create'],
    ['POST', '/admin/schedule/store', 'ScheduleController@store'],
    ['GET', '/admin/schedule/edit', 'ScheduleController@edit'],
    ['POST', '/admin/schedule/update', 'ScheduleController@update'],
    ['POST', '/admin/schedule/delete', 'ScheduleController@delete'],
];

