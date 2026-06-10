@extends('layouts.app')

@section('title', 'Esquema de Base de Datos - Sistema CUP FICCT')

@section('content')
<div class="schema-heading">
    <div>
        <h1 class="page-title">Esquema de Base de Datos</h1>
        <p class="page-subtitle">
            Base PostgreSQL: <strong>{{ $databaseName }}</strong>. Las claves se leen directamente del esquema actual.
        </p>
    </div>
    <div class="schema-actions">
        <label class="schema-search">
            <i class="fas fa-search"></i>
            <input id="schemaSearch" type="search" placeholder="Buscar tabla o columna...">
        </label>
        <button class="btn btn-secondary" type="button" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimir
        </button>
    </div>
</div>

<div class="schema-summary">
    <span><strong>{{ $tables->count() }}</strong> tablas</span>
    <span><strong>{{ $tables->sum(fn ($table) => $table['columns']->count()) }}</strong> columnas</span>
    <span><strong>{{ $relationCount }}</strong> relaciones FK</span>
</div>

<div class="schema-list" id="schemaList">
    @foreach($tables as $table)
        <section class="schema-table" data-search="{{ strtolower($table['name'].' '.$table['columns']->pluck('name')->implode(' ')) }}">
            <h2>{{ strtoupper($table['name']) }}</h2>
            <div class="schema-scroll">
                <div class="schema-grid" style="--columns: {{ $table['columns']->count() }}">
                    @foreach($table['columns'] as $column)
                        <div class="schema-key-cell {{ $loop->last ? 'last-cell' : '' }}">
                            @if($column['primary'])<span class="key-label pk">PK</span>@endif
                            @if($column['foreign'])<span class="key-label fk">FK</span>@endif
                        </div>
                    @endforeach

                    @foreach($table['columns'] as $column)
                        <div class="schema-column-cell {{ $loop->last ? 'last-cell' : '' }}">
                            <strong>{{ $column['name'] }}</strong>
                            <small>{{ $column['type'] }}{{ $column['nullable'] ? '' : ' · NOT NULL' }}</small>
                        </div>
                    @endforeach

                    @foreach($table['columns'] as $column)
                        <div class="schema-reference-cell {{ $loop->last ? 'last-cell' : '' }}">
                            @if($column['foreign'])
                                → {{ $column['foreign']['table'] }}.{{ $column['foreign']['column'] }}
                            @else
                                &nbsp;
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach
</div>

<div class="schema-empty" id="schemaEmpty" hidden>
    No se encontraron tablas o columnas con ese término.
</div>

<style>
    .schema-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .schema-actions {
        display: flex;
        align-items: center;
        gap: .75rem;
        flex-wrap: wrap;
    }
    .schema-search {
        display: flex;
        align-items: center;
        gap: .6rem;
        min-width: min(320px, 100%);
        padding: .65rem 1rem;
        border: 1px solid var(--gray-border);
        border-radius: 999px;
        background: var(--white);
        color: var(--slate-light);
    }
    .schema-search input {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        font: inherit;
    }
    .schema-summary {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        margin-bottom: 1.5rem;
    }
    .schema-summary span {
        padding: .5rem .85rem;
        border-radius: 999px;
        background: var(--white);
        border: 1px solid var(--gray-border);
        color: var(--slate-light);
        font-size: .85rem;
    }
    .schema-list {
        display: grid;
        gap: 1.5rem;
    }
    .schema-table {
        min-width: 0;
    }
    .schema-table h2 {
        margin: 0 0 .35rem .35rem;
        font: 500 .9rem/1.3 'Inter', sans-serif;
        color: #161616;
    }
    .schema-scroll {
        width: 100%;
        overflow-x: auto;
        padding-bottom: .25rem;
        -webkit-overflow-scrolling: touch;
    }
    .schema-grid {
        display: grid;
        grid-template-columns: repeat(var(--columns), minmax(145px, 1fr));
        min-width: calc(var(--columns) * 145px);
        border: 1px solid #111;
        background: #fff;
    }
    .schema-key-cell,
    .schema-column-cell,
    .schema-reference-cell {
        min-width: 0;
        border-right: 1px solid #111;
    }
    .last-cell {
        border-right: 0;
    }
    .schema-key-cell {
        min-height: 34px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .25rem;
        padding: .35rem .5rem;
        border-bottom: 1px solid #111;
        font-weight: 700;
    }
    .key-label {
        font-size: .78rem;
    }
    .key-label.fk {
        margin-left: auto;
    }
    .schema-column-cell {
        min-height: 60px;
        padding: .65rem .55rem;
        background: #83b9f4;
        border-bottom: 1px solid #111;
        overflow-wrap: anywhere;
    }
    .schema-column-cell strong {
        display: block;
        color: #071827;
        font-size: .86rem;
    }
    .schema-column-cell small {
        display: block;
        margin-top: .3rem;
        color: #263d53;
        font-size: .68rem;
    }
    .schema-reference-cell {
        min-height: 32px;
        padding: .4rem .5rem;
        color: #374151;
        background: #f8fafc;
        font-size: .7rem;
        overflow-wrap: anywhere;
    }
    .schema-empty {
        padding: 2rem;
        text-align: center;
        background: var(--white);
        border-radius: 12px;
        color: var(--slate-light);
    }
    @media (max-width: 576px) {
        .schema-heading {
            align-items: stretch;
        }
        .schema-actions,
        .schema-search,
        .schema-actions .btn {
            width: 100%;
        }
    }
    @media print {
        .sidebar, .main-header, .schema-actions {
            display: none !important;
        }
        .main-wrapper {
            margin: 0 !important;
            width: 100% !important;
        }
        .content-body {
            padding: 0 !important;
        }
        .schema-scroll {
            overflow: visible;
        }
        .schema-grid {
            min-width: 100%;
            break-inside: avoid;
        }
    }
</style>

<script>
    document.getElementById('schemaSearch').addEventListener('input', function () {
        const term = this.value.trim().toLowerCase();
        let visible = 0;

        document.querySelectorAll('.schema-table').forEach(function (table) {
            const matches = table.dataset.search.includes(term);
            table.hidden = !matches;
            if (matches) visible++;
        });

        document.getElementById('schemaEmpty').hidden = visible > 0;
    });
</script>
@endsection
