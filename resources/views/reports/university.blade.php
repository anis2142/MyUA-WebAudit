<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;color:#162c46;font-size:10px}h1{font-size:20px}h2{font-size:13px}table{border-collapse:collapse;width:100%;margin-bottom:6px}td,th{padding:5px;border:1px solid #d6e0ea;text-align:left}th{background:#eaf0f6}tr{page-break-inside:avoid}p{overflow-wrap:break-word}</style></head><body>
<h1>MyUA-WebAudit | Individual Audit</h1><h2>{{ $audit->university->name }} ({{ $audit->university->acronym }})</h2>
<p>{{ $audit->university->cluster }} · {{ $period->label() }} · {{ $audit->audit_date->format('d M Y') }}</p><p>Auditor: {{ $audit->user->name }} · Updated: {{ $audit->updated_at }}</p>
<p><strong>Index {{ number_format($audit->overall_score,2) }}/5 · {{ number_format($audit->percentage,2) }}% · {{ $audit->performance_tier }} · {{ $audit->stars }} stars</strong></p><p>Cluster average: {{ $clusterAverage===null?'Not available':number_format($clusterAverage,2).'/5' }}</p>
@foreach($criteria as $key=>$criterion)
@php($score=$audit->scores->firstWhere('category',$key))
<h2>{{ $criterion['label'] }} ({{ $score?number_format($score->average_score,2):'—' }}/5)</h2><table><thead><tr><th>Evaluation item</th><th>Score</th></tr></thead><tbody>@foreach($criterion['items'] as $index=>$question)<tr><td>{{ $question }}</td><td>{{ $score?->{'score_'.($index+1)}??'—' }}</td></tr>@endforeach</tbody></table><p>Remarks: {{ $score?->notes?:'None' }}</p>
@endforeach
</body></html>