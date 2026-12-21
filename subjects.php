<?php require 'config.php';
crud('subjects', ['course_id', 'name', 'semester'], ['filters' => ['course_id', 'semester']]);
