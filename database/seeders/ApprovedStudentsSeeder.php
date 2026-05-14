<?php

namespace Database\Seeders;

use App\Models\ApprovedStudent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovedStudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('approved_students')->truncate();

        ApprovedStudent::create([
            'student_id' => '2024-00633',
            'name' => 'CARBAJOSA, FROYD DUGOY',
            'email' => 'carbajosa.froyd@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-01082',
            'name' => 'DEMETERIO, ETHAN MAR D.',
            'email' => 'demeterio.ethanmar@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'C',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00637',
            'name' => 'AGAG, RUZEL JHON YGONIA',
            'email' => 'agag.ruzel@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00813',
            'name' => 'AGMOHOL, MELVIN JR. BASCO',
            'email' => 'agmohol.melvin@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00767',
            'name' => 'AMANDOG, KIRBY GIAN COMIDA',
            'email' => 'amandog.kirby@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00579',
            'name' => 'AMOGUIS, CLEMM BATUCAN',
            'email' => 'amoguis.clemm@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00393',
            'name' => 'BALBERONA, NERELIE',
            'email' => 'balberona.nerelie@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00530',
            'name' => 'BALDON, JOHN LORENS ABUDA',
            'email' => 'baldon.john@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00714',
            'name' => 'BASILLOTE, JONARD DIVINO',
            'email' => 'basillote.jonard@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00558',
            'name' => 'BATILONG, KIMBIE JARO',
            'email' => 'batilong.kimbie@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00684',
            'name' => 'BAYACAG, GIAN CEDRICK',
            'email' => 'bayacag.gian@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00724',
            'name' => 'CAPUNO, CHRISTIAN LACSON',
            'email' => 'capuno.christian@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-02234',
            'name' => 'DESIERTO, HENDREY CLARIDAD',
            'email' => 'desierto.hendrey@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00776',
            'name' => 'EYAS, CHRISTIAN JAMES OGONG',
            'email' => 'eyas.christian@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00758',
            'name' => 'FUENTES, KHINT JOSEPH OMPAD',
            'email' => 'fuentes.khint@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00678',
            'name' => 'GABAYE, JON ARCELLE GEMOTA',
            'email' => 'gabaye.jon@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00731',
            'name' => 'GALVE, ZAIRANICOLE SOMBRIO',
            'email' => 'galve.zairanicole@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00703',
            'name' => 'GEQUILAN, ELVIE NARIZ',
            'email' => 'gequilan.elvie@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00388',
            'name' => 'GOLOSINO, FELAURA VIVIEN',
            'email' => 'golosino.felaura@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00647',
            'name' => 'MANTE, CYRIL MARK FLORES',
            'email' => 'mante.cyril@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00591',
            'name' => 'MENDOZA, JOHN PAUL REDORME',
            'email' => 'mendoza.john@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00785',
            'name' => 'OSAHITA, JOY ANNE LITERAL',
            'email' => 'osahita.joy@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00545',
            'name' => 'PAGALAN, BRYL JAMES',
            'email' => 'pagalan.bryl@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00585',
            'name' => 'PANGAN, TJ LANADA',
            'email' => 'pangan.tj@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00849',
            'name' => 'PARSAN, RUEL CLIANT',
            'email' => 'parsan.ruel@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-01903',
            'name' => 'PEREZ, SEVERINO PAMA',
            'email' => 'perez.severino@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00551',
            'name' => 'QUINES, MONCH WALTER',
            'email' => 'quines.monch@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00797',
            'name' => 'RABOR, FELIX VICTOR DAROCA',
            'email' => 'rabor.felix@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-02510',
            'name' => 'RAMIREZ, EARL VINCENT REYES',
            'email' => 'ramirez.earl@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00832',
            'name' => 'RODRIGUEZ, KARYL ROSE RAMA',
            'email' => 'rodriguez.karyl@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2023-00535',
            'name' => 'ROTA, JHON CARLO VILLARANTE',
            'email' => 'rota.jhon@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00654',
            'name' => 'SARIO, KRISHIA MAE',
            'email' => 'sario.krishia@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00840',
            'name' => 'TULISANA, DIXTER BAJENTING',
            'email' => 'tulisana.dixter@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00665',
            'name' => 'TUMAGAN, LIEZEL NERI',
            'email' => 'tumagan.liezel@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

        ApprovedStudent::create([
            'student_id' => '2024-00699',
            'name' => 'VILLAR, RAFAEL MAR LAMINTAC',
            'email' => 'villar.rafael@dnscedu.onmicrosoft.com',
            'course' => 'BSIT',
            'year_level' => 2,
            'section' => 'B',
        ]);

    }
}
