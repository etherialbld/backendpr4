<?php

class MysqlSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface {
    private mysqli $mysqli;
    private ?string $lock = null;

    public function __construct(mysqli $mysqli) {
        $this->mysqli = $mysqli;
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        if ($this->lock !== null) {
            $stmt = $this->mysqli->prepare("SELECT RELEASE_LOCK(?)");
            $stmt->bind_param("s", $this->lock);
            $stmt->execute();
            $this->lock = null;
        }
        return true;
    }

    public function read(string $id): string|false {
        // Запросы с одним ID должны менять данные сессии по очереди.
        $lock = hash('sha256', 'backendpr4-session-' . $id);
        $stmt = $this->mysqli->prepare("SELECT GET_LOCK(?, 10)");
        $stmt->bind_param("s", $lock);
        $stmt->execute();
        if ((int)$stmt->get_result()->fetch_row()[0] !== 1) {
            return false;
        }
        $this->lock = $lock;

        $lifetime = (int)ini_get('session.gc_maxlifetime');
        $stmt = $this->mysqli->prepare("
            SELECT data FROM sessions
            WHERE id = ? AND last_activity >= UNIX_TIMESTAMP() - ?
        ");
        $stmt->bind_param("si", $id, $lifetime);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['data'] ?? '';
    }

    public function write(string $id, string $data): bool {
        $stmt = $this->mysqli->prepare("
            INSERT INTO sessions (id, data, last_activity) VALUES (?, ?, UNIX_TIMESTAMP())
            ON DUPLICATE KEY UPDATE data = ?, last_activity = UNIX_TIMESTAMP()
        ");
        $stmt->bind_param("sss", $id, $data, $data);
        return $stmt->execute();
    }

    public function destroy(string $id): bool {
        $stmt = $this->mysqli->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }

    public function gc(int $max_lifetime): int|false {
        $stmt = $this->mysqli->prepare("
            DELETE FROM sessions WHERE last_activity < UNIX_TIMESTAMP() - ?
        ");
        $stmt->bind_param("i", $max_lifetime);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function validateId(string $id): bool {
        $lifetime = (int)ini_get('session.gc_maxlifetime');
        $stmt = $this->mysqli->prepare("
            SELECT 1 FROM sessions WHERE id = ? AND last_activity >= UNIX_TIMESTAMP() - ?
        ");
        $stmt->bind_param("si", $id, $lifetime);
        $stmt->execute();
        return $stmt->get_result()->fetch_row() !== null;
    }

    public function updateTimestamp(string $id, string $data): bool {
        return $this->write($id, $data);
    }
}
