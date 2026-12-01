<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MpaController extends Controller
{
    private array $phaseNames = [
        'imagen'        => 'Realización de imagen',
        'software'      => 'Pruebas de software',
        'clonacion'     => 'Clonación',
        'documentacion' => 'Documentación',
    ];

    public function index()
    {
        if (DB::table('mpa_semesters')->count() === 0) {
            DB::table('mpa_semesters')->insert([
                'code' => '2026-2',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return view('mpa.index');
    }

    public function estado()
    {
        $semesters = DB::table('mpa_semesters')->orderBy('code')->pluck('code')->toArray();

        $progressRows = DB::table('mpa_progress')->get();
        $progressMap = [];
        foreach ($progressRows as $p) {
            $progressMap["{$p->semester}|{$p->phase}|{$p->space_id}"] = [
                'progress' => (int) $p->progress,
                'status'   => $p->status,
                'date'     => $p->date ?? '',
                'notes'    => $p->notes ?? '',
                'aux'      => $p->aux ?? '',
            ];
        }

        return response()->json([
            'semesters' => $semesters,
            'spaces'    => DB::table('mpa_spaces')->get(),
            'people'    => DB::table('mpa_people')->get()->map(function ($p) {
                $p->active = (bool) $p->active;
                return $p;
            }),
            'software'  => DB::table('mpa_software')->get(),
            'tests'     => DB::table('mpa_tests')->get()->map(function ($t) {
                $t->softwareId = $t->software_id;
                $t->software   = $t->software_name;
                return $t;
            }),
            'docs'      => DB::table('mpa_docs')->get()->map(function ($d) {
                $d->personId   = $d->person_id;
                $d->person     = $d->person_name;
                $d->personType = $d->person_type;
                return $d;
            }),
            'progress'  => (object) $progressMap,
            'logs'      => DB::table('mpa_logs')->orderByDesc('id')->get()->map(function ($l) {
                $l->created = $l->created_at;
                return $l;
            }),
        ]);
    }

    public function storeSemester(Request $request)
    {
        $request->validate(['code' => ['required', 'regex:/^\d{4}-[12]$/']]);

        DB::table('mpa_semesters')->updateOrInsert(
            ['code' => $request->code],
            ['updated_at' => now(), 'created_at' => now()]
        );

        return response()->json(['ok' => true]);
    }

    public function storeSpace(Request $request)
    {
        $data = $request->validate([
            'id'       => 'nullable|integer',
            'semester' => 'required|string|max:10',
            'name'     => 'required|string|max:80',
            'qty'      => 'integer|min:0',
            'aux'      => 'nullable|string|max:120',
            'period'   => 'required|string|max:40',
        ]);

        $existing = !empty($data['id'])
            ? DB::table('mpa_spaces')->where('id', $data['id'])->first()
            : DB::table('mpa_spaces')
                ->where('semester', $data['semester'])
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
                ->first();

        $payload = [
            'semester'   => $data['semester'],
            'name'       => $data['name'],
            'qty'        => $data['qty'] ?? 0,
            'aux'        => $data['aux'] ?? '',
            'period'     => $data['period'],
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('mpa_spaces')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('mpa_spaces')->insert($payload);
        }

        return response()->json(['ok' => true]);
    }

    public function importSpaces(Request $request)
    {
        $request->validate([
            'semester' => 'required|string|max:10',
            'rows'     => 'required|array',
        ]);

        $sem = $request->semester;
        $count = 0;

        foreach ($request->rows as $row) {
            $name = trim($row['name'] ?? '');
            if ($name === '') continue;

            $aux = trim($row['aux'] ?? '');
            $existing = DB::table('mpa_spaces')
                ->where('semester', $sem)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            $payload = [
                'semester'   => $sem,
                'name'       => $name,
                'qty'        => (int) ($row['qty'] ?? 0),
                'aux'        => $aux,
                'period'     => trim($row['period'] ?? 'Semestral') ?: 'Semestral',
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('mpa_spaces')->where('id', $existing->id)->update($payload);
            } else {
                $payload['created_at'] = now();
                DB::table('mpa_spaces')->insert($payload);
            }

            if ($aux !== '') {
                $personExists = DB::table('mpa_people')
                    ->where('semester', $sem)
                    ->where('type', 'Auxiliar')
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($aux)])
                    ->exists();

                if (!$personExists) {
                    DB::table('mpa_people')->insert([
                        'semester'   => $sem,
                        'name'       => $aux,
                        'type'       => 'Auxiliar',
                        'active'     => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            $count++;
        }

        return response()->json(['ok' => true, 'count' => $count]);
    }

    public function destroySpace($id)
    {
        DB::table('mpa_spaces')->where('id', $id)->delete();
        return response()->json(['ok' => true]);
    }

    public function destroyAllSpaces($semester)
    {
        DB::table('mpa_spaces')->where('semester', $semester)->delete();
        return response()->json(['ok' => true]);
    }

    public function saveProgress(Request $request)
    {
        $data = $request->validate([
            'semester' => 'required|string|max:10',
            'phase'    => 'required|in:imagen,clonacion',
            'space_id' => 'required|integer|exists:mpa_spaces,id',
            'progress' => 'required|integer|min:0|max:100',
            'status'   => 'required|string|max:40',
            'date'     => 'nullable|date',
            'notes'    => 'nullable|string',
        ]);

        $space = DB::table('mpa_spaces')->where('id', $data['space_id'])->first();
        $prev = DB::table('mpa_progress')
            ->where('semester', $data['semester'])
            ->where('phase', $data['phase'])
            ->where('space_id', $data['space_id'])
            ->first();

        $prevPct = $prev ? $prev->progress : 0;
        $aux = $space->aux ?: ($prev->aux ?? '');

        DB::table('mpa_progress')->updateOrInsert(
            [
                'semester' => $data['semester'],
                'phase'    => $data['phase'],
                'space_id' => $data['space_id'],
            ],
            [
                'progress'   => $data['progress'],
                'status'     => $data['status'],
                'date'       => $data['date'] ?: null,
                'notes'      => $data['notes'] ?? '',
                'aux'        => $aux,
                'updated_at' => now(),
                'created_at' => $prev->created_at ?? now(),
            ]
        );

        $this->addLog(
            $data['semester'],
            $data['phase'],
            $space->name,
            $space->aux ?: 'Sin asignar',
            "Actualización de avance: {$prevPct}% → {$data['progress']}%",
            $data['status'],
            $data['progress'],
            $data['notes'] ?? '',
            $data['date']
        );

        return response()->json(['ok' => true]);
    }

    public function storeSoftware(Request $request)
    {
        $data = $request->validate([
            'semester' => 'required|string|max:10',
            'name'     => 'required|string|max:120',
        ]);

        $exists = DB::table('mpa_software')
            ->where('semester', $data['semester'])
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Ese software ya está en el catálogo del semestre.'], 422);
        }

        DB::table('mpa_software')->insert([
            'semester'   => $data['semester'],
            'name'       => $data['name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function destroySoftware($id)
    {
        DB::table('mpa_software')->where('id', $id)->delete();
        return response()->json(['ok' => true]);
    }

    public function storeTest(Request $request)
    {
        $data = $request->validate([
            'id'          => 'nullable|integer',
            'semester'    => 'required|string|max:10',
            'software_id' => 'required|integer|exists:mpa_software,id',
            'teacher'     => 'required|string|max:120',
            'aux'         => 'nullable|string|max:120',
            'date'        => 'nullable|date',
            'status'      => 'required|string|max:40',
            'approval'    => 'required|string|max:40',
            'workflow'    => 'required|in:Sí,No',
            'notes'       => 'nullable|string',
        ]);

        if ($data['status'] === 'Docente no asistió') {
            $data['approval'] = 'Pendiente';
            $data['workflow'] = 'No';
        }

        if ($data['approval'] === 'Aprobado' && $data['status'] !== 'Prueba realizada') {
            return response()->json(['message' => 'Para aprobar, primero registra la prueba como realizada.'], 422);
        }

        $software = DB::table('mpa_software')->where('id', $data['software_id'])->first();

        $existing = !empty($data['id'])
            ? DB::table('mpa_tests')->where('id', $data['id'])->first()
            : DB::table('mpa_tests')
                ->where('semester', $data['semester'])
                ->where('software_id', $data['software_id'])
                ->whereRaw('LOWER(teacher) = ?', [mb_strtolower($data['teacher'])])
                ->first();

        $payload = [
            'semester'      => $data['semester'],
            'software_id'   => $data['software_id'],
            'software_name' => $software->name,
            'teacher'       => $data['teacher'],
            'aux'           => $data['aux'] ?? '',
            'date'          => $data['date'] ?: null,
            'status'        => $data['status'],
            'approval'      => $data['approval'],
            'workflow'      => $data['workflow'],
            'notes'         => $data['notes'] ?? '',
            'updated_at'    => now(),
        ];

        if ($existing) {
            DB::table('mpa_tests')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('mpa_tests')->insert($payload);
        }

        $this->addLog(
            $data['semester'],
            'software',
            $software->name,
            $data['teacher'],
            'Prueba ' . mb_strtolower($data['status']) . ' · aprobación: ' . $data['approval'],
            $data['approval'],
            $data['approval'] === 'Aprobado' ? 100 : 0,
            $data['notes'] ?? '',
            $data['date']
        );

        return response()->json(['ok' => true]);
    }

    public function destroyTest($id)
    {
        $test = DB::table('mpa_tests')->where('id', $id)->first();
        if ($test) {
            $this->addLog($test->semester, 'software', $test->software_name, $test->teacher, 'Registro de prueba eliminado', 'Eliminado', 0, '', null);
            DB::table('mpa_tests')->where('id', $id)->delete();
        }
        return response()->json(['ok' => true]);
    }

    public function storeDoc(Request $request)
    {
        $data = $request->validate([
            'id'        => 'nullable|integer',
            'semester'  => 'required|string|max:10',
            'person_id' => 'required|integer|exists:mpa_people,id',
            'type'      => 'required|string|max:80',
            'status'    => 'required|string|max:30',
            'date'      => 'nullable|date',
            'notes'     => 'nullable|string',
        ]);

        $person = DB::table('mpa_people')->where('id', $data['person_id'])->first();

        $existing = !empty($data['id'])
            ? DB::table('mpa_docs')->where('id', $data['id'])->first()
            : DB::table('mpa_docs')
                ->where('semester', $data['semester'])
                ->where('person_id', $data['person_id'])
                ->where('type', $data['type'])
                ->first();

        $payload = [
            'semester'    => $data['semester'],
            'person_id'   => $data['person_id'],
            'person_name' => $person->name,
            'person_type' => $person->type,
            'type'        => $data['type'],
            'status'      => $data['status'],
            'date'        => $data['date'] ?: null,
            'notes'       => $data['notes'] ?? '',
            'updated_at'  => now(),
        ];

        if ($existing) {
            DB::table('mpa_docs')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('mpa_docs')->insert($payload);
        }

        $this->addLog(
            $data['semester'],
            'documentacion',
            $data['type'],
            $person->name,
            'Documento ' . mb_strtolower($data['status']),
            $data['status'],
            $data['status'] === 'Entregado' ? 100 : 0,
            $data['notes'] ?? '',
            $data['date']
        );

        return response()->json(['ok' => true]);
    }

    public function storePerson(Request $request)
    {
        $data = $request->validate([
            'semester' => 'required|string|max:10',
            'name'     => 'required|string|max:120',
            'type'     => 'required|in:Auxiliar,Aprendiz',
        ]);

        $exists = DB::table('mpa_people')
            ->where('semester', $data['semester'])
            ->where('type', $data['type'])
            ->where('active', true)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Esta persona ya está registrada en el semestre.'], 422);
        }

        DB::table('mpa_people')->insert([
            'semester'   => $data['semester'],
            'name'       => $data['name'],
            'type'       => $data['type'],
            'active'     => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function togglePerson($id)
    {
        $person = DB::table('mpa_people')->where('id', $id)->first();
        if ($person) {
            DB::table('mpa_people')->where('id', $id)->update([
                'active'     => !$person->active,
                'updated_at' => now(),
            ]);
        }
        return response()->json(['ok' => true]);
    }

    public function restoreBackup(Request $request)
    {
        $d = $request->validate([
            'semesters' => 'required|array',
            'spaces'    => 'required|array',
            'logs'      => 'required|array',
            'people'    => 'array',
            'software'  => 'array',
            'tests'     => 'array',
            'docs'      => 'array',
            'progress'  => 'array',
        ]);

        DB::transaction(function () use ($d) {
            DB::table('mpa_logs')->delete();
            DB::table('mpa_docs')->delete();
            DB::table('mpa_tests')->delete();
            DB::table('mpa_progress')->delete();
            DB::table('mpa_software')->delete();
            DB::table('mpa_spaces')->delete();
            DB::table('mpa_people')->delete();
            DB::table('mpa_semesters')->delete();

            foreach ($d['semesters'] as $code) {
                DB::table('mpa_semesters')->insert(['code' => $code, 'created_at' => now(), 'updated_at' => now()]);
            }

            $spaceIdMap = [];
            foreach ($d['spaces'] as $s) {
                $newId = DB::table('mpa_spaces')->insertGetId([
                    'semester'   => $s['semester'],
                    'name'       => $s['name'],
                    'qty'        => $s['qty'] ?? 0,
                    'aux'        => $s['aux'] ?? '',
                    'period'     => $s['period'] ?? 'Semestral',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $spaceIdMap[(string) $s['id']] = $newId;
            }

            $personIdMap = [];
            foreach ($d['people'] ?? [] as $p) {
                $newId = DB::table('mpa_people')->insertGetId([
                    'semester'   => $p['semester'],
                    'name'       => $p['name'],
                    'type'       => $p['type'],
                    'active'     => $p['active'] ?? true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $personIdMap[(string) $p['id']] = $newId;
            }

            $softIdMap = [];
            foreach ($d['software'] ?? [] as $sw) {
                $newId = DB::table('mpa_software')->insertGetId([
                    'semester'   => $sw['semester'],
                    'name'       => $sw['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $softIdMap[(string) $sw['id']] = $newId;
            }

            foreach ($d['progress'] ?? [] as $key => $val) {
                [$sem, $phase, $oldSpaceId] = explode('|', $key);
                if (isset($spaceIdMap[$oldSpaceId])) {
                    DB::table('mpa_progress')->insert([
                        'semester'   => $sem,
                        'phase'      => $phase,
                        'space_id'   => $spaceIdMap[$oldSpaceId],
                        'progress'   => $val['progress'] ?? 0,
                        'status'     => $val['status'] ?? 'Pendiente',
                        'date'       => !empty($val['date']) ? $val['date'] : null,
                        'notes'      => $val['notes'] ?? '',
                        'aux'        => $val['aux'] ?? '',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            foreach ($d['tests'] ?? [] as $t) {
                $swId = $softIdMap[(string) ($t['softwareId'] ?? '')] ?? null;
                if ($swId) {
                    DB::table('mpa_tests')->insert([
                        'semester'      => $t['semester'],
                        'software_id'   => $swId,
                        'software_name' => $t['software'],
                        'teacher'       => $t['teacher'],
                        'aux'           => $t['aux'] ?? '',
                        'date'          => !empty($t['date']) ? $t['date'] : null,
                        'status'        => $t['status'] ?? 'Pendiente',
                        'approval'      => $t['approval'] ?? 'Pendiente',
                        'workflow'      => $t['workflow'] ?? 'No',
                        'notes'         => $t['notes'] ?? '',
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }

            foreach ($d['docs'] ?? [] as $doc) {
                $pId = $personIdMap[(string) ($doc['personId'] ?? '')] ?? null;
                if ($pId) {
                    DB::table('mpa_docs')->insert([
                        'semester'    => $doc['semester'],
                        'person_id'   => $pId,
                        'person_name' => $doc['person'],
                        'person_type' => $doc['personType'] ?? 'Auxiliar',
                        'type'        => $doc['type'],
                        'status'      => $doc['status'] ?? 'Pendiente',
                        'date'        => !empty($doc['date']) ? $doc['date'] : null,
                        'notes'       => $doc['notes'] ?? '',
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }

            foreach ($d['logs'] as $l) {
                DB::table('mpa_logs')->insert([
                    'semester'   => $l['semester'],
                    'phase'      => $l['phase'],
                    'subject'    => $l['subject'],
                    'person'     => $l['person'] ?? '',
                    'detail'     => $l['detail'],
                    'status'     => $l['status'],
                    'progress'   => $l['progress'] ?? 0,
                    'notes'      => $l['notes'] ?? '',
                    'date'       => !empty($l['date']) ? $l['date'] : now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    private function addLog($semester, $phaseKey, $subject, $person, $detail, $status, $progress, $notes, $date): void
    {
        DB::table('mpa_logs')->insert([
            'semester'   => $semester,
            'phase'      => $this->phaseNames[$phaseKey] ?? $phaseKey,
            'subject'    => $subject,
            'person'     => $person,
            'detail'     => $detail,
            'status'     => $status,
            'progress'   => (int) $progress,
            'notes'      => $notes,
            'date'       => $date ?: now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}