@extends('layouts.app')

@section('title', 'Rapports')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-file-earmark-bar-graph"></i> Rapports & Analyses</h2>
        <nav class="breadcrumb"><span>RH</span> / <span>Génération de rapports</span></nav>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-funnel"></i> Critères de génération du rapport</div>
    <div class="card-body">
        <form action="{{ route('rapports.generer') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Type d'affectation</label>
                    <select name="type" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="direction">Directions</option>
                        <option value="ufr">UFR</option>
                        <option value="rectorat">Rectorat / Vice-Recteur</option>
                        <option value="global">Tous les agents</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Période du</label>
                    <input type="date" name="date_debut" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Au</label>
                    <input type="date" name="date_fin" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-gear"></i> Générer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Raccourcis rapides -->
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="bi bi-building" style="font-size:2rem;color:#1a1a2e"></i>
            <h6 class="mt-2 mb-1">Directions</h6>
            <p class="text-muted small mb-3">Agents des directions administratives</p>
            <a href="{{ route('rapports.generer', ['type' => 'direction']) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-eye"></i> Voir
            </a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="bi bi-mortarboard" style="font-size:2rem;color:#e94560"></i>
            <h6 class="mt-2 mb-1">UFR</h6>
            <p class="text-muted small mb-3">Unités de Formation et de Recherche</p>
            <a href="{{ route('rapports.generer', ['type' => 'ufr']) }}" class="btn btn-sm btn-danger">
                <i class="bi bi-eye"></i> Voir
            </a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="bi bi-bank" style="font-size:2rem;color:#00897b"></i>
            <h6 class="mt-2 mb-1">Rectorat</h6>
            <p class="text-muted small mb-3">Rectorat et Vice-Recteurs</p>
            <a href="{{ route('rapports.generer', ['type' => 'rectorat']) }}" class="btn btn-sm btn-success">
                <i class="bi bi-eye"></i> Voir
            </a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="bi bi-people" style="font-size:2rem;color:#f59e0b"></i>
            <h6 class="mt-2 mb-1">Tous les agents</h6>
            <p class="text-muted small mb-3">Rapport global de tous les agents</p>
            <a href="{{ route('rapports.generer', ['type' => 'global']) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-eye"></i> Voir
            </a>
        </div>
    </div>
</div>
@endsection
