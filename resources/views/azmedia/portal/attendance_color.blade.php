{{ [
    'on_time' => 'bg-emerald-100 text-emerald-900',
    'late' => 'bg-amber-100 text-amber-900',
    'absent' => 'bg-rose-100 text-rose-900',
    'pending' => 'bg-blue-50 text-blue-900',
][$status] ?? 'bg-slate-50 text-slate-600' }}
