<?php

declare(strict_types= 1);

namespace TaskFlow;

class Task implements \JsonSerializable {
    protected $title;
    protected $is_completed = false;

    public function __construct(?string $title) {
        if ($title === null || empty(trim($title))) {
            throw new \InvalidArgumentException("Le titre ne peut pas être vide.");
        }
        if (mb_strlen($title) < 5) {
            throw new \InvalidArgumentException("Le titre doit avoir au moins 5 caractères.");
        }
        if (mb_strlen($title) > 255) {
            throw new \InvalidArgumentException("Le titre ne peut pas dépasser 255 caractères.");
        }
        $this->title = $title;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'title' => $this->title,
            'is_completed' => $this->is_completed
        ];
    }

    public function getTitle(): string {
        return $this->title;
    }
    public function isCompleted(): bool {
        return $this->is_completed;
    }
    public function complete(): void{
        $this->is_completed = true;
        
    }

}