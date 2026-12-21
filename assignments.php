<?php require 'config.php';
crud('assignments', ['subject_id', 'title', 'description', 'due_date'], ['optional' => ['description'], 'filters' => ['subject_id']]);
