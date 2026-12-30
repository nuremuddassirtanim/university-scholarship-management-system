<?php
// Student scholarships: screen "2.2 Scholarships" in Figma.

// TODO: sample data from the design. Replace it with Oracle queries after login works.
$student = [
    'id'   => '22-47101-1',
    'name' => 'Ayesha Siddiqua',
];
$currentSemester = 'Fall 2026-2027';

$scholarships = [
    ['id' => 502, 'name' => 'Dr. Anwarul Abedin Scholarship',                 'category' => 'Academic',         'min_cgpa' => 3.80, 'min_credits' => 12, 'gender' => 'Female', 'waiver' => 100],
    ['id' => 501, 'name' => 'Academic Scholarship for Regular Students',      'category' => 'Academic',         'min_cgpa' => 3.75, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 50],
    ['id' => 503, 'name' => 'General Need Based Waiver',                      'category' => 'Financial aid',    'min_cgpa' => 3.50, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 25],
    ['id' => 504, 'name' => 'Sibling Waiver',                                 'category' => 'Financial aid',    'min_cgpa' => 2.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 20],
    ['id' => 505, 'name' => 'Extra-Curricular Scholarship (Sports and Club)', 'category' => 'Extra-curricular', 'min_cgpa' => 3.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 30],
];