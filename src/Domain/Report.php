<?php

namespace Danish\SiTikAttendanceGenerator\Domain;

class Report
{
        public ?int $id = null;
        public int $no;
        public string $target;
        public string $activity;
        public string $personnelStrength;
        public string $location;
        public string $personInCharge;
        public string $expectedResult;
        public ReportDay $day;
}