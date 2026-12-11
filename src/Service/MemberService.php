<?php

namespace Danish\SiTikAttendanceGenerator\Service;

use Danish\SiTikAttendanceGenerator\Repository\MemberRepository;
use InvalidArgumentException;

class MemberService
{
    private MemberRepository $memberRepository;

    public function __construct(MemberRepository $memberRepository)
    {
        $this->memberRepository = $memberRepository;
    }

    public function getAll(): array
    {
        return $this->memberRepository->getAll();
    }

    public function updateAll(array $members): void
    {
        if (empty($members)) {
            throw new InvalidArgumentException(
                'Minimal harus ada satu anggota.'
            );
        }

        $validatedMembers = [];

        foreach ($members as $member) {
            if (!is_array($member)) {
                throw new InvalidArgumentException(
                    'Format data anggota tidak valid.'
                );
            }

            // Validasi ID
            $id = $member['id'] ?? null;

            // ID kosong berarti anggota baru
            if ($id === '') {
                $id = null;
            }

            if ($id !== null) {
                $id = filter_var($id, FILTER_VALIDATE_INT);

                if ($id === false || $id <= 0) {
                    throw new InvalidArgumentException(
                        'ID anggota tidak valid.'
                    );
                }
            }

            // Validasi data anggota
            $name = $this->validateString($member, 'name');
            $nrp = $this->validateString($member, 'nrp');
            $rank = $this->validateString($member, 'rank');
            $position = $this->validateString($member, 'position');

            // Validasi prioritas
            $priority = filter_var(
                $member['priority'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($priority === false || $priority < 1) {
                throw new InvalidArgumentException(
                    'Prioritas anggota harus berupa angka minimal 1.'
                );
            }

            $validatedMembers[] = [
                'id' => $id,
                'name' => $name,
                'nrp' => $nrp,
                'rank' => $rank,
                'position' => $position,
                'priority' => $priority
            ];
        }

        $this->memberRepository->updateAll($validatedMembers);
    }

    private function validateString(
        array $member,
        string $field
    ): string {
        $value = $member[$field] ?? null;

        if (!is_string($value)) {
            throw new InvalidArgumentException(
                "Field {$field} tidak valid."
            );
        }

        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException(
                "Field {$field} wajib diisi."
            );
        }

        return $value;
    }
}
