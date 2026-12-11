<?php

namespace Danish\SiTikAttendanceGenerator\Domain;

class Member
{
    public ?int $id = null;
    public string $name;
    public string $nrp;
    public string $rank;
    public string $position;
    public int $priority = 0;
}