<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

use Danish\SiTikAttendanceGenerator\App\View;
use Danish\SiTikAttendanceGenerator\Config\Database;
use Danish\SiTikAttendanceGenerator\Repository\MemberRepository;
use Danish\SiTikAttendanceGenerator\Service\MemberService;
use InvalidArgumentException;
use Throwable;

class MemberController
{
    private MemberService $memberService;
    private MemberRepository $memberRepository;

    public function __construct()
    {
        $this->memberRepository = new MemberRepository(
            Database::getConnection()
        );

        $this->memberService = new MemberService(
            $this->memberRepository
        );
    }

    public function memberAll(): void
    {
        $data = $this->memberService->getAll();

        View::render('/member-all', [
            'title' => 'All Member',
            'members' => $data
        ]);
    }

    public function editAll(): void
    {
        $members = $this->memberService->getAll();

        $formMembers = array_map(
            fn($member) => [
                'id' => $member->id,
                'name' => $member->name,
                'nrp' => $member->nrp,
                'rank' => $member->rank,
                'position' => $member->position,
                'priority' => $member->priority
            ],
            $members
        );

        View::render('/member-edit', [
            'title' => 'Edit All Members',
            'members' => $formMembers,
            'error' => null,
            'success' => isset($_GET['success'])
        ]);
    }

    public function updateAll(): void
    {
        $members = $_POST['members'] ?? [];

        try {
            if (!is_array($members)) {
                throw new InvalidArgumentException(
                    'Format data anggota tidak valid.'
                );
            }

            $this->memberService->updateAll($members);

            header('Location: /member/edit?success=1');
            exit;
        } catch (InvalidArgumentException $e) {
            http_response_code(422);

            View::render('/member-edit', [
                'title' => 'Edit All Members',
                'members' => is_array($members) ? $members : [],
                'error' => $e->getMessage(),
                'success' => false
            ]);
        } catch (Throwable $e) {
            error_log($e->getMessage());

            http_response_code(500);

            View::render('/member-edit', [
                'title' => 'Edit All Members',
                'members' => is_array($members) ? $members : [],
                'error' => 'Terjadi kesalahan saat menyimpan data anggota. Silakan coba kembali.',
                'success' => false
            ]);
        }
    }
}
