<?php

declare(strict_types=1);

use App\QueueManager;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class QueueManagerTest extends TestCase
{
    public function testBuildMessageContainsRequiredFields(): void
    {
        $manager = new QueueManager(clock: fn (): DateTimeImmutable => new DateTimeImmutable('2026-05-14 10:30:00'));

        $message = $manager->buildMessage('Ivan', 'registration', 'Need hostel documents');

        $this->assertSame('Ivan', $message['name']);
        $this->assertSame('registration', $message['request_type']);
        $this->assertSame('Need hostel documents', $message['comment']);
        $this->assertSame('2026-05-14T10:30:00+00:00', $message['created_at']);
        $this->assertSame(['name', 'request_type', 'comment', 'created_at'], array_keys($message));
    }

    public function testEncodeMessageReturnsJson(): void
    {
        $manager = new QueueManager(clock: fn (): DateTimeImmutable => new DateTimeImmutable('2026-05-14 10:30:00'));

        $json = $manager->encodeMessage($manager->buildMessage('Ivan', 'transport', 'Bus pass'));

        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        $this->assertJson($json);
        $this->assertSame('Ivan', $decoded['name']);
        $this->assertSame('transport', $decoded['request_type']);
        $this->assertSame('Bus pass', $decoded['comment']);
        $this->assertArrayHasKey('created_at', $decoded);
    }

    public function testPublishStudentRequestUsesInjectedPublisher(): void
    {
        $publishedMessages = [];
        $publisher = static function (string $json) use (&$publishedMessages): void {
            $publishedMessages[] = $json;
        };

        $manager = new QueueManager(
            publisher: $publisher,
            clock: fn (): DateTimeImmutable => new DateTimeImmutable('2026-05-14 10:30:00'),
        );

        $json = $manager->publishStudentRequest('Ivan', 'consultation', 'Course project');

        $this->assertCount(1, $publishedMessages);
        $this->assertJsonStringEqualsJsonString($json, $publishedMessages[0]);
    }
}
