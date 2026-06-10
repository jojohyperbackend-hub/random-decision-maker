<?php

require_once __DIR__ . '/../models/DecisionModel.php';

class DecisionController {

    private DecisionModel $model;

    public function __construct() {
        $this->model = new DecisionModel();
    }

    // ── Pages ─────────────────────────────────────────────────────────────────

    public function index(): void {
        $deckNames = $this->model->getAllDeckNames();
        $history   = $this->model->getHistory(null, 10);

        require_once __DIR__ . '/../views/index.view.php';
    }

    // ── API Actions ───────────────────────────────────────────────────────────

    public function roll(): void {
        $this->setJsonHeader();

        $body = $this->getJsonBody();

        $options   = $body['options']   ?? [];
        $diceType  = $body['dice_type'] ?? 'd20';
        $deckName  = $body['deck_name'] ?? 'one-time';

        // Validasi
        if (!is_array($options) || count($options) < 2) {
            $this->jsonError('Minimal 2 opsi diperlukan untuk roll.', 422);
            return;
        }

        if (count($options) > 10) {
            $this->jsonError('Maksimal 10 opsi per roll.', 422);
            return;
        }

        $options = array_values(array_filter(array_map('trim', $options)));

        if (!in_array($diceType, ['d6', 'd20', 'd100'])) {
            $diceType = 'd20';
        }

        $result = $this->model->roll($options, $diceType, $deckName);

        $this->jsonSuccess($result);
    }

    public function saveDeck(): void {
        $this->setJsonHeader();

        $body = $this->getJsonBody();

        $deckName = trim($body['deck_name'] ?? '');
        $options  = $body['options'] ?? [];

        if ($deckName === '' || $deckName === 'one-time') {
            $this->jsonError('Nama deck tidak valid.', 422);
            return;
        }

        if (!is_array($options) || count($options) < 2) {
            $this->jsonError('Minimal 2 opsi diperlukan untuk menyimpan deck.', 422);
            return;
        }

        if (count($options) > 10) {
            $this->jsonError('Maksimal 10 opsi per deck.', 422);
            return;
        }

        $options = array_values(array_filter(array_map('trim', $options)));

        $result = $this->model->saveDeck($deckName, $options);

        if (!$result['success']) {
            $this->jsonError($result['message'], 409);
            return;
        }

        $this->jsonSuccess(['message' => $result['message']]);
    }

    public function loadDeck(): void {
        $this->setJsonHeader();

        $deckName = trim($_GET['deck_name'] ?? '');

        if ($deckName === '') {
            $this->jsonError('Nama deck tidak boleh kosong.', 422);
            return;
        }

        $options = $this->model->loadDeck($deckName);

        if ($options === false) {
            $this->jsonError("Deck '{$deckName}' tidak ditemukan.", 404);
            return;
        }

        $this->jsonSuccess([
            'deck_name' => $deckName,
            'options'   => $options,
        ]);
    }

    public function history(): void {
        $this->setJsonHeader();

        $deckName = trim($_GET['deck_name'] ?? '');
        $deckName = $deckName !== '' ? $deckName : null;

        $history = $this->model->getHistory($deckName, 10);

        $this->jsonSuccess([
            'history'   => $history,
            'deck_name' => $deckName ?? 'all',
        ]);
    }

    public function deleteDeck(): void {
        $this->setJsonHeader();

        $body     = $this->getJsonBody();
        $deckName = trim($body['deck_name'] ?? '');

        if ($deckName === '' || $deckName === 'one-time') {
            $this->jsonError('Nama deck tidak valid.', 422);
            return;
        }

        $deleted = $this->model->deleteDeck($deckName);

        if ($deleted === 0) {
            $this->jsonError("Deck '{$deckName}' tidak ditemukan.", 404);
            return;
        }

        $this->jsonSuccess([
            'message'      => "Deck '{$deckName}' berhasil dihapus.",
            'deleted_rows' => $deleted,
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function setJsonHeader(): void {
        header('Content-Type: application/json; charset=utf-8');
    }

    private function getJsonBody(): array {
        $raw = file_get_contents('php://input');
        if (empty($raw)) {
            // fallback: coba dari $_POST kalau php://input kosong
            return $_POST ?: [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function jsonSuccess(array $data): void {
        echo json_encode(['success' => true, 'data' => $data]);
    }

    private function jsonError(string $message, int $code = 400): void {
        http_response_code($code);
        echo json_encode(['success' => false, 'message' => $message]);
    }
}