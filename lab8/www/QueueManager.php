<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;
use JsonException;
use RuntimeException;

class QueueManager
{
    private mixed $publisher;

    private mixed $clock;

    public function __construct(?callable $publisher = null, ?callable $clock = null)
    {
        $this->publisher = $publisher;
        $this->clock = $clock;
    }

    /**
     * @return array{name: string, request_type: string, comment: string, created_at: string}
     */
    public function buildMessage(string $name, string $requestType, string $comment): array
    {
        $name = trim($name);
        $requestType = trim($requestType);
        $comment = trim($comment);

        if ($name === '') {
            throw new InvalidArgumentException('Name is required');
        }

        if ($requestType === '') {
            throw new InvalidArgumentException('Request type is required');
        }

        return [
            'name' => $name,
            'request_type' => $requestType,
            'comment' => $comment,
            'created_at' => $this->now()->format(DateTimeInterface::ATOM),
        ];
    }

    /**
     * @param array<string, mixed> $message
     *
     * @throws JsonException
     */
    public function encodeMessage(array $message): string
    {
        return json_encode($message, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @throws JsonException
     */
    public function publishStudentRequest(string $name, string $requestType, string $comment): string
    {
        $json = $this->encodeMessage($this->buildMessage($name, $requestType, $comment));

        if ($this->publisher !== null) {
            ($this->publisher)($json);
        }

        return $json;
    }

    private function now(): DateTimeImmutable
    {
        if ($this->clock === null) {
            return new DateTimeImmutable();
        }

        $value = ($this->clock)();

        if (!$value instanceof DateTimeInterface) {
            throw new RuntimeException('Clock must return DateTimeInterface');
        }

        return DateTimeImmutable::createFromInterface($value);
    }
}
