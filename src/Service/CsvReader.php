<?php

namespace App\Service;

use App\Entity\Employee;

/**
 * Class CsvReader
 *
 * Responsible for reading employee and previous assignment
 * data from CSV files.
 */
class CsvReader
{
    /**
     * Read employee details from CSV file.
     *
     * Expected CSV Format:
     * Employee_Name,Employee_EmailID
     *
     * @param string $filePath CSV file path
     *
     * @return Employee[]
     *
     * @throws \Exception
     */
    public function readEmployees(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Employee CSV file not found.");
        }

        $employees = [];

        if (($handle = fopen($filePath, 'r')) !== false) {

            // Skip CSV header row
            fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {

                // Skip invalid rows
                if (count($data) < 2) {
                    continue;
                }

                $employees[] = new Employee(
                    $data[0],
                    $data[1]
                );
            }

            fclose($handle);
        }

        return $employees;
    }

    /**
     * Read previous year Secret Santa assignments.
     *
     * Expected CSV Format:
     * Employee_Name,Employee_EmailID,
     * Secret_Child_Name,Secret_Child_EmailID
     *
     * @param string $filePath CSV file path
     *
     * @return array
     *
     * @throws \Exception
     */
    public function readPreviousAssignments(string $filePath): array
    {
        // Return empty if previous assignment file not available
        if (!file_exists($filePath)) {
            return [];
        }

        $assignments = [];

        if (($handle = fopen($filePath, 'r')) !== false) {

            // Skip CSV header row
            fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {

                if (count($data) < 4) {
                    continue;
                }

                /**
                 * Store:
                 * Employee Email => Secret Child Email
                 */
                $assignments[$data[1]] = $data[3];
            }

            fclose($handle);
        }

        return $assignments;
    }
}