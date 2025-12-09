<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/StringFormatter.php';

class StringFormatterTest extends TestCase
{
    private StringFormatter $formatter;
    private static int $counter = 0;

    private function out(string $line): void
    {
        fwrite(STDOUT, $line . PHP_EOL);
    }

    private function next(string $title): void
    {
        self::$counter++;
        $this->out('Тест ' . self::$counter . ': ' . $title);
    }

    protected function setUp(): void
    {
        $this->formatter = new StringFormatter();
        $this->out('setUp() выполнен');
    }
    
    protected function tearDown(): void
    {
        $this->out('tearDown() выполнен — очистка завершена');
    }

    public function testReverseStringBasic(): void
    {
        $this->next('Разворот строки — базовый случай');
        $result = $this->formatter->reverseString('Hello');
        $this->out('Исходная строка: Hello');
        $this->out('Результат: ' . $result);
        $this->assertEquals('olleH', $result);
        $this->assertNotEquals('Hello', $result);
        $this->assertIsString($result);
    }

    public function testReverseStringWithSpaces(): void
    {
        $this->next('Разворот строки — с пробелами');
        $result = $this->formatter->reverseString('Hello World');
        $this->out('Исходная строка: Hello World');
        $this->out('Результат: ' . $result);
        $this->assertEquals('dlroW olleH', $result);
        $this->assertStringContainsString(' ', $result);
        $this->assertNotEquals('Hello World', $result);
    }

    public function testReverseStringEmpty(): void
    {
        $this->next('Разворот строки — пустая строка');
        $result = $this->formatter->reverseString('');
        $this->out('Исходная строка:');
        $this->out('Результат: ' . $result);
        $this->assertEquals('', $result);
        $this->assertIsString($result);
    }

    public function testReverseStringArrayContainsAndCount(): void
    {
        $this->next('Разворот — массив символов и количество');
        $result = $this->formatter->reverseString('Hello');
        $arr = str_split($result);
        $this->out('Результат: ' . $result);
        $this->assertContains('o', $arr);
        $this->assertCount(5, $arr);
    }

    public function testReverseStringNotEqualsOriginal(): void
    {
        $this->next('Разворот — не равен исходной');
        $result = $this->formatter->reverseString('Hello');
        $this->assertNotEquals('Hello', $result);
    }

    public function testIsPalindromeTrueSimple(): void
    {
        $this->next('Палиндром — простой');
        $result = $this->formatter->isPalindrome('racecar');
        $this->out('Строка: racecar');
        $this->out('Результат: ' . ($result ? 'да' : 'нет'));
        $this->assertTrue($result);
        $this->assertIsBool($result);
    }

    public function testIsPalindromeTrueWithSpaces(): void
    {
        $this->next('Палиндром — с пробелами');
        $result = $this->formatter->isPalindrome('race car');
        $this->out('Строка: race car');
        $this->out('Результат: ' . ($result ? 'да' : 'нет'));
        $this->assertTrue($result);
        $this->assertIsBool($result);
    }

    public function testIsPalindromeFalse(): void
    {
        $this->next('Палиндром — отрицательный случай');
        $result = $this->formatter->isPalindrome('hello');
        $this->out('Строка: hello');
        $this->out('Результат: ' . ($result ? 'да' : 'нет'));
        $this->assertFalse($result);
        $this->assertIsBool($result);
    }

    public function testIsPalindromeComplex(): void
    {
        $this->next('Палиндром — комплексный кейс');
        $result = $this->formatter->isPalindrome('A man a plan a canal Panama');
        $this->out('Строка: A man a plan a canal Panama');
        $this->out('Результат: ' . ($result ? 'да' : 'нет'));
        $this->assertTrue($result);
        $this->assertIsBool($result);
    }

    // Тесты для truncate
    public function testTruncateNoTruncation(): void
    {
        $this->next('Усечение — без усечения (длина больше строки)');
        $input = 'Short';
        $result = $this->formatter->truncate($input, 10);
        $this->out('Строка: ' . $input);
        $this->out('Длина: 10');
        $this->out('Результат: ' . $result);
        $this->assertEquals('Short', $result);
        $this->assertSame($input, $result);
        $this->assertEquals(strlen($input), strlen($result));
        $this->assertIsString($result);
    }

    public function testTruncateWithEllipsis(): void
    {
        $this->next('Усечение — с троеточием');
        $input = 'Hello World';
        $result = $this->formatter->truncate($input, 8);
        $this->out('Строка: ' . $input);
        $this->out('Длина: 8');
        $this->out('Результат: ' . $result);
        $this->assertEquals('Hello...', $result);
        $this->assertNotEquals($input, $result);
        $this->assertEquals(8, strlen($result));
        $this->assertStringEndsWith('...', $result);
    }

    public function testTruncateExactLength(): void
    {
        $this->next('Усечение — точная длина');
        $input = 'Exactly';
        $result = $this->formatter->truncate($input, 7);
        $this->out('Строка: ' . $input);
        $this->out('Длина: 7');
        $this->out('Результат: ' . $result);
        $this->assertEquals('Exactly', $result);
        $this->assertSame($input, $result);
        $this->assertEquals(7, strlen($result));
    }

    public function testTruncateVeryShort(): void
    {
        $this->next('Усечение — очень короткая длина');
        $input = 'Abcdef';
        $result = $this->formatter->truncate($input, 4);
        $this->out('Строка: ' . $input);
        $this->out('Длина: 4');
        $this->out('Результат: ' . $result);
        $this->assertEquals('A...', $result);
        $this->assertNotEquals($input, $result);
        $this->assertEquals(4, strlen($result));
        $this->assertStringEndsWith('...', $result);
    }

    

    public function testTruncateThrowsException(): void
    {
        $this->next('Исключение — длина 0');
        $this->out('Ожидаем InvalidArgumentException');
        $this->expectException(InvalidArgumentException::class);
        $this->formatter->truncate('Test', 0);
    }

    public function testTruncateThrowsExceptionNegative(): void
    {
        $this->next('Исключение — отрицательная длина');
        $this->out('Ожидаем InvalidArgumentException');
        $this->expectException(InvalidArgumentException::class);
        $this->formatter->truncate('Test', -5);
    }
}
