<?php require 'config.php';
crud('notes', ['subject_id', 'title', 'description', 'file_url'], ['optional' => ['description', 'file_url'], 'filters' => ['subject_id']]);
