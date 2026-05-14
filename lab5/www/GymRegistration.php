<?php

class GymRegistration
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function add(
        string $name,
        string $birthDate,
        string $tariff,
        bool $personalTrainer,
        string $visitTime
    ): bool {
        $sql = "INSERT INTO gym_registrations (name, birth_date, tariff, personal_trainer, visit_time)
                VALUES (:name, :birth_date, :tariff, :personal_trainer, :visit_time)";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute([
            'name' => $name,
            'birth_date' => $birthDate,
            'tariff' => $tariff,
            'personal_trainer' => $personalTrainer ? 1 : 0,
            'visit_time' => $visitTime,
        ]);
    }

    public function getAll(): array
    {
        $statement = $this->pdo->query("SELECT * FROM gym_registrations ORDER BY created_at DESC, id DESC");

        return $statement->fetchAll();
    }

    public function getAdults(): array
    {
        $sql = "SELECT *
                FROM gym_registrations
                WHERE TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) > :age
                ORDER BY created_at DESC, id DESC";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['age' => 18]);

        return $statement->fetchAll();
    }

    public function countAll(): int
    {
        $statement = $this->pdo->query("SELECT COUNT(*) FROM gym_registrations");

        return (int) $statement->fetchColumn();
    }

    public function update(
        int $id,
        string $name,
        string $birthDate,
        string $tariff,
        bool $personalTrainer,
        string $visitTime
    ): bool {
        $sql = "UPDATE gym_registrations
                SET name = :name,
                    birth_date = :birth_date,
                    tariff = :tariff,
                    personal_trainer = :personal_trainer,
                    visit_time = :visit_time
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute([
            'id' => $id,
            'name' => $name,
            'birth_date' => $birthDate,
            'tariff' => $tariff,
            'personal_trainer' => $personalTrainer ? 1 : 0,
            'visit_time' => $visitTime,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare("DELETE FROM gym_registrations WHERE id = :id");

        return $statement->execute(['id' => $id]);
    }
}
