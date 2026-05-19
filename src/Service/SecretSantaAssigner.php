<?php

namespace App\Service;

/**
 * Class SecretSantaAssigner
 *
 * Handles Secret Santa assignment generation logic.
 */
class SecretSantaAssigner
{
    /**
     * Generate Secret Santa assignments.
     *
     * Rules:
     * 1. Employee cannot select themselves.
     * 2. Employee cannot get same child as previous year.
     * 3. Each employee must have one unique child.
     *
     * @param array $employees
     * @param array $previousAssignments
     *
     * @return array
     *
     * @throws \Exception
     */
    public function assign(
        array $employees,
        array $previousAssignments = []
    ): array {

        $employeesCopy = $employees;

        $maxAttempts = 1000;
        $attempt = 0;

        while ($attempt < $maxAttempts) {

            shuffle($employeesCopy);

            $assignments = [];
            $isValid = true;

            foreach ($employees as $index => $employee) {

                $secretChild = $employeesCopy[$index];

                /**
                 * Validation:
                 * Employee should not assign themselves
                 */
                if (
                    $employee->getEmail() === $secretChild->getEmail()
                ) {
                    $isValid = false;
                    break;
                }

                /**
                 * Validation:
                 * Previous year child should not repeat
                 */
                if (
                    isset($previousAssignments[$employee->getEmail()])
                    && $previousAssignments[$employee->getEmail()]
                    === $secretChild->getEmail()
                ) {
                    $isValid = false;
                    break;
                }

                $assignments[] = [
                    'employee' => $employee,
                    'secretChild' => $secretChild
                ];
            }

            /**
             * Return assignments if valid
             */
            if ($isValid) {
                return $assignments;
            }

            $attempt++;
        }

        throw new \Exception(
            "Unable to generate valid Secret Santa assignments."
        );
    }
}