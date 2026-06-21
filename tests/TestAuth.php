<?php

namespace App\Tests\Unit\Auth;

use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    /**
     * @test
     */
    public function testLoginSuccess()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->method('prepare')->willReturn($this->createMock(\PDOStatement::class));
        $pdoMock->method('exec')->willReturn(true);
        $pdoMock->method('query')->willReturn($this->createMock(\PDOStatement::class));

        // Mock user data
        $userData = [
            'username' => 'testuser',
            'password' => 'testpassword',
        ];

        // Mock user object
        $userMock = $this->createMock(User::class);
        $userMock->method('getUsername')->willReturn($userData['username']);
        $userMock->method('getPassword')->willReturn($userData['password']);

        // Set mock database connection and user object
        $this->auth->setPdo($pdoMock);
        $this->auth->setUser($userMock);

        // Call login method
        $result = $this->auth->login($userData['username'], $userData['password']);

        // Assert login result
        $this->assertTrue($result);
    }

    /**
     * @test
     */
    public function testRegisterSuccess()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->method('prepare')->willReturn($this->createMock(\PDOStatement::class));
        $pdoMock->method('exec')->willReturn(true);
        $pdoMock->method('query')->willReturn($this->createMock(\PDOStatement::class));

        // Mock user data
        $userData = [
            'username' => 'testuser',
            'password' => 'testpassword',
        ];

        // Mock user object
        $userMock = $this->createMock(User::class);
        $userMock->method('getUsername')->willReturn($userData['username']);
        $userMock->method('getPassword')->willReturn($userData['password']);

        // Set mock database connection and user object
        $this->auth->setPdo($pdoMock);
        $this->auth->setUser($userMock);

        // Call register method
        $result = $this->auth->register($userData['username'], $userData['password']);

        // Assert registration result
        $this->assertTrue($result);
    }

    /**
     * @test
     */
    public function testLoginFailure()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->method('prepare')->willReturn($this->createMock(\PDOStatement::class));
        $pdoMock->method('exec')->willReturn(true);
        $pdoMock->method('query')->willReturn($this->createMock(\PDOStatement::class));

        // Mock user data
        $userData = [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ];

        // Mock user object
        $userMock = $this->createMock(User::class);
        $userMock->method('getUsername')->willReturn($userData['username']);
        $userMock->method('getPassword')->willReturn($userData['password']);

        // Set mock database connection and user object
        $this->auth->setPdo($pdoMock);
        $this->auth->setUser($userMock);

        // Call login method
        $result = $this->auth->login($userData['username'], $userData['password']);

        // Assert login result
        $this->assertFalse($result);
    }

    /**
     * @test
     */
    public function testRegisterFailure()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->method('prepare')->willReturn($this->createMock(\PDOStatement::class));
        $pdoMock->method('exec')->willReturn(false);
        $pdoMock->method('query')->willReturn($this->createMock(\PDOStatement::class));

        // Mock user data
        $userData = [
            'username' => 'testuser',
            'password' => 'testpassword',
        ];

        // Mock user object
        $userMock = $this->createMock(User::class);
        $userMock->method('getUsername')->willReturn($userData['username']);
        $userMock->method('getPassword')->willReturn($userData['password']);

        // Set mock database connection and user object
        $this->auth->setPdo($pdoMock);
        $this->auth->setUser($userMock);

        // Call register method
        $result = $this->auth->register($userData['username'], $userData['password']);

        // Assert registration result
        $this->assertFalse($result);
    }
}


This test file includes four test methods:

1. `testLoginSuccess`: Tests successful login with valid credentials.
2. `testRegisterSuccess`: Tests successful registration with valid credentials.
3. `testLoginFailure`: Tests failed login with invalid credentials.
4. `testRegisterFailure`: Tests failed registration with invalid credentials.

Each test method uses PHPUnit's mocking capabilities to create mock objects for the database connection and user object. The test methods then call the login and register methods on the `Auth` object, asserting the expected results.