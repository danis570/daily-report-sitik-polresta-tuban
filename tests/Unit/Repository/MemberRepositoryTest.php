<?php

namespace Danish\SiTikAttendanceGenerator\Tests\Unit\Repository;

use Danish\SiTikAttendanceGenerator\Domain\Member;
use Danish\SiTikAttendanceGenerator\Repository\MemberRepository;
use PDO;
use PHPUnit\Framework\TestCase;

class MemberRepositoryTest extends TestCase
{
    private PDO $pdo;
    private MemberRepository $repository;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');

        $this->pdo->exec("
            CREATE TABLE members (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name VARCHAR(255) NOT NULL,
                nrp VARCHAR(50),
                rank VARCHAR(50),
                position VARCHAR(100),
                priority INTEGER NOT NULL DEFAULT 0
            )
        ");

        $this->pdo->exec("
            INSERT INTO members (
                name, nrp, rank, position, priority
            ) VALUES (
                'Ahmad Danish',
                '123456',
                'BRIPTU',
                'BA SI TIK',
                1
            )
        ");

        $this->repository = new MemberRepository($this->pdo);
    }

    public function testGetByIdReturnsMemberWhenFound(): void
    {
        $member = $this->repository->getById(1);

        $this->assertInstanceOf(Member::class, $member);
        $this->assertSame(1, $member->id);
        $this->assertSame('Ahmad Danish', $member->name);
        $this->assertSame('123456', $member->nrp);
        $this->assertSame('BRIPTU', $member->rank);
        $this->assertSame('BA SI TIK', $member->position);
        $this->assertSame(1, $member->priority);
    }
}
