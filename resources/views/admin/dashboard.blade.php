@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Panel</h1>
            <p class="text-sm text-slate-500">Resumen rápido del sistema</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 px-3 py-2 rounded-md shadow-sm">Importar sistema</button>
            <button class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-md shadow">+ Nuevo registro</button>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-9">
                <div class="grid grid-cols-4 gap-4 mb-6">
                <div class="stat-card">
                    <div class="label">Usuarios</div>
                    <div class="value">{{ $usersCount ?? 0 }}</div>
                    <div class="text-xs text-slate-400 mt-1">Total de usuarios registrados</div>
                </div>
                <div class="stat-card">
                    <div class="label">Recompensas</div>
                    <div class="value">{{ $recompensasCount ?? 0 }}</div>
                    <div class="text-xs text-slate-400 mt-1">Recompensas disponibles</div>
                </div>
                <div class="stat-card">
                    <div class="label">Insignias</div>
                    <div class="value">{{ $insigniasCount ?? 0 }}</div>
                    <div class="text-xs text-slate-400 mt-1">Insignias creadas</div>
                </div>
                <div class="stat-card">
                    <div class="label">Evidencias</div>
                    <div class="value">{{ $evidencesCount ?? 0 }}</div>
                    <div class="text-xs text-slate-400 mt-1">Evidencias enviadas</div>
                </div>
            </div>

            <!-- New Stats: Donut + Bars -->
            <div class="bg-white rounded-lg p-4 shadow mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-900">Estadísticas</h3>
                    <div class="text-sm text-slate-500">Resumen rápido</div>
                </div>
                <div class="grid grid-cols-12 gap-4 items-center">
                    <div class="col-span-4 flex items-center justify-center">
                        <!-- Donut chart pure CSS + inline SVG -->
                        <div id="donut" style="width:160px;height:160px;position:relative;">
                            <svg viewBox="0 0 36 36" class="w-full h-full">
                                <path d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="none" stroke="#e6e6e6" stroke-width="6"/>
                                <path id="donut-seg" d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="none" stroke="#16a34a" stroke-width="6" stroke-dasharray="0 100" stroke-linecap="round"/>
                                <text id="donut-label" x="18" y="20.5" text-anchor="middle" font-size="4" fill="#111827">0</text>
                            </svg>
                        </div>
                            <div class="col-span-8">
                                <h4 class="text-sm font-semibold text-slate-900 mb-3">Actividad de evidencias (últimos 30 días)</h4>
                                <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px">
                                    @php
                                        $start = \Carbon\Carbon::now()->subDays(29)->startOfDay();
                                    @endphp
                                    @for($i=0;$i<30;$i++)
                                        @php
                                            $d = $start->copy()->addDays($i)->toDateString();
                                            $cnt = $evidenceDays[$d] ?? 0;
                                            // color mapping
                                            if($cnt==0) $bg='#f3f8f4';
                                            elseif($cnt < 3) $bg='#dff5e6';
                                            elseif($cnt < 6) $bg='#bff0c9';
                                            else $bg='#7fe8a0';
                                        @endphp
                                        <div title="{{ $d }}: {{ $cnt }} evidencias" style="background:{{ $bg }};padding:10px;border-radius:6px;text-align:center;font-size:12px">{{ $cnt>0 ? $cnt : '' }}</div>
                                    @endfor
                                </div>
                            </div>
                    </div>
                    <div class="col-span-8">
                        <div class="space-y-3">
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-slate-500">Usuarios</div>
                                    <div class="text-sm font-semibold">{{ $usersCount ?? 0 }}</div>
                                </div>
                                <div class="w-full bg-slate-100 h-3 rounded mt-2 overflow-hidden">
                                    <div id="bar-users" style="height:100%;width:0%;background:#16a34a"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-slate-500">Recompensas</div>
                                    <div class="text-sm font-semibold">{{ $recompensasCount ?? 0 }}</div>
                                </div>
                                <div class="w-full bg-slate-100 h-3 rounded mt-2 overflow-hidden">
                                    <div id="bar-recompensas" style="height:100%;width:0%;background:#34d399"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-slate-500">Insignias</div>
                                    <div class="text-sm font-semibold">{{ $insigniasCount ?? 0 }}</div>
                                </div>
                                <div class="w-full bg-slate-100 h-3 rounded mt-2 overflow-hidden">
                                    <div id="bar-insignias" style="height:100%;width:0%;background:#6ee7b7"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-slate-500">Basureros</div>
                                    <div class="text-sm font-semibold">{{ $basurerosCount ?? 0 }}</div>
                                </div>
                                <div class="w-full bg-slate-100 h-3 rounded mt-2 overflow-hidden">
                                    <div id="bar-basureros" style="height:100%;width:0%;background:#4ade80"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-slate-500">Evidencias</div>
                                    <div class="text-sm font-semibold">{{ $evidencesCount ?? 0 }}</div>
                                </div>
                                <div class="w-full bg-slate-100 h-3 rounded mt-2 overflow-hidden">
                                    <div id="bar-evidences" style="height:100%;width:0%;background:#86efac"></div>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:12px;display:flex;align-items:center;gap:12px">
                            <div style="display:flex;gap:8px;align-items:center">
                                <div style="width:18px;height:12px;background:#f3f8f4;border-radius:3px;border:1px solid #eef6ee"></div>
                                <small class="text-slate-500">0</small>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center">
                                <div style="width:18px;height:12px;background:#dff5e6;border-radius:3px"></div>
                                <small class="text-slate-500">1-2</small>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center">
                                <div style="width:18px;height:12px;background:#bff0c9;border-radius:3px"></div>
                                <small class="text-slate-500">3-5</small>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center">
                                <div style="width:18px;height:12px;background:#7fe8a0;border-radius:3px"></div>
                                <small class="text-slate-500">6+</small>
                            </div>
                        </div>

                        <!-- 7-day small bar chart -->
                        <div style="margin-top:16px">
                            <h4 class="text-sm font-semibold text-slate-900 mb-2">Últimos 7 días</h4>
                            <div style="display:flex;align-items:end;gap:8px;height:120px">
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $seven = [];
                                    for($d=6;$d>=0;$d--){ $dt = $today->copy()->subDays($d)->toDateString(); $seven[$dt] = $evidenceDays[$dt] ?? 0; }
                                    $max = max(1, max($seven));
                                @endphp
                                @foreach($seven as $date => $cnt)
                                    @php $h = round(($cnt/$max)*100); $color = $cnt? '#16a34a' : '#e6f3ea'; @endphp
                                        <div style="flex:1;text-align:center;">
                                        <div title="{{ $date }}: {{ $cnt }}" style="height:{{ $h }}%;background:{{ $color }};border-radius:6px 6px 0 0;transition:all .2s"></div>
                                        <div style="font-size:11px;margin-top:6px;color:#6b7280">{{ \Carbon\Carbon::parse($date)->format('d') }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- resto del contenido (charts, tablas) permanece igual y puede permanecer estático por ahora -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-900">Project Analytics</h3>
                    <div class="text-sm text-slate-500">Last 30 days</div>
                </div>
                <div class="grid grid-cols-12 gap-4 items-center">
                    <div class="col-span-8">
                        <div class="h-40 flex items-end gap-2">
                            <div class="w-6 bg-emerald-400 h-20 rounded-t"></div>
                            <div class="w-6 bg-emerald-300 h-28 rounded-t"></div>
                            <div class="w-6 bg-emerald-500 h-32 rounded-t"></div>
                            <div class="w-6 bg-emerald-200 h-16 rounded-t"></div>
                            <div class="w-6 bg-emerald-400 h-24 rounded-t"></div>
                            <div class="w-6 bg-emerald-300 h-30 rounded-t"></div>
                            <div class="w-6 bg-emerald-500 h-36 rounded-t"></div>
                            <div class="w-6 bg-emerald-200 h-14 rounded-t"></div>
                        </div>
                    </div>
                    <div class="col-span-4">
                        <div class="bg-slate-50 p-3 rounded">
                                <div class="text-sm text-slate-500">Recordatorios</div>
                                <div class="mt-3 text-sm text-slate-900">Reunión con Arc Company</div>
                                <div class="mt-2 text-xs text-slate-400">Mañana 10:00</div>
                                <button class="mt-4 inline-block bg-emerald-600 text-white px-3 py-1 rounded">Iniciar reunión</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- tabla de ejemplo -->
            <div class="bg-white rounded-lg shadow p-4 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-slate-900">Proyectos</h4>
                    <div class="text-sm text-slate-500">Mostrando 5 de 24</div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-slate-500">
                            <tr>
                                <th class="pb-3">Proyecto</th>
                                <th class="pb-3">Equipo</th>
                                <th class="pb-3">Estado</th>
                                <th class="pb-3">Progreso</th>
                                <th class="pb-3">Vence</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700">
                            <tr class="border-t">
                                <td class="py-3">Recycle App</td>
                                <td class="py-3">Diseño</td>
                                <td class="py-3"><span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded">Activo</span></td>
                                <td class="py-3">70%</td>
                                <td class="py-3">12 Nov</td>
                            </tr>
                            <tr class="border-t">
                                <td class="py-3">Community Drive</td>
                                <td class="py-3">Operaciones</td>
                                <td class="py-3"><span class="px-2 py-1 bg-slate-100 text-slate-700 rounded">Pendiente</span></td>
                                <td class="py-3">20%</td>
                                <td class="py-3">04 Dic</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-span-3">
            <div class="bg-white rounded-lg shadow p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-500">Time Tracker</div>
                        <div class="mt-2 font-semibold text-slate-900">01:24:08</div>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <button class="w-10 h-10 rounded-full bg-red-500 text-white">■</button>
                        <button class="w-10 h-10 rounded-full bg-emerald-500 text-white">▶</button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <h5 class="text-sm text-slate-500">Notifications</h5>
                <ul class="mt-3 text-slate-700 text-sm space-y-3">
                    @if(!empty($notifications) && is_array($notifications))
                        @foreach($notifications as $n)
                            <li class="flex items-start gap-2">
                                <div class="w-2 h-2 rounded-full mt-2" style="background: {{ $n['type'] === 'evidence' ? '#34d399' : '#60a5fa' }}"></div>
                                <div>
                                    <a href="{{ $n['link'] ?? '#' }}" class="font-semibold text-slate-900">{{ $n['title'] }}</a>
                                    <div class="text-xs text-slate-400">{{ $n['message'] }} · {{ \Carbon\Carbon::parse($n['created_at'])->diffForHumans() }}</div>
                                </div>
                            </li>
                        @endforeach
                    @else
                        <li class="text-slate-500">No hay notificaciones recientes.</li>
                    @endif
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Values from server
    const users = Number('{{ $usersCount ?? 0 }}');
    const basureros = Number('{{ $basurerosCount ?? 0 }}');
    const evidences = Number('{{ $evidencesCount ?? 0 }}');

    const total = Math.max(1, users + basureros + evidences);

    // Bars
    const setWidth = (elId, value) => {
        const pct = Math.round((value / total) * 100);
        const el = document.getElementById(elId);
        if(el) {
            el.style.width = pct + '%';
        }
    }
    setWidth('bar-users', users);
    setWidth('bar-basureros', basureros);
    setWidth('bar-evidences', evidences);

    // Donut: show proportion of users over total
    const userPct = Math.round((users / total) * 100);
    const donutSeg = document.getElementById('donut-seg');
    const donutLabel = document.getElementById('donut-label');
    if(donutSeg){
        // stroke-dasharray: pct 100
        donutSeg.setAttribute('stroke-dasharray', `${userPct} ${100-userPct}`);
    }
    if(donutLabel){
        donutLabel.textContent = userPct + '%';
    }
});
</script>
@endpush
