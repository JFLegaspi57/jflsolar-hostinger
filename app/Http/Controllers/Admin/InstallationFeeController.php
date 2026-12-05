<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Admin → Installation fees: the installation fee of each complete package, from one rule (staff only). */
class InstallationFeeController extends Controller
{
    public function index(): View
    {
        $rule = config('installation_fees.rule');
        $rows = array_map(function (array $p) use ($rule) {
            $fee = $rule['base'] + $p['panels'] * $rule['per_panel'] + max(0, $p['batteries'] - 1) * $rule['per_extra_battery']
                + ($p['kw'] >= $rule['large_from_kw'] ? $rule['large_extra'] : 0);

            return $p + ['fee' => $fee, 'price' => $p['materials'] + $fee, 'diff' => $p['materials'] + $fee - $p['current'], 'per_kwp' => $fee / $p['kwp']];
        }, config('installation_fees.packages'));

        return view('admin.installation-fees.index', ['rule' => $rule, 'rows' => $rows, 'asOf' => config('installation_fees.as_of')]);
    }
}
