<?php require 'config.php';
// Student: POST {message}. Admin: GET list / DELETE.
crud('feedback', ['message'], ['student_create' => 1, 'read_admin' => 1]);
