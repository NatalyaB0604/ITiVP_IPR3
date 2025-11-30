<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use App\EmailValidator;

final class EmailValidatorTest extends TestCase
{
    private EmailValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new EmailValidator();
    }

    public static function validEmailProvider(): array
    {
        return [
            'simple' => ['user@example.com'],
            'with-plus' => ['user+tag@example.com'],
            'with-dash' => ['first-last@example-domain.com'],
            'subdomain' => ['user@mail.example.co.uk'],
            'short' => ['a@b.co'],
        ];
    }

    #[DataProvider('validEmailProvider')]
    public function testValidEmails(string $email): void
    {
        $this->assertTrue($this->validator->validate($email));
    }

    public static function invalidEmailProvider(): array
    {
        return [
            'empty' => [''],
            'no-at' => ['userexample.com'],
            'double-at' => ['user@@example.com'],
            'leading-dot-local' => ['.user@example.com'],
            'trailing-dot-local' => ['user.@example.com'],
            'consecutive-dots-local' => ['user..name@example.com'],
            'consecutive-dots-domain' => ['user@example..com'],
            'leading-dot-domain' => ['user@.example.com'],
            'trailing-dot-domain' => ['user@example.com.'],
            'local-too-long' => [str_repeat('a', 65) . '@example.com'],
            'domain-label-too-long' => ['user@' . str_repeat('a', 64) . '.com'],
            'total-too-long' => [str_repeat('a', 200) . '@' . str_repeat('b', 60) . '.com'],
            'space-in-email' => ['user name@example.com'],
            'invalid-chars' => ['user<>@example.com'],
        ];
    }

    #[DataProvider('invalidEmailProvider')]
    public function testInvalidEmails(string $email): void
    {
        $this->assertFalse($this->validator->validate($email));
    }

    public function testTrimming(): void
    {
        $this->assertTrue($this->validator->validate("  user@example.com  "));
    }
}
