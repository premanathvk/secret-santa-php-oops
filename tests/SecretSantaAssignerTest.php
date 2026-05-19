<?php

use PHPUnit\Framework\TestCase;
use App\Service\SecretSantaAssigner;
use App\Entity\Employee;

class SecretSantaAssignerTest extends TestCase
{
    public function testEmployeeCannotAssignSelf()
    {
        $employees = [
            new Employee('John', 'john@test.com'),
            new Employee('Jane', 'jane@test.com')
        ];

        $assigner = new SecretSantaAssigner();

        $assignments = $assigner->assign($employees);

        foreach ($assignments as $assignment) {

            $this->assertNotEquals(
                $assignment['employee']->getEmail(),
                $assignment['secretChild']->getEmail()
            );
        }
    }
}