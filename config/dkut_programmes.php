<?php

// DROPDOWN source of truth for School -> Courses at DeKUT (Kimathi)
// Nursing excluded entirely. Used by Student signup filter and opportunity_field_taxonomy pivot.
// Update here = updates everywhere. No hardcoding in Blade.

return [
    // School of Engineering
    'School of Engineering' => [
        'BSc Electrical and Electronic Engineering',
        'BSc Mechanical Engineering',
        'BSc Civil Engineering',
        'BSc Mechatronic Engineering',
        'BSc Chemical Engineering',
        'Bachelor of Technology in Building Construction',
        'Bachelor of Education in Technology (Civil Engineering)',
        'Bachelor of Education in Technology (Electrical & Electronic Engineering)',
        'Bachelor of Education in Technology (Mechanical Engineering)',
    ],

    // School of Science
    'School of Science' => [
        'BSc Actuarial Science',
        'BSc Industrial Chemistry',
        'BSc Leather Technology',
        'BSc Mathematics and Modelling Processes',
        'BSc Geological Sciences and Technology',
        'BSc Geology',
        'BSc Polymer Chemistry',
    ],

    // School of Business Management and Economics
    'School of Business Management and Economics' => [
        'Bachelor of Commerce (BCom)',
        'Bachelor of Business Administration (BBA)',
        'Bachelor of Purchasing & Supplies Management',
        'BSc Business Information Technology (BBIT)',
        'BSc Criminology and Security Management',
    ],

    // School of Computer Science and Information Technology
    'School of Computer Science and Information Technology' => [
        'BSc Computer Science',
        'BSc Information Technology',
        'BSc Telecommunication and Information Engineering',
    ],

    // Institute of Geomatics, GIS & Remote Sensing (IGGReS)
    'Institute of Geomatics, GIS & Remote Sensing (IGGReS)' => [
        'BSc Geomatics and Geospatial Information Systems',
        'BSc Geospatial Information Science and Remote Sensing',
    ],

    // Institute of Food Bioresources Technology
    'Institute of Food Bioresources Technology' => [
        'BSc Food Science and Technology',
        'BSc Nutrition and Dietetics',
    ],

    // Institute of Tourism and Hospitality Management
    'Institute of Tourism and Hospitality Management' => [
        'Bachelor of Sustainable Tourism and Hospitality Management',
    ],
];
