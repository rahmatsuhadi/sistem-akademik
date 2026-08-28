<?php

namespace Tests\Unit;

use App\Models\Jadwal;
use App\Models\Kbm;
use Carbon\Carbon;
use Tests\TestCase;

class JadwalStatusWaktuTest extends TestCase
{
    public function test_status_waktu_akan_datang_when_current_time_is_before_start()
    {
        Carbon::setTestNow(Carbon::createFromTime(6, 30, 0));

        $kbm = new Kbm([
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '07:40:00',
        ]);
        $jadwal = new Jadwal();
        $jadwal->setRelation('kbm', $kbm);

        $this->assertEquals('AKAN DATANG', $jadwal->status_waktu);

        Carbon::setTestNow();
    }

    public function test_status_waktu_sedang_berlangsung_when_current_time_is_between_start_and_end()
    {
        Carbon::setTestNow(Carbon::createFromTime(7, 15, 0));

        $kbm = new Kbm([
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '07:40:00',
        ]);
        $jadwal = new Jadwal();
        $jadwal->setRelation('kbm', $kbm);

        $this->assertEquals('SEDANG BERLANGSUNG', $jadwal->status_waktu);

        Carbon::setTestNow();
    }

    public function test_status_waktu_selesai_when_current_time_is_after_end()
    {
        Carbon::setTestNow(Carbon::createFromTime(8, 0, 0));

        $kbm = new Kbm([
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '07:40:00',
        ]);
        $jadwal = new Jadwal();
        $jadwal->setRelation('kbm', $kbm);

        $this->assertEquals('SELESAI', $jadwal->status_waktu);

        Carbon::setTestNow();
    }
}
