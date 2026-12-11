<?php

namespace Danish\SiTikAttendanceGenerator\Repository;

use Danish\SiTikAttendanceGenerator\Domain\Member;
use PDO;

class MemberRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM members
            ORDER BY priority ASC, id ASC
        ");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];

        foreach ($rows as $row) {
            $results[] = $this->mapToDomain($row);
        }

        return $results;
    }


    public function updateAll(array $members): void
    {
        try {
            $this->pdo->beginTransaction();

            // Ambil seluruh ID anggota yang saat ini tersimpan.
            $stmt = $this->pdo->query("SELECT id FROM members");
            $existingIds = array_map(
                'intval',
                $stmt->fetchAll(PDO::FETCH_COLUMN)
            );

            $existingIdMap = array_fill_keys($existingIds, true);
            $submittedIds = [];

            $insertStmt = $this->pdo->prepare("
            INSERT INTO members (
                name,
                nrp,
                rank,
                position,
                priority
            ) VALUES (?, ?, ?, ?, ?)
        ");

            $updateStmt = $this->pdo->prepare("
            UPDATE members
            SET
                name = ?,
                nrp = ?,
                rank = ?,
                position = ?,
                priority = ?
            WHERE id = ?
        ");

            foreach ($members as $member) {
                $id = $member['id'];

                if ($id === null) {
                    $insertStmt->execute([
                        $member['name'],
                        $member['nrp'],
                        $member['rank'],
                        $member['position'],
                        $member['priority']
                    ]);

                    continue;
                }

                $id = (int) $id;

                // Pastikan ID memang milik anggota yang tersimpan.
                if (!isset($existingIdMap[$id])) {
                    throw new \RuntimeException(
                        "Anggota dengan ID {$id} tidak ditemukan."
                    );
                }

                // Cegah satu anggota dikirim lebih dari sekali.
                if (isset($submittedIds[$id])) {
                    throw new \RuntimeException(
                        "ID anggota {$id} dikirim lebih dari sekali."
                    );
                }

                $submittedIds[$id] = true;

                $updateStmt->execute([
                    $member['name'],
                    $member['nrp'],
                    $member['rank'],
                    $member['position'],
                    $member['priority'],
                    $id
                ]);
            }

            // Hapus anggota yang tidak lagi dikirim oleh form.
            $deleteStmt = $this->pdo->prepare(
                "DELETE FROM members WHERE id = ?"
            );

            foreach ($existingIds as $id) {
                if (!isset($submittedIds[$id])) {
                    $deleteStmt->execute([$id]);
                }
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }


    public function getById(int $id): ?Member
    {
        $stmt = $this->pdo->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->mapToDomain($row);
    }

    private function mapToDomain(array $row): Member
    {
        $member = new Member();

        $member->id = (int) $row['id'];
        $member->name = $row['name'];
        $member->nrp = $row['nrp'];
        $member->rank = $row['rank'];
        $member->position = $row['position'];
        $member->priority = (int) $row['priority'];

        return $member;
    }
}
