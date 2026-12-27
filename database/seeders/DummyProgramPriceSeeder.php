<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyProgramPriceSeeder extends Seeder
{
    public function run(): void
    {
        // Harga contoh untuk pratinjau, bukan tarif resmi Bimba Bravo.
        DB::transaction(function () {
            foreach (['calistung' => 350000, 'program-sd' => 400000] as $slug => $monthlyFee) {
                Program::where('slug', $slug)->whereNull('registration_fee')->update(['registration_fee' => 150000]);
                Program::where('slug', $slug)->whereNull('monthly_fee')->update(['monthly_fee' => $monthlyFee]);
            }
        });

        $this->command?->table(
            ['Program', 'Pendaftaran (dummy)', 'SPP bulanan (dummy)'],
            Program::whereIn('slug', ['calistung', 'program-sd'])->get()
                ->map(fn ($program) => [$program->name, $program->registration_fee_label, $program->monthly_fee_label])->all()
        );
    }
}
