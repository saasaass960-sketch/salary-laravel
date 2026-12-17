<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\JobTitle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** One controller for branches, jobs and departments: /lookups/{branches|jobs|departments} */
class LookupController extends Controller
{
    private const TYPES = [
        'branches'    => ['model' => Branch::class,     'plural' => 'Branches',    'label' => 'Branch'],
        'jobs'        => ['model' => JobTitle::class,   'plural' => 'Jobs',        'label' => 'Job'],
        'departments' => ['model' => Department::class, 'plural' => 'Departments', 'label' => 'Department'],
    ];

    private function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }

    public function index(string $type): View
    {
        $cfg = $this->config($type);
        $rows = $cfg['model']::withCount('employees')->orderBy('name')->get();

        return view('lookups.index', compact('type', 'cfg', 'rows'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $cfg = $this->config($type);
        $table = (new $cfg['model'])->getTable();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique($table, 'name')],
        ]);
        $cfg['model']::create($data);

        return redirect()->route('lookups.index', $type)->with('ok', $cfg['label'] . ' added.');
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $cfg = $this->config($type);
        $row = $cfg['model']::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique($row->getTable(), 'name')->ignore($row->id)],
        ]);
        $row->update($data);

        return redirect()->route('lookups.index', $type)->with('ok', $cfg['label'] . ' renamed.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $cfg = $this->config($type);
        $row = $cfg['model']::findOrFail($id);

        if ($row->employees()->exists()) {
            return redirect()->route('lookups.index', $type)
                ->with('err', 'Cannot delete: this ' . strtolower($cfg['label']) . ' is used by employees.');
        }
        $row->delete();

        return redirect()->route('lookups.index', $type)->with('ok', $cfg['label'] . ' deleted.');
    }
}
