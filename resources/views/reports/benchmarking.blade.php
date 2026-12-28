<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;color:#162c46;font-size:10px}h1{font-size:20px}h2{font-size:14px}table{border-collapse:collapse;width:100%;margin-bottom:16px}td,th{padding:6px;border:1px solid #d6e0ea;text-align:left}th{background:#eaf0f6}tr{page-break-inside:avoid}</style></head><body>
<h1>MyUA WebAudit | National University Analysis</h1><p>{{ $period->label() }} · {{ $public?'Published results':'Internal completed audits' }} · Generated {{ now()->format('d M Y H:i') }}</p>
<p>National index: {{ $analysis['average']===null?'Not available':number_format($analysis['average'],2).'/5' }} · Coverage: {{ $analysis['evaluated'] }}/{{ $analysis['total'] }}</p>
<h2>National ranking</h2><table><thead><tr><th>Rank</th><th>University</th><th>UI/UX</th><th>Mobile</th><th>Security</th><th>Performance</th><th>Content</th><th>Index / 5</th><th>Percent</th><th>Stars / 5</th><th>Tier</th></tr></thead><tbody>
@forelse($rows as $r)<tr><td>{{ $r['national_rank'] }}</td><td>{{ $r['university']->acronym }} — {{ $r['university']->name }}</td>@foreach(array_keys($criteria) as $key)<td>{{ number_format($r['audit']->scores->firstWhere('category',$key)->average_score,2) }}</td>@endforeach<td>{{ number_format($r['audit']->overall_score,2) }}</td><td>{{ number_format($r['audit']->percentage,2) }}%</td><td>{{ $r['audit']->stars }}</td><td>{{ $r['audit']->performance_tier }}</td></tr>@empty<tr><td colspan="11">No qualifying audits.</td></tr>@endforelse
</tbody></table>
<h2>Criterion performance</h2><table><thead><tr><th>Criterion</th><th>National average / 5</th><th>Highest score / 5</th><th>Leading universities</th></tr></thead><tbody>
@foreach($analysis['criteria'] as $c)<tr><td>{{ $c['label'] }}</td><td>{{ $c['average']===null?'—':number_format($c['average'],2) }}</td><td>{{ $c['best']===null?'—':number_format($c['best'],2) }}</td><td>{{ empty($c['leaders'])?'—':implode(', ', $c['leaders']) }}</td></tr>@endforeach
</tbody></table>
<h2>Performance tier distribution</h2><table><thead><tr><th>Tier</th><th>Universities</th></tr></thead><tbody>
@foreach($analysis['tiers'] as $tier)<tr><td>{{ $tier['label'] }}</td><td>{{ $tier['count'] }}</td></tr>@endforeach
</tbody></table>
<p>Latest qualifying audit per university in this session. Missing audits are excluded. Stars use rounded overall index.</p></body></html>
