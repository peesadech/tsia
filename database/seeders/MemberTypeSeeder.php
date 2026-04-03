<?php

namespace Database\Seeders;

use App\Models\MemberType;
use Illuminate\Database\Seeder;

class MemberTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'สมาชิกสามัญ', 'slug' => 'regular', 'description' => 'สมาชิกทั่วไป บุคคลธรรมดา', 'fee_amount' => 1000],
            ['name' => 'สมาชิกนิติบุคคล', 'slug' => 'corporate', 'description' => 'สมาชิกประเภทองค์กร/บริษัท', 'fee_amount' => 5000],
            ['name' => 'สมาชิกกิตติมศักดิ์', 'slug' => 'honorary', 'description' => 'สมาชิกที่ได้รับเชิญพิเศษ', 'fee_amount' => null],
            ['name' => 'สมาชิกวิชาชีพ', 'slug' => 'professional', 'description' => 'สมาชิกผู้เชี่ยวชาญในสาขาที่เกี่ยวข้อง', 'fee_amount' => 2000],
        ];

        foreach ($types as $i => $type) {
            MemberType::firstOrCreate(
                ['slug' => $type['slug']],
                array_merge($type, ['sort_order' => $i, 'is_active' => true])
            );
        }
    }
}
