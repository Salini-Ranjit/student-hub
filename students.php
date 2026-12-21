<?php require 'config.php';
// Admin manage students (no password in output). Students register via auth.php
crud('students', ['name', 'email', 'course_id', 'semester', 'phone'], [
    'select' => 'id,name,email,course_id,semester,phone,created_at',
    'read_admin' => 1, 'no_create' => 1, 'filters' => ['course_id', 'semester']
]);
