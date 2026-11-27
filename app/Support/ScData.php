<?php

namespace App\Support;

/**
 * Canonical mock data for the School Management template — mirrors
 * school/react src/data/mock.ts (and types.ts). Numeric/raw values live here;
 * human strings (statuses, shifts, bimesters…) render via the JS i18n bundle.
 *
 * The fully built arrays are serialized into the page (window.SC) so the Alpine
 * stores (sc-school) and window.scHelpers read the same source client-side,
 * exactly like the zustand store reads data/mock.ts.
 */
class ScData
{
    /** Curated Unsplash sets por tema (IDs verificados): professores/alunos → pessoas, tema → educação. */
    private const IMG = [
        'education' => ['1580582932707-520aed937b7b', '1503676260728-1c00da094a0b', '1497633762265-9d179a990aa6', '1588072432836-e10032774350', '1509062522246-3755977927d7', '1546410531-bb4caa6b424d', '1456513080510-7bf3a84b82f8', '1427504494785-3a9ca7044f45', '1516979187457-637abb4f9353', '1565022536102-f7645c84354a', '1543269865-cbf427effbad'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Avatar de pessoa (professor/aluno) — determinístico por seed. Mirrors photo() em mock.ts. */
    public static function photo(string $seed): string
    {
        $ids = self::IMG['people'];
        return self::unsplash($ids[self::imgHash("sc-{$seed}") % count($ids)], 160, 160);
    }

    /** Imagem educacional — determinístico por seed. */
    public static function eduPhoto(string $seed, int $w = 640, int $h = 400): string
    {
        $ids = self::IMG['education'];
        return self::unsplash($ids[self::imgHash("edu-{$seed}") % count($ids)], $w, $h);
    }

    /** @return list<array<string,mixed>> */
    public static function subjects(): array
    {
        return [
            ['id' => 1, 'name' => 'Português', 'code' => 'POR', 'weeklyHours' => 5],
            ['id' => 2, 'name' => 'Matemática', 'code' => 'MAT', 'weeklyHours' => 5],
            ['id' => 3, 'name' => 'Ciências', 'code' => 'CIE', 'weeklyHours' => 4],
            ['id' => 4, 'name' => 'História', 'code' => 'HIS', 'weeklyHours' => 3],
            ['id' => 5, 'name' => 'Geografia', 'code' => 'GEO', 'weeklyHours' => 3],
            ['id' => 6, 'name' => 'Inglês', 'code' => 'ING', 'weeklyHours' => 2],
            ['id' => 7, 'name' => 'Artes', 'code' => 'ART', 'weeklyHours' => 2],
            ['id' => 8, 'name' => 'Educação Física', 'code' => 'EDF', 'weeklyHours' => 2],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function teachers(): array
    {
        $rows = [
            [1, 'Helena Costa', 'helena.costa@escola.com', '+55 11 98010-1001', [1, 6], '2018-02-12'],
            [2, 'Rafael Moura', 'rafael.moura@escola.com', '+55 11 98010-1002', [2], '2016-08-01'],
            [3, 'Beatriz Lima', 'beatriz.lima@escola.com', '+55 11 98010-1003', [3], '2019-03-04'],
            [4, 'Carlos Tavares', 'carlos.tavares@escola.com', '+55 11 98010-1004', [4, 5], '2015-02-09'],
            [5, 'Mariana Reis', 'mariana.reis@escola.com', '+55 11 98010-1005', [6], '2021-02-15'],
            [6, 'Diego Fonseca', 'diego.fonseca@escola.com', '+55 11 98010-1006', [7], '2020-07-20'],
            [7, 'Patrícia Nunes', 'patricia.nunes@escola.com', '+55 11 98010-1007', [8], '2017-02-06'],
            [8, 'André Vasconcelos', 'andre.vasconcelos@escola.com', '+55 11 98010-1008', [2, 3], '2014-02-10'],
            [9, 'Luana Barros', 'luana.barros@escola.com', '+55 11 98010-1009', [1, 4], '2022-02-14'],
            [10, 'Tiago Almeida', 'tiago.almeida@escola.com', '+55 11 98010-1010', [5, 6], '2019-08-19'],
            [11, 'Vanessa Pires', 'vanessa.pires@escola.com', '+55 11 98010-1011', [3, 7], '2020-02-10'],
            [12, 'Gustavo Ramos', 'gustavo.ramos@escola.com', '+55 11 98010-1012', [2, 8], '2016-02-22'],
        ];
        $out = [];
        foreach ($rows as [$id, $name, $email, $phone, $subjectIds, $hiredAt]) {
            $out[] = [
                'id' => $id,
                'name' => $name,
                'photo' => self::photo("t{$id}"),
                'email' => $email,
                'phone' => $phone,
                'subjectIds' => $subjectIds,
                'hiredAt' => $hiredAt,
            ];
        }
        return $out;
    }

    private const CORE = [1, 2, 3, 4, 5, 6];

    /** @return list<array<string,mixed>> */
    public static function classes(): array
    {
        $core = self::CORE;
        return [
            ['id' => 1, 'name' => '5º Ano A', 'grade' => '5º Ano', 'shift' => 'morning', 'room' => 'Sala 12', 'teacherId' => 1, 'subjectIds' => [...$core, 7, 8]],
            ['id' => 2, 'name' => '5º Ano B', 'grade' => '5º Ano', 'shift' => 'afternoon', 'room' => 'Sala 13', 'teacherId' => 9, 'subjectIds' => [...$core, 7, 8]],
            ['id' => 3, 'name' => '6º Ano A', 'grade' => '6º Ano', 'shift' => 'morning', 'room' => 'Sala 21', 'teacherId' => 2, 'subjectIds' => [...$core, 7]],
            ['id' => 4, 'name' => '7º Ano A', 'grade' => '7º Ano', 'shift' => 'morning', 'room' => 'Sala 22', 'teacherId' => 3, 'subjectIds' => [...$core, 8]],
            ['id' => 5, 'name' => '8º Ano A', 'grade' => '8º Ano', 'shift' => 'afternoon', 'room' => 'Sala 23', 'teacherId' => 4, 'subjectIds' => $core],
            ['id' => 6, 'name' => '9º Ano A', 'grade' => '9º Ano', 'shift' => 'morning', 'room' => 'Sala 24', 'teacherId' => 8, 'subjectIds' => $core],
            ['id' => 7, 'name' => '1ª Série EM', 'grade' => 'Ensino Médio', 'shift' => 'morning', 'room' => 'Sala 31', 'teacherId' => 10, 'subjectIds' => [...$core, 7]],
            ['id' => 8, 'name' => '2ª Série EM', 'grade' => 'Ensino Médio', 'shift' => 'evening', 'room' => 'Sala 32', 'teacherId' => 12, 'subjectIds' => $core],
        ];
    }

    private const FIRST = ['Ana', 'Pedro', 'Júlia', 'Lucas', 'Sofia', 'Gabriel', 'Laura', 'Matheus', 'Manuela', 'Davi', 'Isabela', 'Bernardo', 'Alice', 'Enzo', 'Helena', 'Theo', 'Valentina', 'Miguel', 'Lívia', 'Arthur', 'Maria', 'Heitor', 'Cecília', 'Bryan', 'Antônia', 'Felipe', 'Heloísa', 'Samuel', 'Mariana', 'Caio'];

    private const LAST = ['Silva', 'Santos', 'Oliveira', 'Souza', 'Pereira', 'Costa', 'Rodrigues', 'Almeida', 'Nascimento', 'Carvalho', 'Gomes', 'Martins', 'Araújo', 'Melo', 'Barbosa'];

    private const RELATIONS = ['mother', 'father', 'guardian'];

    private static function statusFor(int $i): string
    {
        if ($i % 11 === 5) return 'transferred';
        if ($i % 7 === 3) return 'overdue';
        return 'active';
    }

    private static function pad(int $n, int $len): string
    {
        return str_pad((string) $n, $len, '0', STR_PAD_LEFT);
    }

    /** @return list<array<string,mixed>> */
    public static function students(): array
    {
        $first = self::FIRST;
        $last = self::LAST;
        $relations = self::RELATIONS;
        $classes = self::classes();
        $out = [];
        for ($idx = 0; $idx < 30; $idx++) {
            $i = $idx + 1;
            $f = $first[$idx % count($first)];
            $l = $last[($idx * 3) % count($last)];
            $name = "{$f} {$l}";
            $classId = $classes[$idx % count($classes)]['id'];
            $guardianFirst = $first[($idx + 7) % count($first)];
            $birthYear = 2006 + ($idx % 8);
            $slug = mb_strtolower("{$f}.{$l}");
            $out[] = [
                'id' => $i,
                'name' => $name,
                'registration' => '2024-'.self::pad(100 + $i, 4),
                'photo' => self::photo("s{$i}"),
                'classId' => $classId,
                'guardian' => [
                    'name' => "{$guardianFirst} {$l}",
                    'relation' => $relations[$idx % count($relations)],
                    'phone' => '+55 11 9'.self::pad(7000 + $i, 4).'-'.self::pad(1000 + $i, 4),
                    'email' => "{$slug}.resp@email.com",
                ],
                'phone' => '+55 11 9'.self::pad(8000 + $i, 4).'-'.self::pad(2000 + $i, 4),
                'email' => "{$slug}@aluno.escola.com",
                'status' => self::statusFor($idx),
                'birthDate' => "{$birthYear}-".self::pad(($idx % 12) + 1, 2).'-'.self::pad(($idx % 27) + 1, 2),
                'enrolledAt' => (2020 + ($idx % 4)).'-02-'.self::pad(($idx % 25) + 1, 2),
            ];
        }
        return $out;
    }

    private const BIMESTERS = [1, 2, 3, 4];

    private static function scoreFor(int $studentId, int $subjectId, int $bimester): ?float
    {
        // Leave the 4th bimester partly unfilled so the GradeTable has editable gaps.
        if ($bimester === 4 && ($studentId + $subjectId) % 3 === 0) return null;
        $base = 6 + (($studentId * 7 + $subjectId * 3 + $bimester * 2) % 40) / 10; // 6.0–9.9
        return round($base * 10) / 10;
    }

    /** @return list<array<string,mixed>> */
    public static function grades(): array
    {
        $classes = self::classes();
        $byId = [];
        foreach ($classes as $c) {
            $byId[$c['id']] = $c;
        }
        $out = [];
        foreach (self::students() as $student) {
            $cls = $byId[$student['classId']];
            foreach ($cls['subjectIds'] as $subjectId) {
                foreach (self::BIMESTERS as $bimester) {
                    $out[] = [
                        'studentId' => $student['id'],
                        'subjectId' => $subjectId,
                        'bimester' => $bimester,
                        'score' => self::scoreFor($student['id'], $subjectId, $bimester),
                    ];
                }
            }
        }
        return $out;
    }

    /** Last 12 school days (weekdays) ending 2026-05-29 — mirrors ATTENDANCE_DATES. */
    public static function attendanceDates(): array
    {
        $out = [];
        $d = new \DateTimeImmutable('2026-05-29');
        while (count($out) < 12) {
            $day = (int) $d->format('w'); // 0 Sun … 6 Sat
            if ($day !== 0 && $day !== 6) {
                array_unshift($out, $d->format('Y-m-d'));
            }
            $d = $d->modify('-1 day');
        }
        return $out;
    }

    private static function attendanceFor(int $studentId, int $dateIdx): string
    {
        $seed = ($studentId * 13 + $dateIdx * 5) % 20;
        if ($seed === 0) return 'absent';
        if ($seed === 7) return 'justified';
        return 'present';
    }

    /** @return list<array<string,mixed>> */
    public static function attendance(): array
    {
        $dates = self::attendanceDates();
        $out = [];
        foreach (self::students() as $student) {
            foreach ($dates as $dateIdx => $date) {
                $out[] = [
                    'studentId' => $student['id'],
                    'date' => $date,
                    'status' => self::attendanceFor($student['id'], $dateIdx),
                ];
            }
        }
        return $out;
    }

    private const COMPETENCES = ['2026-02', '2026-03', '2026-04', '2026-05'];

    private const AMOUNTS = [
        '5º Ano' => 980,
        '6º Ano' => 1020,
        '7º Ano' => 1020,
        '8º Ano' => 1080,
        '9º Ano' => 1080,
        'Ensino Médio' => 1240,
    ];

    private static function tuitionStatus(string $studentStatus, int $monthIdx, int $sid): string
    {
        if ($monthIdx < 3) return 'paid';
        if ($studentStatus === 'overdue') return 'overdue';
        return ($sid + $monthIdx) % 4 === 0 ? 'pending' : 'paid';
    }

    /** @return list<array<string,mixed>> */
    public static function tuition(): array
    {
        $classes = self::classes();
        $byId = [];
        foreach ($classes as $c) {
            $byId[$c['id']] = $c;
        }
        $id = 1;
        $out = [];
        foreach (self::students() as $student) {
            $cls = $byId[$student['classId']];
            $amount = self::AMOUNTS[$cls['grade']] ?? 1000;
            foreach (self::COMPETENCES as $monthIdx => $competence) {
                $status = self::tuitionStatus($student['status'], $monthIdx, $student['id']);
                [$y, $m] = explode('-', $competence);
                $out[] = [
                    'id' => $id++,
                    'studentId' => $student['id'],
                    'competence' => $competence,
                    'amount' => $amount,
                    'status' => $status,
                    'dueDate' => "{$y}-{$m}-10",
                    'paidAt' => $status === 'paid' ? "{$y}-{$m}-".self::pad(($student['id'] % 8) + 3, 2) : null,
                ];
            }
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    public static function announcements(): array
    {
        return [
            ['id' => 1, 'title' => 'Reunião de pais e mestres', 'body' => 'A reunião do 2º bimestre acontecerá no dia 12/06, às 19h, no auditório.', 'kind' => 'event', 'date' => '2026-05-28', 'author' => 'Coordenação'],
            ['id' => 2, 'title' => 'Entrega de boletins', 'body' => 'Os boletins do 2º bimestre estarão disponíveis a partir de 20/06.', 'kind' => 'info', 'date' => '2026-05-26', 'author' => 'Secretaria'],
            ['id' => 3, 'title' => 'Vacinação na escola', 'body' => 'Campanha de vacinação para alunos do fundamental no dia 05/06. Traga a carteirinha.', 'kind' => 'info', 'date' => '2026-05-22', 'author' => 'Enfermaria'],
            ['id' => 4, 'title' => 'Mensalidades em atraso', 'body' => 'Famílias com pendências financeiras devem procurar a secretaria para renegociação.', 'kind' => 'warning', 'date' => '2026-05-20', 'author' => 'Financeiro'],
            ['id' => 5, 'title' => 'Festa Junina 2026', 'body' => 'Nossa tradicional festa junina será no dia 21/06. Inscrições de barracas abertas.', 'kind' => 'event', 'date' => '2026-05-18', 'author' => 'Direção'],
        ];
    }

    /** Pre-computed enrollment series — mirrors ENROLLMENT_SERIES. */
    public static function enrollmentSeries(): array
    {
        return [
            'categories' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            'enrollments' => [4, 18, 12, 7, 5, 9],
        ];
    }

    /**
     * Everything the page needs in window.SC (the Alpine sc-school store seeds
     * from this exactly like the React store seeds from data/mock.ts).
     *
     * @return array<string,mixed>
     */
    public static function all(): array
    {
        return [
            'students' => self::students(),
            'classes' => self::classes(),
            'teachers' => self::teachers(),
            'subjects' => self::subjects(),
            'grades' => self::grades(),
            'attendance' => self::attendance(),
            'tuition' => self::tuition(),
            'announcements' => self::announcements(),
            'attendanceDates' => self::attendanceDates(),
            'enrollmentSeries' => self::enrollmentSeries(),
        ];
    }
}
