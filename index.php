<?php

/**
 * Secret Santa Application Entry File
 *
 * This file is responsible for:
 * 1. Reading employee input CSV
 * 2. Reading previous year assignments
 * 3. Generating Secret Santa assignments
 * 4. Writing output CSV file
 */

require 'vendor/autoload.php';

use App\Service\CsvReader;
use App\Service\CsvWriter;
use App\Service\SecretSantaAssigner;

try {

    /**
     * Initialize CSV Reader Service
     */
    $reader = new CsvReader();

    /**
     * Read employee list
     */
    $employees = $reader->readEmployees(
        'input/employees.csv'
    );

    /**
     * Read previous year assignments
     */
    $previousAssignments = $reader->readPreviousAssignments(
        'input/previous_assignments.csv'
    );

    /**
     * Initialize assignment service
     */
    $assigner = new SecretSantaAssigner();

    /**
     * Generate assignments
     */
    $assignments = $assigner->assign(
        $employees,
        $previousAssignments
    );

    /**
     * Initialize CSV writer service
     */
    $writer = new CsvWriter();

    /**
     * Generate output CSV
     */
    $writer->write(
        'output/secret_santa_result.csv',
        $assignments
    );

    echo "Secret Santa assignments generated successfully.";

} catch (Exception $exception) {

    /**
     * Display application error
     */
    echo "Error: " . $exception->getMessage();
}