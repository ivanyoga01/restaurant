<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
  public function run()
  {
    $reservations = [
      [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '081234567890',
        'guest_count' => 4,
        'reservation_date' => Carbon::today()->addDays(3),
        'reservation_time' => '19:00',
        'special_request' => 'Meja dekat jendela',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Sarah Smith',
        'email' => 'sarah@example.com',
        'phone' => '082345678901',
        'guest_count' => 2,
        'reservation_date' => Carbon::today()->addDays(1),
        'reservation_time' => '18:30',
        'special_request' => 'Minta meja romantis',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Michael Johnson',
        'email' => 'michael@example.com',
        'phone' => '083456789012',
        'guest_count' => 6,
        'reservation_date' => Carbon::today()->addDays(5),
        'reservation_time' => '20:00',
        'special_request' => 'Acara ulang tahun kecil',
        'status' => 'pending'
      ],
      [
        'name' => 'Emily Wilson',
        'email' => 'emily@example.com',
        'phone' => '084567890123',
        'guest_count' => 3,
        'reservation_date' => Carbon::today()->addDays(2),
        'reservation_time' => '19:30',
        'special_request' => 'Ada anggota vegetarian',
        'status' => 'completed'
      ],
      [
        'name' => 'David Brown',
        'email' => 'david@example.com',
        'phone' => '085678901234',
        'guest_count' => 5,
        'reservation_date' => Carbon::today()->addDays(7),
        'reservation_time' => '20:30',
        'special_request' => 'Minta meja besar di pojok',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Lisa Anderson',
        'email' => 'lisa@example.com',
        'phone' => '086789012345',
        'guest_count' => 2,
        'reservation_date' => Carbon::today()->addDays(4),
        'reservation_time' => '18:00',
        'special_request' => 'Hari jadi pernikahan',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Robert Garcia',
        'email' => 'robert@example.com',
        'phone' => '087890123456',
        'guest_count' => 8,
        'reservation_date' => Carbon::today()->addDays(10),
        'reservation_time' => '19:00',
        'special_request' => 'Acara keluarga besar',
        'status' => 'pending'
      ],
      [
        'name' => 'Jennifer Martinez',
        'email' => 'jennifer@example.com',
        'phone' => '088901234567',
        'guest_count' => 4,
        'reservation_date' => Carbon::today()->addDays(6),
        'reservation_time' => '20:00',
        'special_request' => 'Minta high chair untuk bayi',
        'status' => 'confirmed'
      ],
      [
        'name' => 'William Lee',
        'email' => 'william@example.com',
        'phone' => '089012345678',
        'guest_count' => 3,
        'reservation_date' => Carbon::today()->addDays(8),
        'reservation_time' => '19:30',
        'special_request' => null,
        'status' => 'cancelled'
      ],
      [
        'name' => 'Amanda Taylor',
        'email' => 'amanda@example.com',
        'phone' => '081112223334',
        'guest_count' => 2,
        'reservation_date' => Carbon::today()->addDays(9),
        'reservation_time' => '18:45',
        'special_request' => 'Makanan pedas level sedang',
        'status' => 'completed'
      ],
      [
        'name' => 'Daniel Clark',
        'email' => 'daniel@example.com',
        'phone' => '082223334445',
        'guest_count' => 5,
        'reservation_date' => Carbon::today()->addDays(11),
        'reservation_time' => '20:15',
        'special_request' => 'Acara bisnis',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Jessica Rodriguez',
        'email' => 'jessica@example.com',
        'phone' => '083334445556',
        'guest_count' => 4,
        'reservation_date' => Carbon::today()->addDays(12),
        'reservation_time' => '19:00',
        'special_request' => 'Ada alergi seafood',
        'status' => 'pending'
      ],
      [
        'name' => 'Kevin Hernandez',
        'email' => 'kevin@example.com',
        'phone' => '084445556667',
        'guest_count' => 6,
        'reservation_date' => Carbon::today()->addDays(13),
        'reservation_time' => '20:30',
        'special_request' => 'Minta meja terpisah dari keramaian',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Michelle King',
        'email' => 'michelle@example.com',
        'phone' => '085556667778',
        'guest_count' => 2,
        'reservation_date' => Carbon::today()->addDays(14),
        'reservation_time' => '18:30',
        'special_request' => 'Kue ulang tahun surprise',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Charles Wright',
        'email' => 'charles@example.com',
        'phone' => '086667778889',
        'guest_count' => 3,
        'reservation_date' => Carbon::today()->addDays(15),
        'reservation_time' => '19:45',
        'special_request' => null,
        'status' => 'completed'
      ],
      [
        'name' => 'Melissa Lopez',
        'email' => 'melissa@example.com',
        'phone' => '087778889990',
        'guest_count' => 8,
        'reservation_date' => Carbon::today()->addDays(16),
        'reservation_time' => '20:00',
        'special_request' => 'Meja panjang untuk kelompok',
        'status' => 'pending'
      ],
      [
        'name' => 'Matthew Scott',
        'email' => 'matthew@example.com',
        'phone' => '088889990001',
        'guest_count' => 4,
        'reservation_date' => Carbon::today()->addDays(17),
        'reservation_time' => '19:30',
        'special_request' => 'Tidak pakai MSG',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Laura Green',
        'email' => 'laura@example.com',
        'phone' => '089990001112',
        'guest_count' => 2,
        'reservation_date' => Carbon::today()->addDays(18),
        'reservation_time' => '18:00',
        'special_request' => 'Makanan vegetarian',
        'status' => 'cancelled'
      ],
      [
        'name' => 'James Adams',
        'email' => 'james@example.com',
        'phone' => '081001112223',
        'guest_count' => 5,
        'reservation_date' => Carbon::today()->addDays(19),
        'reservation_time' => '20:15',
        'special_request' => 'Acara reuni sekolah',
        'status' => 'confirmed'
      ],
      [
        'name' => 'Sophia Nelson',
        'email' => 'sophia@example.com',
        'phone' => '082112223334',
        'guest_count' => 3,
        'reservation_date' => Carbon::today()->addDays(20),
        'reservation_time' => '19:00',
        'special_request' => 'Minta kursi tambahan untuk bayi',
        'status' => 'pending'
      ]
    ];

    foreach ($reservations as $reservation) {
      Reservation::create($reservation);
    }
  }
}
