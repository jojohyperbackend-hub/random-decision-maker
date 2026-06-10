<?php

require_once __DIR__ . '/../db/connection.php';

class DecisionModel {

    private PDO $pdo;

    private array $flavorTexts = [
        "The fates have aligned... your destiny is sealed.",
        "The dice have spoken. There is no turning back now.",
        "By the ancient forces, your path has been chosen.",
        "The stars have whispered their verdict into the void.",
        "Fortune smiles upon the bold. Your choice is made.",
        "The wheel of fate has turned. Accept your destiny.",
        "Lo! The oracle has declared your fate this day.",
        "The runes have been cast. The decision is final.",
        "A critical roll! The universe has made its choice.",
        "Even the gods must bow to the roll of the dice.",
        "The prophecy is fulfilled. Your path lies ahead.",
        "From chaos, order. The dice have brought clarity.",
        "The cosmos trembles as your fate is revealed.",
        "What was uncertain is now written in the stars.",
        "The veil between worlds lifts — your answer emerges.",
    ];

    public function __construct() {
        $this->pdo = getConnection();
    }

    // ── Roll ─────────────────────────────────────────────────────────────────

    public function roll(array $options, string $diceType, string $deckName = 'one-time'): array {
        $rollValue    = $this->rollDice($diceType);
        $chosenOption = $options[array_rand($options)];
        $flavorText   = $this->getRandomFlavorText();

        $stmt = $this->pdo->prepare("
            INSERT INTO decisions (deck_name, options, chosen_option, dice_type, roll_value, flavor_text)
            VALUES (:deck_name, :options, :chosen_option, :dice_type, :roll_value, :flavor_text)
        ");

        $stmt->execute([
            ':deck_name'     => $deckName,
            ':options'       => json_encode($options),
            ':chosen_option' => $chosenOption,
            ':dice_type'     => $diceType,
            ':roll_value'    => $rollValue,
            ':flavor_text'   => $flavorText,
        ]);

        return [
            'id'            => (int) $this->pdo->lastInsertId(),
            'chosen_option' => $chosenOption,
            'dice_type'     => $diceType,
            'roll_value'    => $rollValue,
            'flavor_text'   => $flavorText,
            'deck_name'     => $deckName,
        ];
    }

    // ── Deck ─────────────────────────────────────────────────────────────────

    public function saveDeck(string $deckName, array $options): array {
        // Cek apakah deck_name sudah ada
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM decisions WHERE deck_name = :deck_name
        ");
        $stmt->execute([':deck_name' => $deckName]);

        if ((int) $stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => "Deck '{$deckName}' sudah ada."];
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO decisions (deck_name, options, chosen_option, dice_type, roll_value, flavor_text)
            VALUES (:deck_name, :options, '', 'd20', 0, '')
        ");

        $stmt->execute([
            ':deck_name' => $deckName,
            ':options'   => json_encode($options),
        ]);

        return ['success' => true, 'message' => "Deck '{$deckName}' berhasil disimpan."];
    }

    public function loadDeck(string $deckName): array|false {
        $stmt = $this->pdo->prepare("
            SELECT options FROM decisions
            WHERE deck_name = :deck_name
            ORDER BY created_at ASC
            LIMIT 1
        ");
        $stmt->execute([':deck_name' => $deckName]);

        $row = $stmt->fetch();
        if (!$row) return false;

        return json_decode($row['options'], true) ?? [];
    }

    public function deleteDeck(string $deckName): int {
        $stmt = $this->pdo->prepare("
            DELETE FROM decisions WHERE deck_name = :deck_name
        ");
        $stmt->execute([':deck_name' => $deckName]);

        return $stmt->rowCount();
    }

    public function getAllDeckNames(): array {
        $stmt = $this->pdo->query("
            SELECT DISTINCT deck_name
            FROM decisions
            WHERE deck_name != 'one-time'
            ORDER BY deck_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    // ── History ───────────────────────────────────────────────────────────────

    public function getHistory(?string $deckName = null, int $limit = 10): array {
        // Hanya ambil record yang punya hasil roll (bukan record simpan deck kosong)
        if ($deckName) {
            $stmt = $this->pdo->prepare("
                SELECT id, deck_name, chosen_option, dice_type, roll_value, flavor_text, created_at
                FROM decisions
                WHERE deck_name = :deck_name
                  AND chosen_option != ''
                ORDER BY created_at DESC
                LIMIT :limit
            ");
            $stmt->bindValue(':deck_name', $deckName, PDO::PARAM_STR);
        } else {
            $stmt = $this->pdo->prepare("
                SELECT id, deck_name, chosen_option, dice_type, roll_value, flavor_text, created_at
                FROM decisions
                WHERE chosen_option != ''
                ORDER BY created_at DESC
                LIMIT :limit
            ");
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function rollDice(string $diceType): int {
        return match($diceType) {
            'd6'   => random_int(1, 6),
            'd100' => random_int(1, 100),
            default => random_int(1, 20), // d20
        };
    }

    private function getRandomFlavorText(): string {
        return $this->flavorTexts[array_rand($this->flavorTexts)];
    }
}