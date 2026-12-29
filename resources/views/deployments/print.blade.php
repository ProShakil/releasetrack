<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $deployment->deployment_no }} - Release Checklist</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #1e293b; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px; } h2 { font-size: 15px; margin: 22px 0 8px; border-bottom: 2px solid #4f46e5; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; } .meta td { border: none; padding: 2px 8px 2px 0; } .box { display: inline-block; width: 12px; height: 12px; border: 1px solid #334155; }
        .muted { color: #64748b; } .no-print { margin-bottom: 16px; } @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
@php
    $priorities = [1 => 'Low', 2 => 'Medium', 3 => 'High', 4 => 'Critical'];
    $fileTypes = [1=>'Controller',2=>'Model',3=>'Service',4=>'Repository',5=>'Request',6=>'View',7=>'Route',8=>'Middleware',9=>'Job',10=>'Command',11=>'Migration',12=>'Config',13=>'JavaScript',14=>'CSS',15=>'Other'];
    $fileChange = [1=>'Added',2=>'Modified',3=>'Deleted'];
    $dbTypes = [1=>'Create Table',2=>'Alter Table',3=>'Drop Table',4=>'Add Column',5=>'Modify Column',6=>'Drop Column',7=>'Add Index',8=>'Drop Index',9=>'Data Change',10=>'Other'];
    $srvTypes = [1=>'Environment Variable',2=>'Server Config',3=>'PHP Config',4=>'Web Server Config',5=>'Queue/Worker',6=>'Cron Job',7=>'Storage',8=>'Cache',9=>'Permission',10=>'Other'];
    $envStatus = [1=>'Pending',2=>'In Progress',3=>'Completed',4=>'Failed'];
    $stages = $deployment->deploymentEnvironments->sortBy(fn ($d) => [$d->environment?->sort_order ?? 0, $d->environment_id]);
@endphp
<body>
<div class="no-print"><button onclick="window.print()">Print</button></div>
<h1>{{ $deployment->deployment_no }} &mdash; {{ $deployment->title }}</h1>
<table class="meta">
    <tr><td><b>Project</b></td><td>{{ $deployment->project?->name }} ({{ $deployment->project?->code }})</td>
        <td><b>Priority</b></td><td>{{ $priorities[$deployment->priority] ?? '-' }}</td></tr>
    <tr><td><b>Module</b></td><td>{{ $deployment->module ?: '-' }}</td>
        <td><b>Type</b></td><td>{{ ucfirst($deployment->change_type) }}</td></tr>
    <tr><td><b>Created by</b></td><td>{{ $deployment->creator?->name }}</td>
        <td><b>Scheduled</b></td><td>{{ $deployment->scheduled_at?->format('d M Y H:i') ?? '-' }}</td></tr>
</table>
@if($deployment->description)<p>{{ $deployment->description }}</p>@endif

<h2>Environment Checklist</h2>
<table><tr><th style="width:24px"></th><th>Environment</th><th>Status</th><th>Deployed by</th><th>Deployed at</th><th>Remarks</th></tr>
@foreach($stages as $s)
    <tr><td><span class="box"></span></td><td>{{ $s->environment?->name }}</td><td>{{ $envStatus[$s->status] ?? '-' }}</td>
        <td>{{ $s->deployedBy?->name ?? '-' }}</td><td>{{ $s->deployed_at?->format('d M Y H:i') ?? '-' }}</td><td>{{ $s->remarks }}</td></tr>
@endforeach</table>

<h2>File Changes ({{ $deployment->files->count() }})</h2>
<table><tr><th style="width:24px"></th><th>Type</th><th>Path</th><th>Change</th><th>Notes</th></tr>
@forelse($deployment->files as $f)
    <tr><td><span class="box"></span></td><td>{{ $fileTypes[$f->file_type] ?? '-' }}</td><td>{{ $f->file_path }}</td><td>{{ $fileChange[$f->change_type] ?? '-' }}</td><td>{{ $f->description }}</td></tr>
@empty <tr><td colspan="5" class="muted">None</td></tr> @endforelse</table>

<h2>Database Changes ({{ $deployment->databaseChanges->count() }})</h2>
<table><tr><th style="width:24px"></th><th>Type</th><th>Table</th><th>Column</th><th>Notes</th></tr>
@forelse($deployment->databaseChanges as $d)
    <tr><td><span class="box"></span></td><td>{{ $dbTypes[$d->change_type] ?? '-' }}</td><td>{{ $d->table_name }}</td><td>{{ $d->column_name ?: '-' }}</td><td>{{ $d->description }}</td></tr>
@empty <tr><td colspan="5" class="muted">None</td></tr> @endforelse</table>

<h2>Server Changes ({{ $deployment->serverChanges->count() }})</h2>
<table><tr><th style="width:24px"></th><th>Type</th><th>Environment</th><th>Description</th></tr>
@forelse($deployment->serverChanges as $c)
    <tr><td><span class="box"></span></td><td>{{ $srvTypes[$c->change_type] ?? '-' }}</td><td>{{ $c->environment?->name ?? 'All' }}</td><td>{{ $c->description }}</td></tr>
@empty <tr><td colspan="4" class="muted">None</td></tr> @endforelse</table>

<h2>Rollback Notes</h2>
<p>{{ $deployment->rollback_notes ?: 'No rollback notes provided.' }}</p>
<p class="muted">Generated {{ now()->format('d M Y H:i') }}</p>
</body>
</html>
