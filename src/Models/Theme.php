<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database {
    private int $id;
    private string $name;

    public function getId(): int {
        return $this->id;
    }

    public function getNomTheme(): string {
        return $this->name;
    }

    public function setNomTheme(string $name): void {
        if ($name === "") throw new Exception("Le nom du thème ne peut pas être vide");
        if (strlen($name) > 30) throw new Exception("Le nom du thème ne peut pas dépasser 30 caractères");

        $this->name = $name;
    }

    public function getById(int $id): Theme {
        $query = $this->db->prepare("SELECT * FROM theme WHERE id_theme = :id_theme");
        $query->bindValue(':id_theme', $id, PDO::PARAM_INT);

        if (!$query->execute()) {
            throw new Exception("Erreur lors de la récupération du thème");
        }

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if (!$data) throw new Exception("Thème non trouvé");

        return $this->createFromData($data);
    }

    public function getAll(): array {
        $query = $this->db->prepare("SELECT * FROM theme");
        if (!$query->execute()) throw new Exception("Erreur lors de la récupération des thèmes");

        $themes = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $themes[] = $this->createFromData($row);
        }

        return $themes;
    }

    private function createFromData(array $data): Theme {
        $theme = new Theme();
        $theme->id = (int) $data['id_theme'];
        $theme->name = (string) $data['nom_theme'];

        return $theme;
    }

    public function create(): bool {
        $query = $this->db->prepare("INSERT INTO theme (id_theme, nom_theme) VALUES (:id_theme, :nom_theme)");
        $query->bindValue(':id_theme', $this->id, PDO::PARAM_INT);
        $query->bindValue(':nom_theme', $this->name, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de la création du thème");
    }

    public function update(): bool {
        $query = $this->db->prepare("UPDATE theme SET nom_theme = :nom_theme WHERE id_theme = :id_theme");
        $query->bindValue(':id_theme', $this->id, PDO::PARAM_INT);
        $query->bindValue(':nom_theme', $this->name, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de la mise à jour du thème");
    }

    public function delete(): bool {
        $query = $this->db->prepare("DELETE FROM theme WHERE id_theme = :id_theme");
        $query->bindValue(':id_theme', $this->id, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de la suppression du thème");
    }
}
