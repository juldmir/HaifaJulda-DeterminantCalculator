<?php
namespace App\Http\Controllers;

use App\Services\LinearAlgebra as LA;
use Illuminate\Http\Request;

class LinearController extends Controller
{
    private const SAMPLE = [
        2 => [[3, 1], [2, 5]],
        3 => [[2, 1, 3], [0, -1, 4], [1, 2, 5]],
    ];

    public function home() { return view('home'); }
    public function materi() { return view('materi'); }
    

    public function det2(Request $r) { return $this->det($r, 2); }
    public function det3(Request $r) { return $this->det($r, 3); }

    private function det(Request $r, int $n)
    {
        $method = $r->input('method', $n == 3 ? 'sarrus' : 'langsung');
        $axis = $r->input('axis', 'baris') === 'kolom' ? 'kolom' : 'baris';
        $idx = min(max((int) $r->input('idx', 1), 1), $n);
        $data = ['n' => $n, 'method' => $method, 'axis' => $axis, 'idx' => $idx, 'a' => $r->input('a', self::SAMPLE[$n]), 'sample' => self::SAMPLE[$n]];

        if ($r->isMethod('post')) {
            try {
                $A = LA::read($r->input('a', []), $n);
                $res = $method === 'kofaktor' ? LA::expansion($A, $axis, $idx - 1)
                    : ($n == 3 ? LA::sarrus($A) : LA::direct2($A));
                $res['singular'] = abs($res['det']) < 1e-9;
                $res['A'] = $A;
                $data['res'] = $res;
            } catch (\Throwable $e) { $data['error'] = $e->getMessage(); }
        }
        return view('det', $data);
    }

    public function inv(Request $r)
    {
        $n = (int) $r->input('n', 3) === 2 ? 2 : 3;
        $raw = $r->input('a', self::SAMPLE[$n]);
        $data = ['n' => $n, 'a' => $raw, 'sample' => self::SAMPLE];
        if ($r->isMethod('post')) {
            try { $data['res'] = LA::adjInverse(LA::read($raw, $n)); }
            catch (\Throwable $e) { $data['error'] = $e->getMessage(); }
        }
        return view('inv', $data);
    }
}
