<?php

namespace App\Service;

/**
 * Class CsvWriter
 *
 * Responsible for generating output CSV file.
 */
class CsvWriter
{
    /**
     * Write Secret Santa assignments into CSV file.
     *
     * Output Format:
     * Employee_Name,
     * Employee_EmailID,
     * Secret_Child_Name,
     * Secret_Child_EmailID
     *
     * @param string $filePath
     * @param array  $assignments
     *
     * @return void
     *
     * @throws \Exception
     */
    public function write(
        string $filePath,
        array $assignments
    ): void {

        $handle = fopen($filePath, 'w');

        if (!$handle) {
            throw new \Exception(
                "Unable to create output CSV file."
            );
        }

        /**
         * Write CSV header row
         */
        fputcsv($handle, [
            'Employee_Name',
            'Employee_EmailID',
            'Secret_Child_Name',
            'Secret_Child_EmailID'
        ]);

        /**
         * Write assignment rows
         */
        foreach ($assignments as $assignment) {

            fputcsv($handle, [
                $assignment['employee']->getName(),
                $assignment['employee']->getEmail(),
                $assignment['secretChild']->getName(),
                $assignment['secretChild']->getEmail()
            ]);
        }

        fclose($handle);
    }
}