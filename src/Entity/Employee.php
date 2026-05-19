<?php

namespace App\Entity;

/**
 * Class Employee
 *
 * Represents an employee participating in the Secret Santa game.
 * This class is used as a data model/entity object.
 */
class Employee
{
    /**
     * Employee full name
     *
     * @var string
     */
    private string $name;

    /**
     * Employee email address
     *
     * @var string
     */
    private string $email;

    /**
     * Employee constructor.
     *
     * Initializes employee object with name and email.
     *
     * @param string $name  Employee name
     * @param string $email Employee email address
     */
    public function __construct(string $name, string $email)
    {
        $this->name = trim($name);
        $this->email = trim($email);
    }

    /**
     * Get employee name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Get employee email.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
}